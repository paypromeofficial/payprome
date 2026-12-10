<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class OfferController
{
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $offers = $this->fetchCuelinksOffers();

        $html = $this->render('offers', [
            'title' => 'Best Coupons, Promo Codes & Shopping Deals — PayProme',
            'offers' => $offers,
            'amazonTag' => 'payprome-21',
        ]);

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }

    private function fetchCuelinksOffers(): array
    {
        $apiKey = $_ENV['CUELINKS_API_KEY'] ?? getenv('CUELINKS_API_KEY') ?: '';
        if ($apiKey === '') {
            return [];
        }

        // Cache offers for 1 hour in /tmp to keep page super fast
        $cacheFile = sys_get_temp_dir() . '/payprome_cuelinks_offers_v3.json';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached)) {
                return $cached;
            }
        }

        // Fetch from Cuelinks API v3
        $url = 'https://api.cuelinks.com/v3/offers?per_page=30';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Accept: application/json'
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && is_string($response)) {
            $data = json_decode($response, true);
            $offers = $data['offers'] ?? $data['data'] ?? [];
            if (is_array($offers) && !empty($offers)) {
                @file_put_contents($cacheFile, json_encode($offers));
                return $offers;
            }
        }

        return [];
    }

    private function render(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require dirname(__DIR__) . "/Views/{$view}.php";
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__) . '/Views/layout.php';
        return (string) ob_get_clean();
    }
}