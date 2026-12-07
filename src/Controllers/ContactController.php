<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class ContactController
{
    public function showForm(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderView();
    }

    public function submitForm(ServerRequestInterface $request): ResponseInterface
    {
        $body = (array)$request->getParsedBody();

        // Honeypot anti-spam check (bots fill hidden fields)
        if (!empty($body['website_url'])) {
            return $this->renderView('Thank you! Your message has been received.', 'success');
        }

        // Strict Input Sanitization & Header Injection Prevention
        $name    = trim(strip_tags((string)($body['name'] ?? '')));
        $email   = filter_var(trim((string)($body['email'] ?? '')), FILTER_SANITIZE_EMAIL);
        $phone   = preg_replace('/[^0-9+]/', '', (string)($body['phone'] ?? ''));
        $txnId   = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($body['txn_id'] ?? 'N/A'));
        $subject = trim(strip_tags((string)($body['subject'] ?? 'General Inquiry')));
        $message = trim(strip_tags((string)($body['message'] ?? '')));

        if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) {
            return $this->renderView('Please enter a valid name, email address, and message (at least 10 characters).', 'error');
        }

        try {
            $apiKey = $_ENV['BREVO_API_KEY'] ?? getenv('BREVO_API_KEY') ?: '';
            $mailTo = $_ENV['MAIL_TO'] ?? getenv('MAIL_TO') ?: 'payprome.official@gmail.com';

            $htmlBody = "
                <div style='font-family: Arial, sans-serif; border:1px solid #e2e8f0; border-radius:8px; padding:20px;'>
                    <h2 style='color:#003B95; margin-top:0;'>New Customer Query — PayProme.com</h2>
                    <p><strong>Name:</strong> " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>
                    <p><strong>Mobile:</strong> " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>
                    <p><strong>BBPS Transaction ID:</strong> " . htmlspecialchars($txnId, ENT_QUOTES, 'UTF-8') . "</p>
                    <p><strong>Category:</strong> " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . "</p>
                    <hr style='border:none; border-top:1px solid #e2e8f0;'>
                    <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</p>
                </div>
            ";

            $payload = json_encode([
                'sender'      => ['name' => 'PayProme Support Desk', 'email' => $mailTo],
                'to'          => [['email' => $mailTo, 'name' => 'PayProme Official']],
                'replyTo'     => ['email' => $email, 'name' => $name],
                'subject'     => "[PayProme Contact] {$subject} - {$name}",
                'htmlContent' => $htmlBody,
            ]);

            $ch = curl_init('https://api.brevo.com/v3/smtp/email');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_HTTPHEADER     => [
                    'accept: application/json',
                    'api-key: ' . $apiKey,
                    'content-type: application/json',
                ],
                CURLOPT_POSTFIELDS     => $payload,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300) {
                return $this->renderView('Your message has been sent successfully to our support team. We will reply within 24 hours.', 'success');
            }

            error_log("Brevo API Error ({$httpCode}): " . (string)$response);
            return $this->renderView('Unable to send email right now. Please email us directly at payprome.official@gmail.com.', 'error');
        } catch (\Throwable $e) {
            error_log('Mail Error: ' . $e->getMessage());
            return $this->renderView('Unable to send email right now. Please email us directly at payprome.official@gmail.com.', 'error');
        }
    }

    private function renderView(?string $alert = null, string $alertType = 'success'): ResponseInterface
    {
        $title = 'Contact Us & BBPS Complaint Support - PayProme';
        ob_start();
        require dirname(__DIR__) . '/Views/contact.php';
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__) . '/Views/layout.php';
        $html = (string)ob_get_clean();

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }
}