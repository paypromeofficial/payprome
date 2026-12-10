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

        // Cache offers for 1 hour in /tmp to keep page super fast
        $cacheFile = sys_get_temp_dir() . '/payprome_cuelinks_offers_v2.json';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached)) {
                return $cached;
            }
        }

        // Fetch from Cuelinks Official API v2
        $url = 'https://www.cuelinks.com/api/v2/offers.json?per_page=30';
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

        if ($httpCode === 200 && is_string($response)) {
            $data = json_decode($response, true);
            $offers = $data['offers'] ?? [];
            if (is_array($offers) && !empty($offers)) {
                @file_put_contents($cacheFile, json_encode($offers));
                return $offers;
            }
        }

        // Curated fallback deals for approved partner brands (auto-monetized via Cuelinks JS)
        return $this->getCuratedPartnerDeals();
    }

    private function getCuratedPartnerDeals(): array
    {
        return [
            [
                'campaign_name' => 'OPPO India Store',
                'title' => 'Up to 15% Instant Bank Discount + No-Cost EMI on Reno & F-Series Smartphones',
                'coupon_code' => '',
                'affiliate_url' => 'https://www.oppo.com/in/store/',
                'end_date' => '2026-12-31',
                'description' => 'Official OPPO India Store offers on latest 5G smartphones, earbuds, and smartwatches with exchange bonus.'
            ],
            [
                'campaign_name' => 'Tata CLiQ',
                'title' => 'Extra 10% Off on Fashion, Footwear, Watches & Electronics',
                'coupon_code' => 'CLIQ10',
                'affiliate_url' => 'https://www.tatacliq.com/',
                'end_date' => '2026-12-31',
                'description' => 'Shop 100% authentic brands on Tata CLiQ with instant bank discounts and festive deals.'
            ],
            [
                'campaign_name' => 'AJIO',
                'title' => 'Flat ₹500 Off on Minimum Purchase of ₹2,499 on Trendy Fashion',
                'coupon_code' => 'AJIO500',
                'affiliate_url' => 'https://www.ajio.com/',
                'end_date' => '2026-12-31',
                'description' => 'Applicable on curated mens, womens, and kids fashion collections on AJIO.'
            ],
            [
                'campaign_name' => 'OnePlus India',
                'title' => 'Instant Bank Discount up to ₹4,000 + Exchange Bonus on OnePlus Flagships',
                'coupon_code' => '',
                'affiliate_url' => 'https://www.oneplus.in/',
                'end_date' => '2026-12-31',
                'description' => 'Special bundle savings on OnePlus smartphones, Nord series, Pads, and Buds.'
            ],
            [
                'campaign_name' => 'Croma Retail',
                'title' => 'Up to ₹5,000 Cashback on Home Appliances, Laptops & Smart TVs',
                'coupon_code' => '',
                'affiliate_url' => 'https://www.croma.com/',
                'end_date' => '2026-12-31',
                'description' => 'Grab instant savings on ACs, refrigerators, washing machines, and laptops at Croma.'
            ],
            [
                'campaign_name' => 'Samsung India',
                'title' => 'Exclusive Referral & Bank Cashback Deals on Galaxy Smartphones & Tablets',
                'coupon_code' => '',
                'affiliate_url' => 'https://www.samsung.com/in/offer/',
                'end_date' => '2026-12-31',
                'description' => 'Shop directly from Samsung Shop India with instant bank offers and exchange benefits.'
            ],
        ];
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