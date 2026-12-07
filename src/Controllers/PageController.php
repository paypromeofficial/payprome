<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class PageController
{
    public function about(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderPage('About Us - PayProme', 'about');
    }

    public function terms(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderPage('Terms & Conditions - PayProme', 'terms');
    }

    public function privacy(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderPage('Privacy Policy - PayProme', 'privacy');
    }

    public function refund(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderPage('Refund & Cancellation Policy - PayProme', 'refund');
    }

    private function renderPage(string $title, string $section): ResponseInterface
    {
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        ob_start();
        require dirname(__DIR__) . '/Views/pages.php';
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__) . '/Views/layout.php';
        $html = (string)ob_get_clean();

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }
}