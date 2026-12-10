<?php
$e = static fn($str): string => htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$cleanText = static function ($text): string {
    $decoded = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $decoded = str_replace("\xC2\xA0", ' ', $decoded);
    return trim((string) preg_replace('/\s+/', ' ', $decoded));
};

$extractBrandInfo = static function (array $offer) use ($cleanText): array {
    $brandName = '';
    foreach (['campaign_name', 'campaign', 'merchant_name', 'merchant', 'brand_name', 'store_name'] as $key) {
        if (!empty($offer[$key]) && is_string($offer[$key])) {
            $brandName = trim($offer[$key]);
            break;
        }
        if (!empty($offer[$key]['name']) && is_string($offer[$key]['name'])) {
            $brandName = trim($offer[$key]['name']);
            break;
        }
    }

    $brandMap = [
        'boAt'                  => ['boat-lifestyle.com', ['boat']],
        'Sleepwell'             => ['mysleepwell.com', ['sleepwell']],
        'BigMuscles Nutrition'  => ['bigmusclesnutrition.com', ['bigmuscles']],
        'mCaffeine'             => ['mcaffeine.com', ['mcaffeine', 'detan soap', 'coffee']],
        'Dot & Key'             => ['dotandkey.com', ['dot & key', 'dot and key']],
        'My Designation'        => ['mydesignation.com', ['my designation', 'mydesignation']],
        'Mamaearth'             => ['mamaearth.in', ['mamaearth']],
        'AJIO'                  => ['ajio.com', ['ajio']],
        'Myntra'                => ['myntra.com', ['myntra']],
        'Flipkart'              => ['flipkart.com', ['flipkart']],
        'Amazon'                => ['amazon.in', ['amazon']],
        'Tata CLiQ'             => ['tatacliq.com', ['tatacliq', 'tata cliq']],
        'Croma'                 => ['croma.com', ['croma']],
        'OPPO'                  => ['oppo.com', ['oppo']],
        'OnePlus'               => ['oneplus.in', ['oneplus']],
        'Samsung'               => ['samsung.com', ['samsung']],
        'MakeMyTrip'            => ['makemytrip.com', ['makemytrip']],
        'Goibibo'               => ['goibibo.com', ['goibibo']],
        'EaseMyTrip'            => ['easemytrip.com', ['easemytrip']],
        'Cleartrip'             => ['cleartrip.com', ['cleartrip']],
        'Agoda'                 => ['agoda.com', ['agoda']],
        'Booking.com'           => ['booking.com', ['booking.com']],
        'RedBus'                => ['redbus.in', ['redbus']],
        'Nykaa'                 => ['nykaa.com', ['nykaa']],
    ];

    $haystack = $cleanText($brandName . ' ' . ($offer['title'] ?? '') . ' ' . ($offer['description'] ?? ''));
    $domain = '';

    foreach ($brandMap as $label => [$brandDomain, $keywords]) {
        foreach ($keywords as $kw) {
            if (stripos($haystack, $kw) !== false) {
                if ($brandName === '') {
                    $brandName = $label;
                }
                $domain = $brandDomain;
                break 2;
            }
        }
    }

    if ($brandName === '') {
        $brandName = 'Partner Brand';
    }

    $logoUrl = '';
    foreach (['image_url', 'logo_url', 'campaign_logo', 'merchant_logo'] as $imgKey) {
        if (!empty($offer[$imgKey]) && is_string($offer[$imgKey])) {
            $logoUrl = trim($offer[$imgKey]);
            break;
        }
    }
    if ($logoUrl === '' && !empty($offer['campaign']['logo']) && is_string($offer['campaign']['logo'])) {
        $logoUrl = trim($offer['campaign']['logo']);
    }
    if ($logoUrl === '' && $domain !== '') {
        $logoUrl = 'https://www.google.com/s2/favicons?domain=' . urlencode($domain) . '&sz=64';
    }

    return [$brandName, $logoUrl];
};

$extractDiscountInfo = static function (string $title, string $desc): string {
    $combined = $title . ' ' . $desc;
    if (preg_match('/((?:up\s*to|flat|extra)?\s*(?:₹|rs\.?)\s*[\d,]+\s*off)/i', $combined, $m)) {
        return strtoupper(trim($m[1]));
    }
    if (preg_match('/((?:up\s*to|flat|extra)?\s*\d+\s*%\s*off)/i', $combined, $m)) {
        return strtoupper(trim($m[1]));
    }
    if (preg_match('/(buy\s*\d+\s*get\s*\d+(?:\s*(?:free|complimentary))?)/i', $combined, $m)) {
        return strtoupper(trim($m[1]));
    }
    if (preg_match('/((?:starting\s*(?:at|from)|from\s*only)\s*(?:₹|rs\.?)\s*[\d,]+)/i', $combined, $m)) {
        return strtoupper(trim($m[1]));
    }
    return 'SPECIAL SAVINGS';
};
?>

<!-- Hero Banner -->
<section class="bg-gradient-to-r from-promeDark via-promeBlue to-blue-800 text-white py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <span class="inline-block bg-promeCyan text-promeDark text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
            Live Verified Deals &amp; Promo Codes
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-3">Top Shopping Deals &amp; Discount Coupons</h1>
        <p class="text-blue-100 max-w-2xl mx-auto text-sm sm:text-base">
            Save extra on Flipkart, Myntra, Ajio, Electronics, Fashion &amp; Travel with verified promo codes updated automatically.
        </p>
    </div>
</section>

<!-- Live Cuelinks Coupons & Offers Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-tags text-promeBlue mr-2"></i> Latest Brand Coupons &amp; Offers
        </h2>
        <span class="text-xs text-slate-600 font-semibold">Auto-updated hourly</span>
    </div>

    <?php if (empty($offers)): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <i class="fa-solid fa-gift text-4xl text-promeCyan mb-3"></i>
            <h3 class="text-lg font-bold text-slate-800 mb-1">New Deals Loading Soon!</h3>
            <p class="text-sm text-slate-500 mb-4">Fresh coupons and brand offers are being synced. Please check back in a little while.</p>
            <a href="/" class="inline-block bg-promeBlue text-white text-sm font-bold px-6 py-2.5 rounded-xl">
                Back to Recharge &amp; Bills
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($offers as $offer):
                [$brandName, $logoUrl] = $extractBrandInfo($offer);
                $offerTitle   = $cleanText($offer['title'] ?? 'Special Discount Offer');
                $terms        = $cleanText($offer['description'] ?? ($offer['terms'] ?? ''));
                $discountText = $extractDiscountInfo($offerTitle, $terms);

                // Validate real single-word promo codes (exclude sentences & fake placeholders)
                $rawCode      = strtoupper(trim((string) ($offer['coupon_code'] ?? '')));
                $invalidCodes = ['', 'DEAL-ACTIVATED', 'DEAL ACTIVATED', 'NO CODE', 'NO CODE REQUIRED', 'NONE', 'NA', 'N/A'];
                $isValidCode  = !in_array($rawCode, $invalidCodes, true)
                                && strpos($rawCode, ' ') === false
                                && strlen($rawCode) <= 22;
                $couponCode   = $isValidCode ? $rawCode : '';

                $offerUrl     = $offer['affiliate_url'] ?? ($offer['url'] ?? '#');
                $endDate      = $offer['end_date'] ?? '';
            ?>
                <div class="bg-white rounded-2xl border border-slate-300 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                    <div>
                        <!-- Top Row: Dark Brand Pill + Status -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="inline-flex items-center gap-2 bg-slate-900 text-white text-xs font-extrabold px-3 py-1.5 rounded-lg shadow-xs">
                                <?php if ($logoUrl !== ''): ?>
                                    <img src="<?= $e($logoUrl) ?>" alt="<?= $e($brandName) ?>"
                                         class="w-4 h-4 rounded-sm object-contain bg-white p-0.5"
                                         onerror="this.style.display='none'">
                                <?php else: ?>
                                    <i class="fa-solid fa-store text-promeCyan text-xs"></i>
                                <?php endif; ?>
                                <span><?= $e($brandName) ?></span>
                            </div>

                            <?php if ($couponCode !== ''): ?>
                                <span class="bg-emerald-600 text-white text-[11px] font-extrabold px-2.5 py-1 rounded-md tracking-wide">
                                    COUPON CODE
                                </span>
                            <?php else: ?>
                                <span class="bg-blue-700 text-white text-[11px] font-extrabold px-2.5 py-1 rounded-md tracking-wide">
                                    DIRECT DEAL
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Dark High-Contrast Discount / Savings Banner -->
                        <div class="mb-3 inline-flex items-center gap-1.5 bg-amber-400 text-slate-950 text-xs font-black px-3 py-1 rounded-md shadow-xs">
                            <i class="fa-solid fa-bolt text-slate-950 text-[11px]"></i>
                            <span>SAVE: <?= $e($discountText) ?></span>
                        </div>

                        <h3 class="font-extrabold text-slate-950 text-base leading-snug mb-2">
                            <?= $e($offerTitle) ?>
                        </h3>

                        <?php if ($terms !== ''): ?>
                            <p class="text-xs text-slate-600 line-clamp-2 mb-4 leading-relaxed">
                                <?= $e($terms) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="pt-3 border-t border-slate-200">
                        <?php if ($couponCode !== ''): ?>
                            <!-- High-Contrast Dark Coupon Code Box -->
                            <div class="flex items-center justify-between bg-slate-900 border-2 border-dashed border-promeCyan rounded-xl px-3.5 py-2.5 mb-3 shadow-inner">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase text-slate-400">Code:</span>
                                    <span class="font-mono font-black text-base text-amber-300 tracking-widest select-all">
                                        <?= $e($couponCode) ?>
                                    </span>
                                </div>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText('<?= $e($couponCode) ?>'); this.innerText='COPIED!'; this.classList.replace('bg-promeCyan','bg-emerald-400'); setTimeout(()=>{this.innerText='COPY'; this.classList.replace('bg-emerald-400','bg-promeCyan');}, 2000);"
                                        class="bg-promeCyan hover:bg-white text-promeDark text-xs font-black px-3 py-1 rounded-lg transition cursor-pointer">
                                    COPY
                                </button>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-slate-600">
                                <?= $endDate !== '' ? 'Valid till: ' . $e(substr((string) $endDate, 0, 10)) : 'Limited Time Offer' ?>
                            </span>
                            <a href="<?= $e($offerUrl) ?>" target="_blank" rel="nofollow sponsored noopener"
                               class="bg-promeBlue hover:bg-promeDark text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                                <?= $couponCode !== '' ? 'Copy & Shop' : 'Grab Deal' ?> <i class="fa-solid fa-chevron-right ml-1 text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Affiliate Disclosure -->
    <div class="mt-10 bg-slate-100 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 text-center">
        <strong>Affiliate Disclosure:</strong> PayProme partners with leading brands via affiliate networks and may earn a small commission when you shop through our links at no extra cost to you.
    </div>
</section>