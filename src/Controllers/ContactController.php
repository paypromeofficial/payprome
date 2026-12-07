<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use PHPMailer\PHPMailer\PHPMailer;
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
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? 'payprome.official@gmail.com';
            $mail->Password   = $_ENV['SMTP_PASS'] ?? '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? 587);
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom($_ENV['SMTP_USER'] ?? 'payprome.official@gmail.com', 'PayProme Support Desk');
            $mail->addAddress('payprome.official@gmail.com', 'PayProme Official');
            $mail->addReplyTo($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "[PayProme Contact] {$subject} - {$name}";
            $mail->Body    = "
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

            $mail->send();
            return $this->renderView('Your message has been sent successfully to our support team. We will reply within 24 hours.', 'success');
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