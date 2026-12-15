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
        $offers = $this->fetchAllNetworkOffers();

        $html = $this->render('offers', [
            'title'  => 'Best Coupons, Promo Codes & Shopping Deals — PayProme',
            'offers' => $offers,
        ]);

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }

    private function fetchAllNetworkOffers(): array
    {
        $cacheFile = sys_get_temp_dir() . '/payprome_all_4_networks_v3.json';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached)) {
                return $cached;
            }
        }

        $cuelinksOffers    = $this->fetchCuelinksOffers();
        $vcommissionOffers = $this->fetchVCommissionOffers();
        $admitadOffers     = $this->fetchAdmitadOffers();
        $earnkaroOffers    = $this->fetchEarnKaroOffers();

        $merged   = [];
        $seenKeys = [];

        foreach ([$cuelinksOffers, $vcommissionOffers, $admitadOffers, $earnkaroOffers] as $networkList) {
            foreach ($networkList as $offer) {
                $dedupeKey = strtolower(trim(($offer['campaign_name'] ?? '') . '|' . ($offer['title'] ?? '') . '|' . ($offer['coupon_code'] ?? '')));
                if ($dedupeKey !== '||' && !isset($seenKeys[$dedupeKey])) {
                    $seenKeys[$dedupeKey] = true;
                    $merged[] = $offer;
                }
            }
        }

        if (!empty($merged)) {
            @file_put_contents($cacheFile, json_encode($merged));
        }

        return $merged;
    }

    private function fetchCuelinksOffers(): array
    {
        $apiKey = $_ENV['CUELINKS_API_KEY']
            ?? getenv('CUELINKS_API_KEY')
            ?: 'knO86zPUmPod0nyLjlFincN0OQnphQQBUal4zzmEzxU';

        if ($apiKey === '') {
            return [];
        }

        $results = [];
        for ($page = 1; $page <= 5; $page++) {
            $url = 'https://www.cuelinks.com/api/v2/offers.json?per_page=100&page=' . $page;
            $raw = $this->httpGet($url, [
                'Authorization: Token token=' . $apiKey,
                'Accept: application/json',
            ]);

            if ($raw === null) {
                break;
            }

            $data = json_decode($raw, true);
            $pageOffers = $data['offers'] ?? [];
            if (!is_array($pageOffers) || empty($pageOffers)) {
                break;
            }

            foreach ($pageOffers as $item) {
                $results[] = $item;
            }

            if (count($pageOffers) < 100) {
                break;
            }
        }

        return $results;
    }

    private function fetchVCommissionOffers(): array
    {
        $apiKey = $_ENV['VCOMMISSION_API_KEY'] ?? getenv('VCOMMISSION_API_KEY') ?: '';
        if ($apiKey === '') {
            return [];
        }

        $url = 'https://api.trackier.com/v2/publisher/campaigns?apiKey=' . urlencode($apiKey);
        $raw = $this->httpGet($url, ['Accept: application/json']);
        if ($raw === null) {
            return [];
        }

        $json = json_decode($raw, true);
        if (!is_array($json)) {
            return [];
        }

        $items      = $json['campaigns'] ?? $json['offers'] ?? $json['data'] ?? $json;
        $normalized = [];

        if (is_array($items)) {
            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $normalized[] = [
                    'campaign_name' => (string) ($item['title'] ?? $item['campaign_name'] ?? $item['advertiser_name'] ?? 'Partner Brand'),
                    'logo_url'      => (string) ($item['thumbnail'] ?? $item['logo'] ?? $item['preview_url'] ?? ''),
                    'title'         => (string) ($item['description'] ?? $item['kpi'] ?? $item['title'] ?? 'Special Partner Offer'),
                    'description'   => (string) ($item['terms'] ?? $item['description'] ?? ''),
                    'coupon_code'   => (string) ($item['coupon_code'] ?? $item['code'] ?? ''),
                    'affiliate_url' => (string) ($item['tracking_link'] ?? $item['click_url'] ?? $item['url'] ?? '#'),
                    'end_date'      => (string) ($item['end_date'] ?? $item['expiry_date'] ?? ''),
                ];
            }
        }

        return $normalized;
    }

    private function fetchAdmitadOffers(): array
    {
        $feedUrl = $_ENV['ADMITAD_FEED_URL'] ?? getenv('ADMITAD_FEED_URL') ?: '';
        if ($feedUrl === '') {
            return [];
        }

        $raw = $this->httpGet($feedUrl, ['Accept: application/xml, text/xml, application/json']);
        if ($raw === null) {
            return [];
        }

        $normalized = [];
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($raw);
        if ($xml !== false) {
            $coupons = $xml->xpath('//coupon') ?: [];
            foreach ($coupons as $c) {
                $normalized[] = [
                    'campaign_name' => trim((string) ($c->advcampaign_name ?? $c->merchant ?? 'Partner Store')),
                    'logo_url'      => trim((string) ($c->logo ?? '')),
                    'title'         => trim((string) ($c->name ?? $c->short_name ?? 'Special Partner Offer')),
                    'description'   => trim((string) ($c->description ?? '')),
                    'coupon_code'   => trim((string) ($c->promocode ?? '')),
                    'affiliate_url' => trim((string) ($c->gotolink ?? $c->url ?? '#')),
                    'end_date'      => trim((string) ($c->date_end ?? '')),
                ];
            }
            return $normalized;
        }

        return $normalized;
    }

    private function fetchEarnKaroOffers(): array
    {
        $apiKey  = $_ENV['EARNKARO_API_KEY'] ?? getenv('EARNKARO_API_KEY') ?: '';
        $feedUrl = $_ENV['EARNKARO_FEED_URL'] ?? getenv('EARNKARO_FEED_URL') ?: '';

        if ($apiKey === '' && $feedUrl === '') {
            return [];
        }

        $targetUrl = $feedUrl !== '' ? $feedUrl : 'https://ekaro-api.affiliaters.in/api/feed/deals';
        $headers   = ['Accept: application/json'];
        if ($apiKey !== '') {
            $headers[] = 'Authorization: Bearer ' . $apiKey;
        }

        $raw = $this->httpGet($targetUrl, $headers);
        if ($raw === null) {
            return [];
        }

        $json = json_decode($raw, true);
        if (!is_array($json)) {
            return [];
        }

        $items      = $json['data'] ?? $json['deals'] ?? $json['offers'] ?? $json;
        $normalized = [];

        if (is_array($items)) {
            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $normalized[] = [
                    'campaign_name' => (string) ($item['store_name'] ?? $item['merchant'] ?? $item['brand'] ?? 'Partner Store'),
                    'logo_url'      => (string) ($item['store_logo'] ?? $item['image'] ?? ''),
                    'title'         => (string) ($item['title'] ?? $item['deal_title'] ?? 'Special Partner Deal'),
                    'description'   => (string) ($item['description'] ?? ''),
                    'coupon_code'   => (string) ($item['coupon_code'] ?? $item['code'] ?? ''),
                    'affiliate_url' => (string) ($item['affiliate_url'] ?? $item['tracking_url'] ?? $item['url'] ?? '#'),
                    'end_date'      => (string) ($item['expiry_date'] ?? $item['end_date'] ?? ''),
                ];
            }
        }

        return $normalized;
    }

    private function httpGet(string $url, array $headers = []): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_HTTPHEADER     => $headers,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 && is_string($response) && $response !== '') ? $response : null;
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