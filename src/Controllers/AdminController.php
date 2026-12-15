<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use PayProme\Config\Database;
use PDO;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AdminController
{
    public function dashboard(ServerRequestInterface $request): ResponseInterface
    {
        $admin = $this->authorizeAdmin();
        if ($admin === null) {
            return new Response(302, ['Location' => '/']);
        }
$host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '';
        if ($host === '' || $host === '127.0.0.1') {
            return $this->renderAdminView(
                ['total_users' => 1, 'direct_users' => 0, 'prilixa_users' => 0, 'total_commission_paid' => 0],
                [],
                [],
                [],
                'Preview Mode: Connect AWS RDS (DB_HOST) in environment variables to store live users and commissions.',
                'error'
            );
        }
        $pdo = Database::getConnection();

        // 1. Summary KPIs
        $stats = $pdo->query("
            SELECT 
                COUNT(*) AS total_users,
                SUM(CASE WHEN user_type = 'direct' THEN 1 ELSE 0 END) AS direct_users,
                SUM(CASE WHEN user_type = 'prilixa_member' THEN 1 ELSE 0 END) AS prilixa_users,
                COALESCE(SUM(total_commission_earned), 0.00) AS total_commission_paid
            FROM users
        ")->fetch() ?: [];

        // 2. Prilixa Members List (With Level & Total Commission)
        $prilixaMembers = $pdo->query("
            SELECT id, mobile, full_name, prilixa_user_id, prilixa_rank, total_commission_earned, status, last_login_at
            FROM users
            WHERE user_type = 'prilixa_member'
            ORDER BY total_commission_earned DESC, id DESC
            LIMIT 200
        ")->fetchAll();

        // 3. Direct PayProme Users (Zero Commission Users)
        $directUsers = $pdo->query("
            SELECT id, mobile, full_name, status, last_login_at, created_at
            FROM users
            WHERE user_type = 'direct'
            ORDER BY id DESC
            LIMIT 100
        ")->fetchAll();

        // 4. Recent Prilixa Commission Transactions
        $commissions = $pdo->query("
            SELECT id, mobile, prilixa_user_id, prilixa_level, service_category, transaction_ref, transaction_amount, commission_amount, payout_status, created_at
            FROM prilixa_commissions
            ORDER BY id DESC
            LIMIT 100
        ")->fetchAll();

        $queryParams = $request->getQueryParams();
        $alert = isset($queryParams['msg']) ? (string)$queryParams['msg'] : null;
        $alertType = (($queryParams['type'] ?? 'success') === 'error') ? 'error' : 'success';

        return $this->renderAdminView($stats, $prilixaMembers, $directUsers, $commissions, $alert, $alertType);
    }

    /**
     * Admin manual sync / Prilixa member linking form handler
     */
    public function syncPrilixaMember(ServerRequestInterface $request): ResponseInterface
    {
        $admin = $this->authorizeAdmin();
        if ($admin === null) {
            return new Response(302, ['Location' => '/']);
        }

        $body = (array)$request->getParsedBody();
        $digits = preg_replace('/[^0-9]/', '', (string)($body['mobile'] ?? ''));
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }

        $prilixaId    = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string)($body['prilixa_user_id'] ?? '')));
        $prilixaLevel = trim(strip_tags((string)($body['prilixa_level'] ?? '')));
        $fullName     = trim(strip_tags((string)($body['full_name'] ?? '')));

        if (!preg_match('/^[6-9][0-9]{9}$/', $digits) || $prilixaId === '' || $prilixaLevel === '') {
            return new Response(302, ['Location' => '/admin?type=error&msg=' . urlencode('Valid 10-digit mobile, Prilixa ID, and Level are required.')]);
        }

        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO users (mobile, full_name, user_type, prilixa_user_id, prilixa_rank, status)
            VALUES (:mobile, :name, 'prilixa_member', :pid, :level, 'active')
            ON DUPLICATE KEY UPDATE
                user_type = 'prilixa_member',
                prilixa_user_id = VALUES(prilixa_user_id),
                prilixa_rank = VALUES(prilixa_rank),
                full_name = COALESCE(NULLIF(VALUES(full_name), ''), full_name)
        ");
        $stmt->execute([
            'mobile' => $digits,
            'name'   => $fullName !== '' ? $fullName : null,
            'pid'    => $prilixaId,
            'level'  => $prilixaLevel,
        ]);

        return new Response(302, ['Location' => '/admin?type=success&msg=' . urlencode("Prilixa Member +91-{$digits} ({$prilixaLevel}) synced successfully.")]);
    }

    /**
     * Block or Unblock any user
     */
    public function toggleUserStatus(ServerRequestInterface $request): ResponseInterface
    {
        $admin = $this->authorizeAdmin();
        if ($admin === null) {
            return new Response(302, ['Location' => '/']);
        }

        $body = (array)$request->getParsedBody();
        $targetId = (int)($body['user_id'] ?? 0);
        $newStatus = (($body['status'] ?? '') === 'blocked') ? 'blocked' : 'active';

        if ($targetId > 0 && $targetId !== (int)$admin['id']) {
            $pdo = Database::getConnection();
            $pdo->prepare("UPDATE users SET status = :status WHERE id = :id AND user_type != 'admin'")
                ->execute(['status' => $newStatus, 'id' => $targetId]);
        }

        return new Response(302, ['Location' => '/admin?type=success&msg=' . urlencode('User status updated.')]);
    }

    /**
     * Secure Server-to-Server API for Prilixa Developer
     * Endpoint: POST /api/prilixa/sync-user (Header: X-Prilixa-Secret)
     */
    public function apiSyncFromPrilixa(ServerRequestInterface $request): ResponseInterface
    {
        $expectedSecret = $_ENV['PRILIXA_SYNC_SECRET'] ?? getenv('PRILIXA_SYNC_SECRET') ?: '';
        $providedSecret = $request->getHeaderLine('X-Prilixa-Secret');

        if ($expectedSecret === '' || !hash_equals($expectedSecret, $providedSecret)) {
            return $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized API Key'], 401);
        }

        $raw = (string)$request->getBody();
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            return $this->jsonResponse(['status' => 'error', 'message' => 'Invalid JSON payload'], 400);
        }

        $digits = preg_replace('/[^0-9]/', '', (string)($data['mobile'] ?? ''));
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }

        $prilixaId    = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string)($data['prilixa_user_id'] ?? '')));
        $prilixaLevel = trim(strip_tags((string)($data['prilixa_level'] ?? '')));
        $fullName     = trim(strip_tags((string)($data['full_name'] ?? '')));

        if (!preg_match('/^[6-9][0-9]{9}$/', $digits) || $prilixaId === '' || $prilixaLevel === '') {
            return $this->jsonResponse(['status' => 'error', 'message' => 'mobile, prilixa_user_id, and prilixa_level are required'], 422);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO users (mobile, full_name, user_type, prilixa_user_id, prilixa_rank, status)
            VALUES (:mobile, :name, 'prilixa_member', :pid, :level, 'active')
            ON DUPLICATE KEY UPDATE
                user_type = 'prilixa_member',
                prilixa_user_id = VALUES(prilixa_user_id),
                prilixa_rank = VALUES(prilixa_rank),
                full_name = COALESCE(NULLIF(VALUES(full_name), ''), full_name)
        ");
        $stmt->execute([
            'mobile' => $digits,
            'name'   => $fullName !== '' ? $fullName : null,
            'pid'    => $prilixaId,
            'level'  => $prilixaLevel,
        ]);

        return $this->jsonResponse([
            'status'  => 'success',
            'message' => 'Prilixa user level synced on PayProme',
            'mobile'  => $digits,
            'level'   => $prilixaLevel,
        ]);
    }

    private function authorizeAdmin(): ?array
    {
        $sessionUser = $_SESSION['auth_user'] ?? null;
        if (!is_array($sessionUser) || empty($sessionUser['id'])) {
            return null;
        }

        $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '';
        if ($host === '' || $host === '127.0.0.1') {
            return (($sessionUser['user_type'] ?? '') === 'admin') ? $sessionUser : null;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, mobile, user_type, status FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => (int)$sessionUser['id']]);
        $dbUser = $stmt->fetch();

        if (!$dbUser || $dbUser['user_type'] !== 'admin' || $dbUser['status'] !== 'active') {
            return null;
        }

        return $dbUser;
    }
    

    private function renderAdminView(
        array $stats,
        array $prilixaMembers,
        array $directUsers,
        array $commissions,
        ?string $alert,
        string $alertType
    ): ResponseInterface {
        $title = 'Admin Dashboard - PayProme & Prilixa Partner Control';
        ob_start();
        require dirname(__DIR__) . '/Views/admin.php';
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__) . '/Views/layout.php';
        $html = (string)ob_get_clean();

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }

    private function jsonResponse(array $payload, int $status = 200): ResponseInterface
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json; charset=UTF-8'],
            (string)json_encode($payload, JSON_UNESCAPED_UNICODE)
        );
    }
}