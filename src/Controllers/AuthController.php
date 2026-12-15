<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use PayProme\Config\Database;
use PDO;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AuthController
{
    private const OTP_EXPIRY_MINUTES = 5;
    private const MAX_OTP_ATTEMPTS   = 5;
    private const MAX_SENDS_PER_10M  = 3;

    public function sendOtp(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->getJsonBody($request);
        $mobile = $this->sanitizeIndianMobile((string)($data['mobile'] ?? ''));
        $ip = $this->getClientIp($request);

        if ($mobile === null) {
            return $this->jsonResponse(['status' => 'error', 'message' => 'Please enter a valid 10-digit Indian mobile number.'], 422);
        }

        $pdo = Database::getConnection();

        // Rate Limit Check: Max 3 OTPs per 10 minutes per mobile
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM mobile_otps 
            WHERE mobile = :mobile AND created_at >= (NOW() - INTERVAL 10 MINUTE)
        ");
        $stmt->execute(['mobile' => $mobile]);
        if ((int)$stmt->fetchColumn() >= self::MAX_SENDS_PER_10M) {
            return $this->jsonResponse([
                'status' => 'error',
                'message' => 'Too many OTP requests. Please wait 10 minutes before trying again.'
            ], 429);
        }

        // Invalidate previous active OTPs for this mobile
        $pdo->prepare("UPDATE mobile_otps SET is_used = 1 WHERE mobile = :mobile AND is_used = 0")
            ->execute(['mobile' => $mobile]);

        // Dummy OTP mode vs Live SMS mode
        $otpMode = $_ENV['OTP_MODE'] ?? getenv('OTP_MODE') ?: 'dummy';
        $plainOtp = ($otpMode === 'dummy') ? '123456' : (string)random_int(100000, 999999);
        $otpHash  = password_hash($plainOtp, PASSWORD_BCRYPT);

        $insert = $pdo->prepare("
            INSERT INTO mobile_otps (mobile, otp_hash, ip_address, expires_at)
            VALUES (:mobile, :otp_hash, :ip, DATE_ADD(NOW(), INTERVAL :mins MINUTE))
        ");
        $insert->execute([
            'mobile'   => $mobile,
            'otp_hash' => $otpHash,
            'ip'       => $ip,
            'mins'     => self::OTP_EXPIRY_MINUTES,
        ]);

        // TODO: When OTP_MODE === 'live', trigger MSG91 / Fast2SMS / AWS SNS API here

        $this->logAudit($pdo, null, $mobile, 'OTP_SENT', $ip, $request);

        return $this->jsonResponse([
            'status'  => 'success',
            'message' => ($otpMode === 'dummy')
                ? 'OTP sent to +91-' . $mobile . ' (Testing Mode: Use 123456)'
                : '6-digit verification code sent to +91-' . $mobile,
        ]);
    }

    public function verifyOtp(ServerRequestInterface $request): ResponseInterface
    {
        $data = $this->getJsonBody($request);
        $mobile = $this->sanitizeIndianMobile((string)($data['mobile'] ?? ''));
        $otp    = preg_replace('/[^0-9]/', '', (string)($data['otp'] ?? ''));
        $ip     = $this->getClientIp($request);

        if ($mobile === null || strlen($otp) !== 6) {
            return $this->jsonResponse(['status' => 'error', 'message' => 'Invalid mobile number or 6-digit OTP.'], 422);
        }

        $pdo = Database::getConnection();

        // Fetch latest active unexpired OTP
        $stmt = $pdo->prepare("
            SELECT id, otp_hash, attempts 
            FROM mobile_otps 
            WHERE mobile = :mobile AND is_used = 0 AND expires_at > NOW()
            ORDER BY id DESC LIMIT 1
        ");
        $stmt->execute(['mobile' => $mobile]);
        $otpRow = $stmt->fetch();

        if (!$otpRow) {
            $this->logAudit($pdo, null, $mobile, 'OTP_FAILED', $ip, $request);
            return $this->jsonResponse(['status' => 'error', 'message' => 'OTP expired or invalid. Please request a new OTP.'], 401);
        }

        if ((int)$otpRow['attempts'] >= self::MAX_OTP_ATTEMPTS) {
            $pdo->prepare("UPDATE mobile_otps SET is_used = 1 WHERE id = :id")->execute(['id' => $otpRow['id']]);
            $this->logAudit($pdo, null, $mobile, 'ACCOUNT_LOCKED', $ip, $request);
            return $this->jsonResponse(['status' => 'error', 'message' => 'Maximum wrong attempts reached. Request a new OTP.'], 429);
        }

        // Constant-time hash verification
        if (!password_verify($otp, $otpRow['otp_hash'])) {
            $pdo->prepare("UPDATE mobile_otps SET attempts = attempts + 1 WHERE id = :id")
                ->execute(['id' => $otpRow['id']]);
            $this->logAudit($pdo, null, $mobile, 'OTP_FAILED', $ip, $request);
            return $this->jsonResponse(['status' => 'error', 'message' => 'Incorrect OTP. Please try again.'], 401);
        }

        // Mark OTP used immediately (Replay Attack Prevention)
        $pdo->prepare("UPDATE mobile_otps SET is_used = 1 WHERE id = :id")->execute(['id' => $otpRow['id']]);

        // Check if user already exists (either Direct or pre-synced from Prilixa.com)
        $userStmt = $pdo->prepare("SELECT * FROM users WHERE mobile = :mobile LIMIT 1");
        $userStmt->execute(['mobile' => $mobile]);
        $user = $userStmt->fetch();

        $isNewUser = false;

        if (!$user) {
            // Auto-Register new direct PayProme user
            $createStmt = $pdo->prepare("
                INSERT INTO users (mobile, user_type, status, last_login_at, last_login_ip)
                VALUES (:mobile, 'direct', 'active', NOW(), :ip)
            ");
            $createStmt->execute(['mobile' => $mobile, 'ip' => $ip]);
            $userId = (int)$pdo->lastInsertId();

            $user = [
                'id'            => $userId,
                'mobile'        => $mobile,
                'full_name'     => null,
                'user_type'     => 'direct',
                'prilixa_user_id' => null,
            ];
            $isNewUser = true;
            $this->logAudit($pdo, $userId, $mobile, 'REGISTER_SUCCESS', $ip, $request);
        } else {
            if ($user['status'] === 'blocked') {
                return $this->jsonResponse(['status' => 'error', 'message' => 'Your account is suspended. Contact PayProme support.'], 403);
            }
            $pdo->prepare("UPDATE users SET last_login_at = NOW(), last_login_ip = :ip WHERE id = :id")
                ->execute(['ip' => $ip, 'id' => $user['id']]);
            $this->logAudit($pdo, (int)$user['id'], $mobile, 'LOGIN_SUCCESS', $ip, $request);
        }

        // Prevent Session Fixation Attack
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['auth_user'] = [
            'id'              => (int)$user['id'],
            'mobile'          => $user['mobile'],
            'full_name'       => $user['full_name'] ?? ('User ' . substr($user['mobile'], -4)),
            'user_type'       => $user['user_type'],
            'prilixa_user_id' => $user['prilixa_user_id'] ?? null,
        ];

        $welcomeMsg = ($user['user_type'] === 'prilixa_member')
            ? 'Welcome back, Prilixa Member! Your commission benefits are active.'
            : ($isNewUser ? 'Account created & logged in successfully!' : 'Logged in successfully!');

        return $this->jsonResponse([
            'status'      => 'success',
            'message'     => $welcomeMsg,
            'is_new_user' => $isNewUser,
            'user'        => $_SESSION['auth_user'],
        ]);
    }

    public function logout(ServerRequestInterface $request): ResponseInterface
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();

        return new Response(302, ['Location' => '/']);
    }

    private function sanitizeIndianMobile(string $input): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', $input);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }
        return preg_match('/^[6-9][0-9]{9}$/', $digits) ? $digits : null;
    }

    private function getJsonBody(ServerRequestInterface $request): array
    {
        $parsed = $request->getParsedBody();
        if (is_array($parsed) && !empty($parsed)) {
            return $parsed;
        }
        $raw = (string)$request->getBody();
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function getClientIp(ServerRequestInterface $request): string
    {
        $server = $request->getServerParams();
        $forwarded = $server['HTTP_X_FORWARDED_FOR'] ?? '';
        if ($forwarded !== '') {
            $parts = explode(',', $forwarded);
            return trim($parts[0]);
        }
        return $server['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    private function logAudit(PDO $pdo, ?int $userId, string $mobile, string $event, string $ip, ServerRequestInterface $request): void
    {
        $ua = substr($request->getHeaderLine('User-Agent'), 0, 250);
        $stmt = $pdo->prepare("
            INSERT INTO auth_audit_logs (user_id, mobile, event_type, ip_address, user_agent)
            VALUES (:uid, :mobile, :event, :ip, :ua)
        ");
        $stmt->execute([
            'uid'    => $userId,
            'mobile' => $mobile,
            'event'  => $event,
            'ip'     => $ip,
            'ua'     => $ua,
        ]);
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