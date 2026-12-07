<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use PayProme\Services\ViewRenderer;

class ContactController
{
    public function showForm(ServerRequestInterface $request): ResponseInterface
    {
        return ViewRenderer::render('contact', [
            'title' => 'Contact & BBPS Dispute Support - PayProme',
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'success' => null,
            'error' => null,
        ]);
    }

    public function submitForm(ServerRequestInterface $request): ResponseInterface
    {
        $data = (array) $request->getParsedBody();

        if (!empty($data['website_url'])) {
            return ViewRenderer::render('contact', [
                'title' => 'Contact & BBPS Dispute Support - PayProme',
                'csrf_token' => $_SESSION['csrf_token'] ?? '',
                'success' => 'Thank you! Your message has been received.',
                'error' => null,
            ]);
        }

        $name    = htmlspecialchars(trim((string) ($data['name'] ?? '')), ENT_QUOTES, 'UTF-8');
        $email   = filter_var(trim((string) ($data['email'] ?? '')), FILTER_SANITIZE_EMAIL);
        $phone   = htmlspecialchars(trim((string) ($data['phone'] ?? '')), ENT_QUOTES, 'UTF-8');
        $txnId   = htmlspecialchars(trim((string) ($data['txn_id'] ?? 'N/A')), ENT_QUOTES, 'UTF-8');
        $type    = htmlspecialchars(trim((string) ($data['query_type'] ?? 'General')), ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars(trim((string) ($data['message'] ?? '')), ENT_QUOTES, 'UTF-8');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            return ViewRenderer::render('contact', [
                'title' => 'Contact & BBPS Dispute Support - PayProme',
                'csrf_token' => $_SESSION['csrf_token'] ?? '',
                'success' => null,
                'error' => 'Please enter a valid name, email address, and message.',
            ]);
        }

        $apiKey = $_ENV['BREVO_API_KEY'] ?? getenv('BREVO_API_KEY') ?: '';
        $mailTo = $_ENV['MAIL_TO'] ?? getenv('MAIL_TO') ?: 'payprome.official@gmail.com';

        $payload = json_encode([
            'sender' => ['name' => 'PayProme Support Desk', 'email' => $mailTo],
            'to' => [['email' => $mailTo, 'name' => 'PayProme Official']],
            'replyTo' => ['email' => $email, 'name' => $name],
            'subject' => "[PayProme {$type}] Query from {$name}",
            'htmlContent' => "<h3>New PayProme Support Request</h3>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Mobile:</strong> {$phone}</p>
                <p><strong>BBPS Txn ID:</strong> {$txnId}</p>
                <p><strong>Category:</strong> {$type}</p>
                <p><strong>Message:</strong><br>" . nl2br($message) . "</p>"
        ]);

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'api-key: ' . $apiKey,
                'content-type: application/json'
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return ViewRenderer::render('contact', [
                'title' => 'Contact & BBPS Dispute Support - PayProme',
                'csrf_token' => $_SESSION['csrf_token'] ?? '',
                'success' => 'Your message has been sent successfully! Our BBPS support team will contact you shortly.',
                'error' => null,
            ]);
        }

        return ViewRenderer::render('contact', [
            'title' => 'Contact & BBPS Dispute Support - PayProme',
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'success' => null,
            'error' => 'Unable to send email right now. Please write directly to payprome.official@gmail.com.',
        ]);
    }
}