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
        ]);

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }

    private function fetchCuelinksOffers(): array
    {
        $apiKey = $_ENV['CUELINKS_API_KEY']
            ?? getenv('CUELINKS_API_KEY')
            ?: 'knO86zPUmPod0nyLjlFincN0OQnphQQBUal4zzmEzxU';

        // Cache offers for 1 hour in /tmp (v3 key forces immediate refresh after deploy)
        $cacheFile = sys_get_temp_dir() . '/payprome_cuelinks_offers_v3.json';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached)) {
                return $cached;
            }
        }

        $allOffers = [];
        $seenIds = [];

        // Fetch up to 5 pages (100 offers per page = up to 500 live Cuelinks offers & promo codes)
        for ($page = 1; $page <= 5; $page++) {
            $url = 'https://www.cuelinks.com/api/v2/offers.json?per_page=100&page=' . $page;
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Token token=' . $apiKey,
                    'Accept: application/json'
                ],
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 || !is_string($response)) {
                break;
            }

            $data = json_decode($response, true);
            $pageOffers = $data['offers'] ?? [];
            if (!is_array($pageOffers) || empty($pageOffers)) {
                break;
            }

            foreach ($pageOffers as $offer) {
                $offerId = (string) ($offer['id'] ?? md5(($offer['title'] ?? '') . ($offer['coupon_code'] ?? '')));
                if (!isset($seenIds[$offerId])) {
                    $seenIds[$offerId] = true;
                    $allOffers[] = $offer;
                }
            }

            // Stop early if Cuelinks returned fewer than 100 items (means no more pages exist)
            if (count($pageOffers) < 100) {
                break;
            }
        }

        if (!empty($allOffers)) {
            @file_put_contents($cacheFile, json_encode($allOffers));
            return $allOffers;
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