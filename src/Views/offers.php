<?php
$e = static fn($str): string => htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$activeTab = strtolower(trim((string) ($_GET['tab'] ?? 'all')));
if (!in_array($activeTab, ['all', 'coupons', 'shopping', 'travel'], true)) {
    $activeTab = 'all';
}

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
        'BookMyShow'            => ['bookmyshow.com', ['bookmyshow']],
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

// Direct Partner Portals for Travel & Shopping (Auto-monetized via Cuelinks JS)
$travelPartners = [
    ['name' => 'MakeMyTrip', 'tag' => 'Flights, Hotels & Holidays', 'offer' => 'Up to ₹5,000 Off on Domestic & Int. Flights', 'url' => 'https://www.makemytrip.com/', 'domain' => 'makemytrip.com', 'btn' => 'Book on MakeMyTrip'],
    ['name' => 'Goibibo', 'tag' => 'Hotels, Flights & Cabs', 'offer' => 'Flat 15% Off on Hotel Bookings + Bank Deals', 'url' => 'https://www.goibibo.com/', 'domain' => 'goibibo.com', 'btn' => 'Book on Goibibo'],
    ['name' => 'EaseMyTrip', 'tag' => 'Zero Convenience Fee Flights', 'offer' => 'Save up to ₹3,000 on Flight & Bus Tickets', 'url' => 'https://www.easemytrip.com/', 'domain' => 'easemytrip.com', 'btn' => 'Book on EaseMyTrip'],
    ['name' => 'Cleartrip', 'tag' => 'Flights & Hotel Stays', 'offer' => 'Instant Bank Discounts on Round-Trip Flights', 'url' => 'https://www.cleartrip.com/', 'domain' => 'cleartrip.com', 'btn' => 'Book on Cleartrip'],
    ['name' => 'RedBus', 'tag' => 'Online Bus Ticket Booking', 'offer' => 'Up to ₹250 Off on AC Sleeper & Volvo Buses', 'url' => 'https://www.redbus.in/', 'domain' => 'redbus.in', 'btn' => 'Book Bus Ticket'],
    ['name' => 'AbhiBus', 'tag' => 'Intercity & Volvo Bus Tickets', 'offer' => 'Flat ₹200 Cashback + Zero Booking Fee', 'url' => 'https://www.abhibus.com/', 'domain' => 'abhibus.com', 'btn' => 'Book on AbhiBus'],
    ['name' => 'Ixigo', 'tag' => 'Flights, Trains & Bus Booking', 'offer' => 'Up to ₹1,500 Off on First Flight Booking', 'url' => 'https://www.ixigo.com/', 'domain' => 'ixigo.com', 'btn' => 'Book on Ixigo'],
    ['name' => 'Yatra', 'tag' => 'Domestic Flights & Tour Packages', 'offer' => 'Save up to ₹4,000 with Partner Bank Cards', 'url' => 'https://www.yatra.com/', 'domain' => 'yatra.com', 'btn' => 'Book on Yatra'],
    ['name' => 'OYO Rooms', 'tag' => 'Budget & Premium Hotel Stays', 'offer' => 'Up to 60% Off on Verified Hotel Stays', 'url' => 'https://www.oyorooms.com/', 'domain' => 'oyorooms.com', 'btn' => 'Book on OYO'],
    ['name' => 'Booking.com', 'tag' => 'Hotels, Resorts & Stays Worldwide', 'offer' => 'Get 15% Off on Early Getaway Deals', 'url' => 'https://www.booking.com/', 'domain' => 'booking.com', 'btn' => 'Book on Booking.com'],
    ['name' => 'Agoda', 'tag' => 'India & Global Hotels', 'offer' => 'Up to 40% Off on Verified Hotel Stays', 'url' => 'https://www.agoda.com/', 'domain' => 'agoda.com', 'btn' => 'Book Hotel on Agoda'],
    ['name' => 'BookMyShow', 'tag' => 'Movies, Events & Live Shows', 'offer' => 'Buy 1 Get 1 & Bank Offers on Movie Tickets', 'url' => 'https://in.bookmyshow.com/', 'domain' => 'bookmyshow.com', 'btn' => 'Book Movie Tickets'],
    ['name' => 'PVR INOX', 'tag' => 'Cinema & IMAX Movie Tickets', 'offer' => 'Flat 20% Off on Food & Movie Combos', 'url' => 'https://www.pvrcinemas.com/', 'domain' => 'pvrcinemas.com', 'btn' => 'Book on PVR INOX'],
    ['name' => 'Akbar Travels', 'tag' => 'International Flights & Visa', 'offer' => 'Up to ₹3,500 Off on International Airfare', 'url' => 'https://www.akbartravels.com/', 'domain' => 'akbartravels.com', 'btn' => 'Book on Akbar Travels'],
    ['name' => 'Skyscanner', 'tag' => 'Compare Cheapest Flight Fares', 'offer' => 'Compare 100+ Airlines for Lowest Prices', 'url' => 'https://www.skyscanner.co.in/', 'domain' => 'skyscanner.co.in', 'btn' => 'Search on Skyscanner'],
    ['name' => 'IRCTC Tourism', 'tag' => 'Train & Tour Packages', 'offer' => 'Official Indian Railways Ticket & Holiday Portal', 'url' => 'https://www.irctc.co.in/', 'domain' => 'irctc.co.in', 'btn' => 'Book Train Ticket'],
];

$shoppingPartners = [
    ['name' => 'Amazon.in', 'tag' => 'Mobiles, Electronics & Home', 'offer' => 'Up to 60% Off + Instant Bank Cashback', 'url' => 'https://www.amazon.in/?tag=payprome-21', 'domain' => 'amazon.in', 'btn' => 'Shop on Amazon'],
    ['name' => 'Flipkart', 'tag' => 'Fashion, Mobiles & Appliances', 'offer' => 'Super Value Days + Extra Exchange Bonus', 'url' => 'https://fktr.in/ExLdiXu', 'domain' => 'flipkart.com', 'btn' => 'Shop on Flipkart'],
    ['name' => 'Myntra', 'tag' => 'Branded Fashion & Footwear', 'offer' => '40%–70% Off on Top Apparel & Lifestyle Brands', 'url' => 'https://myntr.it/J0aX5Mi', 'domain' => 'myntra.com', 'btn' => 'Shop on Myntra'],
    ['name' => 'AJIO', 'tag' => 'Trendy Styles & Sneakers', 'offer' => 'Flat ₹500 Off on Orders Above ₹2,499', 'url' => 'https://ajiio.in/aKWxj0y', 'domain' => 'ajio.com', 'btn' => 'Shop on AJIO'],
    ['name' => 'Tata CLiQ', 'tag' => 'Authentic Luxury & Gadgets', 'offer' => 'Extra 10% Instant Discount on Top Brands', 'url' => 'https://bitli.in/Ux6aV5r', 'domain' => 'tatacliq.com', 'btn' => 'Shop on Tata CLiQ'],
    ['name' => 'Croma', 'tag' => 'Laptops, TVs & Home Appliances', 'offer' => 'Up to ₹5,000 Bank Cashback + No-Cost EMI', 'url' => 'https://bitli.in/MLuz3f3', 'domain' => 'croma.com', 'btn' => 'Shop on Croma'],
    ['name' => 'Nykaa', 'tag' => 'Beauty, Skincare & Wellness', 'offer' => 'Up to 40% Off + Free Gifts on Top Combos', 'url' => 'https://bitli.in/y6eScUr', 'domain' => 'nykaa.com', 'btn' => 'Shop on Nykaa'],
    ['name' => 'OPPO Store', 'tag' => 'Official 5G Smartphones', 'offer' => 'Up to 15% Bank Discount + Exchange Bonus', 'url' => 'https://www.oppo.com/in/store/', 'domain' => 'oppo.com', 'btn' => 'Shop OPPO Store'],
    ['name' => 'Meesho', 'tag' => 'Lowest Price Fashion & Home', 'offer' => 'Up to 70% Off on Trending Styles & Essentials', 'url' => 'https://www.meesho.com/', 'domain' => 'meesho.com', 'btn' => 'Shop on Meesho'],
    ['name' => 'boAt Lifestyle', 'tag' => 'Earbuds, Smartwatches & Audio', 'offer' => 'Up to 65% Off on Wireless Audio & Wearables', 'url' => 'https://www.boat-lifestyle.com/', 'domain' => 'boat-lifestyle.com', 'btn' => 'Shop on boAt'],
    ['name' => 'Mamaearth', 'tag' => 'Toxin-Free Skincare & Haircare', 'offer' => 'Flat 20%–35% Off + Free Gifts on Orders', 'url' => 'https://mamaearth.in/', 'domain' => 'mamaearth.in', 'btn' => 'Shop Mamaearth'],
    ['name' => 'FirstCry', 'tag' => 'Baby, Kids & Maternity Store', 'offer' => 'Up to 50% Off on Kids Fashion & Baby Care', 'url' => 'https://www.firstcry.com/', 'domain' => 'firstcry.com', 'btn' => 'Shop on FirstCry'],
    ['name' => 'Samsung India', 'tag' => 'Galaxy Phones, TVs & Appliances', 'offer' => 'Instant Bank Cashback + Exchange Benefits', 'url' => 'https://www.samsung.com/in/offer/', 'domain' => 'samsung.com', 'btn' => 'Shop Samsung'],
    ['name' => 'OnePlus India', 'tag' => 'Flagship 5G Phones & Buds', 'offer' => 'Up to ₹4,000 Instant Bank Discount', 'url' => 'https://www.oneplus.in/', 'domain' => 'oneplus.in', 'btn' => 'Shop OnePlus'],
    ['name' => 'Lenskart', 'tag' => 'Eyeglasses, Sunglasses & Lenses', 'offer' => 'Buy 1 Get 1 Free with Gold Membership', 'url' => 'https://www.lenskart.com/', 'domain' => 'lenskart.com', 'btn' => 'Shop Lenskart'],
    ['name' => 'Domino\'s Pizza', 'tag' => 'Online Food & Pizza Delivery', 'offer' => 'Up to ₹300 Off on Online Pizza Orders', 'url' => 'https://www.dominos.co.in/', 'domain' => 'dominos.co.in', 'btn' => 'Order Domino\'s'],
];

// Automatically append ALL other shopping brands connected via Cuelinks API
$seenShoppingBrands = [];
foreach ($shoppingPartners as $spItem) {
    $seenShoppingBrands[strtolower(preg_replace('/[^a-z0-9]/i', '', $spItem['name']))] = true;
}

foreach ($offers as $apiOffer) {
    $textBlob = strtolower(($apiOffer['title'] ?? '') . ' ' . ($apiOffer['description'] ?? '') . ' ' . ($apiOffer['category'] ?? ''));
    $isTravel = (bool) preg_match('/flight|hotel|bus|train|makemytrip|goibibo|easemytrip|cleartrip|redbus|agoda|booking|travel|holiday|ticket|movie|bookmyshow/i', $textBlob);
    if ($isTravel) {
        continue;
    }

    [$apiBrandName, $apiLogoUrl] = $extractBrandInfo($apiOffer);
    $brandKey = strtolower(preg_replace('/[^a-z0-9]/i', '', $apiBrandName));

    if ($brandKey === '' || $brandKey === 'partnerbrand' || isset($seenShoppingBrands[$brandKey])) {
        continue;
    }

    $seenShoppingBrands[$brandKey] = true;
    $cleanOfferTitle = $cleanText($apiOffer['title'] ?? 'Special Partner Savings');
    $discountBadge   = $extractDiscountInfo($cleanOfferTitle, $cleanText($apiOffer['description'] ?? ''));
    $storeUrl        = $apiOffer['affiliate_url'] ?? ($apiOffer['url'] ?? '#');

    $shoppingPartners[] = [
        'name'     => $apiBrandName,
        'tag'      => 'Verified Partner Store',
        'offer'    => $discountBadge !== 'SPECIAL SAVINGS' ? $discountBadge . ' — ' . mb_strimwidth($cleanOfferTitle, 0, 42, '...') : mb_strimwidth($cleanOfferTitle, 0, 55, '...'),
        'url'      => $storeUrl,
        'domain'   => '',
        'logo_url' => $apiLogoUrl,
        'btn'      => 'Shop on ' . $apiBrandName,
    ];
}

// Filter live offers based on selected tab
$filteredOffers = [];
foreach ($offers as $offer) {
    $rawCode      = strtoupper(trim((string) ($offer['coupon_code'] ?? '')));
    $invalidCodes = ['', 'DEAL-ACTIVATED', 'DEAL ACTIVATED', 'NO CODE', 'NO CODE REQUIRED', 'NONE', 'NA', 'N/A'];
    $hasValidCode = !in_array($rawCode, $invalidCodes, true) && strpos($rawCode, ' ') === false && strlen($rawCode) <= 22;

    $textBlob = strtolower(($offer['title'] ?? '') . ' ' . ($offer['description'] ?? '') . ' ' . ($offer['category'] ?? ''));
    $isTravelOffer = (bool) preg_match('/flight|hotel|bus|train|makemytrip|goibibo|easemytrip|cleartrip|redbus|agoda|booking|travel|holiday|ticket|movie|bookmyshow/i', $textBlob);

    if ($activeTab === 'coupons' && !$hasValidCode) {
        continue;
    }
    if ($activeTab === 'travel' && !$isTravelOffer) {
        continue;
    }
    if ($activeTab === 'shopping' && $isTravelOffer) {
        continue;
    }

    $filteredOffers[] = $offer;
}

$heroConfig = [
    'all'      => ['badge' => 'Live Verified Deals & Promo Codes', 'title' => 'Top Shopping Deals, Travel & Discount Coupons', 'sub' => 'Save extra on Shopping, Flights, Buses, Hotels & Movies with verified promo codes updated automatically.'],
    'coupons'  => ['badge' => '100% Verified Promo Codes', 'title' => 'Exclusive Discount Coupon Codes', 'sub' => 'Copy single-click promo codes and apply at checkout for instant savings on top partner websites.'],
    'shopping' => ['badge' => 'Top Indian E-Commerce Stores', 'title' => 'Online Shopping Deals & Partner Stores', 'sub' => 'Shop directly from Amazon, Flipkart, Myntra, AJIO, Tata CLiQ, Croma & more with extra partner savings.'],
    'travel'   => ['badge' => 'Flights • Trains • Buses • Hotels • Movies', 'title' => 'Ticket & Travel Booking Partners', 'sub' => 'Book flight tickets, train/bus seats, hotels & movie tickets directly on India’s top travel platforms.'],
][$activeTab];
?>

<!-- Dynamic Hero Banner -->
<section class="bg-gradient-to-r from-promeDark via-promeBlue to-blue-800 text-white py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <span class="inline-block bg-promeCyan text-promeDark text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
            <?= $e($heroConfig['badge']) ?>
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-3"><?= $e($heroConfig['title']) ?></h1>
        <p class="text-blue-100 max-w-2xl mx-auto text-sm sm:text-base">
            <?= $e($heroConfig['sub']) ?>
        </p>

        <!-- Category Switcher Tabs -->
        <div class="mt-7 inline-flex flex-wrap justify-center gap-2 bg-white/10 p-1.5 rounded-2xl border border-white/15">
            <a href="/offers?tab=all"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'all' ? 'bg-white text-promeDark shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-layer-group mr-1.5"></i> All Offers
            </a>
            <a href="/offers?tab=coupons"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'coupons' ? 'bg-amber-400 text-slate-950 shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-ticket mr-1.5"></i> Promo Coupons
            </a>
            <a href="/offers?tab=shopping"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'shopping' ? 'bg-emerald-400 text-slate-950 shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-bag-shopping mr-1.5"></i> Online Shopping
            </a>
            <a href="/offers?tab=travel"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'travel' ? 'bg-promeCyan text-promeDark shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-plane-departure mr-1.5"></i> Ticket &amp; Travel
            </a>
		
        </div>
		
    </div>
</section>
<!-- Universal Brand / Company Search Bar (All Offers, Coupons, Shopping, Travel) -->
<div class="max-w-2xl mx-auto mt-6 px-4">
    <div class="relative flex items-center bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <span class="pl-4 text-slate-400">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>
        <input 
            type="text" 
            id="brandSearchInput" 
            oninput="filterOffersByCompany()" 
            placeholder="Search company or brand (e.g. Amazon, Flipkart, Myntra, MakeMyTrip, IRCTC, Boat)..." 
            class="w-full py-3.5 px-3.5 text-sm text-slate-800 placeholder-slate-400 outline-none"
        >
        <button 
            type="button" 
            id="clearSearchBtn" 
            onclick="clearBrandSearch()" 
            style="display:none;" 
            class="pr-4 text-xs font-bold text-slate-400 hover:text-red-600 cursor-pointer"
        >
            Clear &times;
        </button>
    </div>
    <p id="searchResultCount" class="text-center text-xs text-slate-600 mt-2 font-semibold" style="display:none;"></p>
</div>

<!-- No Results Box -->
<div id="noOffersFound" style="display:none;" class="max-w-xl mx-auto my-10 bg-white border border-slate-200 rounded-2xl p-8 text-center shadow-sm">
    <i class="fa-solid fa-magnifying-glass text-3xl text-slate-300 mb-3"></i>
    <h3 class="text-lg font-bold text-slate-800">No offers found for "<span id="searchedTermText"></span>"</h3>
    <p class="text-sm text-slate-500 mt-1">Try searching another brand name or switch to "All Offers".</p>
    <button type="button" onclick="clearBrandSearch()" class="mt-4 bg-promeBlue text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer">
        Show All Offers
    </button>
</div>

<script>
function filterOffersByCompany() {
    const input = document.getElementById('brandSearchInput');
    const query = input.value.toLowerCase().trim();
    const clearBtn = document.getElementById('clearSearchBtn');
    const countLabel = document.getElementById('searchResultCount');
    const noResultsBox = document.getElementById('noOffersFound');
    const searchedTermSpan = document.getElementById('searchedTermText');

    clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';

    const cards = document.querySelectorAll('main .grid > div');
    let visibleCount = 0;

    cards.forEach(card => {
        if (card.contains(input)) return;
        const text = card.innerText.toLowerCase();
        if (query === '' || text.includes(query)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (query.length > 0) {
        countLabel.style.display = 'block';
        countLabel.textContent = visibleCount + ' matching offer(s) found';
        if (visibleCount === 0) {
            noResultsBox.style.display = 'block';
            searchedTermSpan.textContent = input.value.trim();
        } else {
            noResultsBox.style.display = 'none';
        }
    } else {
        countLabel.style.display = 'none';
        noResultsBox.style.display = 'none';
    }
}

function clearBrandSearch() {
    const input = document.getElementById('brandSearchInput');
    input.value = '';
    filterOffersByCompany();
    input.focus();
}
</script>

<!-- Colorful Mega Flash Deals Grid (Shown on All Offers Tab) -->
<?php if ($activeTab === 'all'): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-fire text-rose-600 mr-2"></i> Today's Top Mega Deals &amp; Sale Banners
        </h2>
        <span class="text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg">Instant Partner Savings</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php
        $bannerDeals = [
            ['brand' => 'AJIO', 'badge' => 'MEGA FASHION', 'headline' => 'Flat 80% Off', 'sub' => 'Indian Garage Clothing, T-Shirts & Sneakers', 'price' => 'Starting ₹147', 'btn' => 'Grab 80% Deal', 'url' => 'https://ajiio.in/aKWxj0y', 'gradient' => 'from-slate-900 via-slate-800 to-blue-950'],
            ['brand' => 'Myntra', 'badge' => 'BEAUTY & FASHION', 'headline' => 'Upto 70% Off', 'sub' => 'Lakme Beauty Products & Top Brands', 'price' => 'Starting ₹134', 'btn' => 'Shop Beauty Deal', 'url' => 'https://myntr.it/J0aX5Mi', 'gradient' => 'from-pink-600 via-rose-600 to-fuchsia-800'],
            ['brand' => 'Amazon.in', 'badge' => 'BLOCKBUSTER SALE', 'headline' => 'Upto 60% Off', 'sub' => 'Mobiles, Electronics & Home Essentials', 'price' => '+ Bank Cashback', 'btn' => 'Shop on Amazon', 'url' => 'https://www.amazon.in/?tag=payprome-21', 'gradient' => 'from-amber-500 via-orange-600 to-slate-900'],
            ['brand' => 'Flipkart', 'badge' => 'SUPER VALUE', 'headline' => '50%–75% Off', 'sub' => 'Smartphones, Fashion & Appliances', 'price' => 'Exchange Bonus', 'btn' => 'Shop on Flipkart', 'url' => 'https://fktr.in/ExLdiXu', 'gradient' => 'from-blue-600 via-indigo-700 to-slate-900'],
            ['brand' => 'Nykaa', 'badge' => 'GLOW FEST', 'headline' => 'Upto 40% Off', 'sub' => 'Skincare, Makeup & Wellness Combos', 'price' => '+ Free Gifts', 'btn' => 'Shop on Nykaa', 'url' => 'https://bitli.in/y6eScUr', 'gradient' => 'from-rose-500 via-pink-700 to-purple-900'],
            ['brand' => 'MakeMyTrip', 'badge' => 'FLIGHTS & HOTELS', 'headline' => 'Flat ₹5,000 Off', 'sub' => 'Domestic Flights & Verified Hotel Stays', 'price' => 'Instant Off', 'btn' => 'Book Tickets', 'url' => 'https://bitli.in/2xXETWV', 'gradient' => 'from-red-600 via-rose-700 to-slate-900'],
            ['brand' => 'Croma', 'badge' => 'ELECTRONICS FEST', 'headline' => '₹5,000 Cashback', 'sub' => 'Laptops, Smart TVs & Home Appliances', 'price' => 'No-Cost EMI', 'btn' => 'Shop on Croma', 'url' => 'https://bitli.in/MLuz3f3', 'gradient' => 'from-teal-600 via-emerald-700 to-slate-900'],
            ['brand' => 'Tata CLiQ', 'badge' => 'LUXURY STORE', 'headline' => 'Extra 10% Off', 'sub' => 'Authentic Watches, Gadgets & Apparel', 'price' => '100% Genuine', 'btn' => 'Shop Tata CLiQ', 'url' => 'https://bitli.in/Ux6aV5r', 'gradient' => 'from-indigo-600 via-violet-700 to-slate-900'],
        ];
        foreach ($bannerDeals as $bd):
        ?>
            <a href="<?= $e($bd['url']) ?>" target="_blank" rel="nofollow sponsored noopener"
               class="rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition flex flex-col justify-between group">
                <div class="bg-gradient-to-br <?= $bd['gradient'] ?> p-5 text-white">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="bg-white text-slate-950 text-xs font-black px-3 py-1 rounded-full"><?= $e($bd['brand']) ?></span>
                        <span class="bg-amber-400 text-slate-950 text-[10px] font-extrabold px-2 py-0.5 rounded-md"><?= $e($bd['badge']) ?></span>
                    </div>
                    <div class="text-2xl font-black tracking-tight mb-1"><?= $e($bd['headline']) ?></div>
                    <p class="text-xs text-white/90 line-clamp-2"><?= $e($bd['sub']) ?></p>
                </div>
                <div class="px-4 py-3 bg-white flex items-center justify-between gap-2">
                    <span class="text-xs font-extrabold text-slate-900"><?= $e($bd['price']) ?></span>
                    <span class="inline-flex items-center gap-1 bg-emerald-600 group-hover:bg-promeBlue text-white text-xs font-extrabold px-3.5 py-2 rounded-xl transition">
                        <span><?= $e($bd['btn']) ?></span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Direct Travel & Ticket Booking Portals (Shown on Travel Tab) -->
<?php if ($activeTab === 'travel'): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-plane-up text-promeBlue mr-2"></i> Official Ticket &amp; Travel Booking Websites
        </h2>
        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">Direct Partner Portals</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($travelPartners as $tp): ?>
            <div class="bg-white rounded-2xl border border-slate-300 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <img src="https://www.google.com/s2/favicons?domain=<?= urlencode($tp['domain']) ?>&sz=64"
                             alt="<?= $e($tp['name']) ?>" class="w-8 h-8 rounded-lg border border-slate-200 p-1 bg-white">
                        <div>
                            <h3 class="font-extrabold text-slate-950 text-base leading-tight"><?= $e($tp['name']) ?></h3>
                            <span class="text-[11px] font-semibold text-slate-500"><?= $e($tp['tag']) ?></span>
                        </div>
                    </div>
                    <div class="bg-amber-400 text-slate-950 text-xs font-black px-3 py-1.5 rounded-lg mb-4">
                        <i class="fa-solid fa-bolt mr-1"></i> <?= $e($tp['offer']) ?>
                    </div>
                </div>
                <a href="<?= $e($tp['url']) ?>" target="_blank" rel="nofollow sponsored noopener"
                   class="w-full inline-flex items-center justify-center gap-2 bg-promeBlue hover:bg-promeDark text-white text-xs font-extrabold py-2.5 px-4 rounded-xl transition">
                    <span><?= $e($tp['btn']) ?></span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Direct Online Shopping Stores (Shown on Shopping Tab) -->
<?php if ($activeTab === 'shopping'): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-bag-shopping text-promeBlue mr-2"></i> Official Online Shopping Websites
        </h2>
        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">Verified Partner Stores</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($shoppingPartners as $sp): ?>
            <div class="bg-white rounded-2xl border border-slate-300 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <?php $partnerImg = !empty($sp['logo_url']) ? $sp['logo_url'] : ('https://www.google.com/s2/favicons?domain=' . urlencode($sp['domain']) . '&sz=64'); ?>
                        <img src="<?= $e($partnerImg) ?>"
                             alt="<?= $e($sp['name']) ?>" class="w-8 h-8 rounded-lg border border-slate-200 p-1 bg-white object-contain"
                             onerror="this.style.display='none'">
                        <div>
                            <h3 class="font-extrabold text-slate-950 text-base leading-tight"><?= $e($sp['name']) ?></h3>
                            <span class="text-[11px] font-semibold text-slate-500"><?= $e($sp['tag']) ?></span>
                        </div>
                    </div>
                    <div class="bg-amber-400 text-slate-950 text-xs font-black px-3 py-1.5 rounded-lg mb-4">
                        <i class="fa-solid fa-bolt mr-1"></i> <?= $e($sp['offer']) ?>
                    </div>
                </div>
                <a href="<?= $e($sp['url']) ?>" target="_blank" rel="nofollow sponsored noopener"
                   class="w-full inline-flex items-center justify-center gap-2 bg-promeBlue hover:bg-promeDark text-white text-xs font-extrabold py-2.5 px-4 rounded-xl transition">
                    <span><?= $e($sp['btn']) ?></span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Live Cuelinks Coupons & Offers Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-tags text-promeBlue mr-2"></i>
            <?= $activeTab === 'travel' ? 'Live Travel & Ticket Coupons' : ($activeTab === 'coupons' ? 'Active Promo Codes (Copy & Apply)' : 'Latest Brand Coupons & Deals') ?>
        </h2>
        <span class="text-xs text-slate-600 font-semibold">Auto-updated hourly</span>
    </div>

    <?php if (empty($filteredOffers)): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
            <i class="fa-solid fa-ticket text-3xl text-promeBlue mb-2"></i>
            <h3 class="text-base font-bold text-slate-800 mb-1">
                <?= $activeTab === 'travel' ? 'Use Any Official Booking Portal Above for Instant Ticket Deals!' : 'More Live Coupons Syncing Soon!' ?>
            </h3>
            <p class="text-xs text-slate-500 mb-4">Click any partner website above or explore all live shopping deals.</p>
            <a href="/offers?tab=all" class="inline-block bg-promeBlue text-white text-xs font-bold px-5 py-2.5 rounded-xl">
                View All Live Deals
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($filteredOffers as $offer):
                [$brandName, $logoUrl] = $extractBrandInfo($offer);
                $offerTitle   = $cleanText($offer['title'] ?? 'Special Discount Offer');
                $terms        = $cleanText($offer['description'] ?? ($offer['terms'] ?? ''));
                $discountText = $extractDiscountInfo($offerTitle, $terms);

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
        <strong>Affiliate Disclosure:</strong> PayProme partners with leading brands via affiliate networks and may earn a small commission when you shop or book tickets through our links at no extra cost to you.
    </div>
</section>