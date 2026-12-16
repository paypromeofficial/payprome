<?php
$e = static fn($str): string => htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$activeTab = strtolower(trim((string) ($_GET['tab'] ?? 'all')));
if (!in_array($activeTab, ['all', 'coupons', 'shopping', 'travel', 'health', 'finance'], true)) {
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
        'Zandu Care'            => ['zanducare.com', ['zandu']],
        'Jeena Sikho'           => ['jeenasikho.com', ['jeena sikho', 'shuddhi']],
        'Krishna Ayurved'       => ['krishnaayurved.com', ['krishna ayurved']],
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

// Direct Partner Portals for Travel & Tickets
$travelPartners = [
    ['name' => 'Air India', 'tag' => 'Domestic & International Flights', 'offer' => 'Special Fares & Instant Partner Savings', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.airindia.com', 'domain' => 'airindia.com', 'btn' => 'Book on Air India'],
    ['name' => 'Akasa Air', 'tag' => 'Affordable Domestic Flights', 'offer' => 'Lowest Airfares & Zero-Hassle Booking', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.akasaair.com%2F', 'domain' => 'akasaair.com', 'btn' => 'Book on Akasa Air'],
    ['name' => 'IndiGo Flights', 'tag' => 'India\'s Largest Airline Network', 'offer' => 'Exclusive App Deals & Lowest Flight Fares', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fplay.google.com%2Fstore%2Fapps%2Fdetails%3Fid%3Din.goindigo.android', 'domain' => 'goindigo.in', 'btn' => 'Book IndiGo'],
    ['name' => 'Cleartrip', 'tag' => 'Flights & Hotel Stays', 'offer' => 'Instant Bank Discounts on Round-Trip Flights', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.cleartrip.com%2F', 'domain' => 'cleartrip.com', 'btn' => 'Book on Cleartrip'],
    ['name' => 'Goibibo Hotels', 'tag' => 'Verified Hotels & Stays', 'offer' => 'Flat 15% Off on Hotel Bookings + Bank Deals', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.goibibo.com%2Fhotels', 'domain' => 'goibibo.com', 'btn' => 'Book on Goibibo'],
    ['name' => 'ITC Hotels', 'tag' => 'Luxury Hotels & Resorts', 'offer' => 'Luxury Stay Packages & Member Privileges', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.itchotels.com', 'domain' => 'itchotels.com', 'btn' => 'Book ITC Hotels'],
    ['name' => 'MakeMyTrip', 'tag' => 'Flights, Hotels & Holidays', 'offer' => 'Up to ₹5,000 Off on Domestic & Int. Flights', 'url' => 'https://www.makemytrip.com/', 'domain' => 'makemytrip.com', 'btn' => 'Book on MakeMyTrip'],
    ['name' => 'EaseMyTrip', 'tag' => 'Zero Convenience Fee Flights', 'offer' => 'Save up to ₹3,000 on Flight & Bus Tickets', 'url' => 'https://www.easemytrip.com/', 'domain' => 'easemytrip.com', 'btn' => 'Book on EaseMyTrip'],
    ['name' => 'RedBus', 'tag' => 'Online Bus Ticket Booking', 'offer' => 'Up to ₹250 Off on AC Sleeper & Volvo Buses', 'url' => 'https://www.redbus.in/', 'domain' => 'redbus.in', 'btn' => 'Book Bus Ticket'],
    ['name' => 'Agoda', 'tag' => 'India & Global Hotels', 'offer' => 'Up to 40% Off on Verified Hotel Stays', 'url' => 'https://www.agoda.com/', 'domain' => 'agoda.com', 'btn' => 'Book Hotel on Agoda'],
    ['name' => 'Booking.com', 'tag' => 'Hotels, Resorts & Stays Worldwide', 'offer' => 'Get 15% Off on Early Getaway Deals', 'url' => 'https://www.booking.com/', 'domain' => 'booking.com', 'btn' => 'Book on Booking.com'],
    ['name' => 'BookMyShow', 'tag' => 'Movies, Events & Live Shows', 'offer' => 'Buy 1 Get 1 & Bank Offers on Movie Tickets', 'url' => 'https://in.bookmyshow.com/', 'domain' => 'bookmyshow.com', 'btn' => 'Book Movie Tickets'],
    ['name' => 'IRCTC Tourism', 'tag' => 'Train & Tour Packages', 'offer' => 'Official Indian Railways Ticket & Holiday Portal', 'url' => 'https://www.irctc.co.in/', 'domain' => 'irctc.co.in', 'btn' => 'Book Train Ticket'],
	['name' => 'Qatar Airways', 'tag' => 'International Luxury Flights', 'offer' => 'Special Global Flight Fares & World-Class Comfort', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.qatarairways.com', 'domain' => 'qatarairways.com', 'btn' => 'Book Qatar Airways'],
    ['name' => 'RailYatri', 'tag' => 'Train Tickets, PNR & Bus Booking', 'offer' => 'Instant IRCTC Train Ticket & Outstation Bus Deals', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.railyatri.in%2F', 'domain' => 'railyatri.in', 'btn' => 'Book on RailYatri'],
    ['name' => 'Trivago', 'tag' => 'Compare Lowest Hotel Prices', 'offer' => 'Compare 100+ Booking Sites for Best Hotel Rates', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.trivago.sg%2F', 'domain' => 'trivago.in', 'btn' => 'Compare Hotels'],
    ['name' => 'MoreTickets', 'tag' => 'Concerts, Live Events & Shows', 'offer' => 'Book Live Event, Concert & Entertainment Passes', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.moretickets.com%2F', 'domain' => 'moretickets.com', 'btn' => 'Book Event Tickets'],
];

// Direct Partner Portals for Health, Medicine & Ayurveda
// Direct Partner Portals for Health, Medicine & Ayurveda
// Direct Partner Portals for Health, Medicine & Ayurveda
$healthPartners = [
    ['name' => 'Netmeds', 'tag' => 'Online Pharmacy & Medicines', 'offer' => 'Up to 25% Off on Medicines + Express Delivery', 'url' => 'https://bitli.in/ugliGZx', 'domain' => 'netmeds.com', 'btn' => 'Order on Netmeds'],
    ['name' => 'PharmEasy Lab Tests', 'tag' => 'Diagnostic & Full Body Checkups', 'offer' => 'Up to 30% Off on Home Sample Collection & Lab Tests', 'url' => 'https://bitli.in/j7hmZDj', 'domain' => 'pharmeasy.in', 'btn' => 'Book Lab Test'],
    ['name' => 'HealthKart', 'tag' => 'Whey Protein, Vitamins & Fitness', 'offer' => 'Up to 40% Off on Nutrition & Multivitamins', 'url' => 'https://bitli.in/w5x4lr2', 'domain' => 'healthkart.com', 'btn' => 'Shop HealthKart'],
    ['name' => 'Zandu Care', 'tag' => 'Authentic Ayurvedic Medicines', 'offer' => 'Up to 30% Off on Ayurvedic Wellness & Supplements', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fzanducare.com%2F', 'domain' => 'zanducare.com', 'btn' => 'Shop Zandu Care'],
    ['name' => 'Kapiva Ayurveda', 'tag' => 'Modern Ayurvedic Nutrition', 'offer' => 'Up to 30% Off on Shilajit, Juices & Skin Care', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fkapiva.in%2F', 'domain' => 'kapiva.in', 'btn' => 'Shop Kapiva'],
    ['name' => 'Jeena Sikho (Shuddhi)', 'tag' => 'Ayurvedic Care & Herbal Kits', 'offer' => 'Special Savings on Shuddhi Ayurveda Packages', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fstore.jeenasikho.com%2F', 'domain' => 'jeenasikho.com', 'btn' => 'Shop Jeena Sikho'],
    ['name' => 'Krishna Ayurved', 'tag' => 'Herbal Juices & Ayurveda', 'offer' => 'Direct Factory Savings on Ayurvedic Products', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fkrishnaayurved.com%2F', 'domain' => 'krishnaayurved.com', 'btn' => 'Shop Krishna Ayurved'],
];

// Direct Partner Portals for Credit Cards & Bank Accounts
$financePartners = [
    ['name' => 'AU Bank Credit Card', 'tag' => 'Lifetime Free & Rewards Cards', 'offer' => 'Instant Online Approval + Exclusive Welcome Benefits', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fcconboarding.au.bank.in%2Fauccself%2F', 'domain' => 'aubank.in', 'btn' => 'Apply AU Card'],
    ['name' => 'HDFC Bank Credit Card', 'tag' => 'India\'s #1 Credit Cards', 'offer' => 'Instant Digital Application + Cashback & Lounge Access', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fapplyonline.hdfc.bank.in%2Fcards%2Fcredit-cards.html', 'domain' => 'hdfcbank.com', 'btn' => 'Apply HDFC Card'],
    ['name' => 'Axis Bank Credit Card', 'tag' => 'Shopping, Travel & Fuel Cards', 'offer' => 'Fast Online Approval + Partner Merchant Discounts', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fweb.axis.bank.in%2FDigitalChannel%2FWebForm%2F', 'domain' => 'axisbank.com', 'btn' => 'Apply Axis Card'],
    ['name' => 'IDFC FIRST Credit Card', 'tag' => 'Lifetime Free Credit Cards', 'offer' => 'Zero Joining Fee + Low Interest & Reward Points', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.idfcfirst.bank.in%2Fcredit-card%2Fntb-diy%2Fapply', 'domain' => 'idfcfirstbank.com', 'btn' => 'Apply IDFC Card'],
    ['name' => 'IndusInd Credit Card', 'tag' => 'Instant Digital Credit Card', 'offer' => '100% Paperless Process + Instant Approval', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Finduseasycredit.indusind.bank.in%2Fcustomer%2Fcredit-card%2Flead', 'domain' => 'indusind.com', 'btn' => 'Apply IndusInd Card'],
    ['name' => 'Kiwi UPI Credit Card', 'tag' => 'RuPay Credit Card on UPI', 'offer' => 'Scan & Pay via UPI with Instant Cashback', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fapply.gokiwi.in%2F', 'domain' => 'gokiwi.in', 'btn' => 'Apply Kiwi Card'],
    ['name' => 'Kotak 811 Savings Account', 'tag' => 'Zero-Balance Digital Account', 'offer' => 'Open Online Bank Account in 5 Mins with Video KYC', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.kotak811.com%2Fopen-zero-balance-savings-account', 'domain' => 'kotak811.com', 'btn' => 'Open Kotak 811'],
	['name' => 'SBI Credit Card', 'tag' => 'SimplySAVE, Cashback & Prime Cards', 'offer' => 'Instant Online Application + Reward Points & Fuel Waiver', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.sbicard.com%2Fcorecards%2F', 'domain' => 'sbicard.com', 'btn' => 'Apply SBI Card'],
    ['name' => 'Tata Neu HDFC Card', 'tag' => 'Up to 10% Back as NeuCoins', 'offer' => 'Earn NeuCoins on UPI, Grocery, Flights & Tata Brands', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.tataneu.com%2Fcreditcard%2F', 'domain' => 'tataneu.com', 'btn' => 'Apply Tata Neu Card'],
    ['name' => 'LoanHub India', 'tag' => 'Instant Personal & Business Loans', 'offer' => 'Quick Digital Loan Approval with Minimal Documentation', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Floanhubindia.com%2Fapply-now%2F', 'domain' => 'loanhubindia.com', 'btn' => 'Apply for Loan'],
    ['name' => 'Star Health Insurance', 'tag' => 'Family & Individual Health Plans', 'offer' => 'Cashless Treatment at 14,000+ Network Hospitals', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.starhealth.in%2Flp%2Fhealth-insurance%2Faffiliate%2F', 'domain' => 'starhealth.in', 'btn' => 'Get Health Quote'],
    ['name' => 'Zurich Kotak Car Insurance', 'tag' => 'Comprehensive & Third-Party Car Cover', 'offer' => 'Instant Policy Issuance + Cashless Garage Network', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.zurichkotak.com%2Fmotor-insurance%2Fcar-insurance', 'domain' => 'zurichkotak.com', 'btn' => 'Insure Your Car'],
];

// Direct Partner Portals for Online Shopping & Services
$shoppingPartners = [
    ['name' => 'Amazon.in', 'tag' => 'Mobiles, Electronics & Home', 'offer' => 'Up to 60% Off + Instant Bank Cashback', 'url' => 'https://www.amazon.in/?tag=payprome-21', 'domain' => 'amazon.in', 'btn' => 'Shop on Amazon'],
    ['name' => 'Flipkart', 'tag' => 'Fashion, Mobiles & Appliances', 'offer' => 'Super Value Days + Extra Exchange Bonus', 'url' => 'https://fktr.in/ExLdiXu', 'domain' => 'flipkart.com', 'btn' => 'Shop on Flipkart'],
    ['name' => 'JioMart', 'tag' => 'Groceries, Fashion & Electronics', 'offer' => 'Lowest Daily Grocery Prices + Extra Savings', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fplay.google.com%2Fstore%2Fapps%2Fdetails%3Fid%3Dcom.jpl.jiomart', 'domain' => 'jiomart.com', 'btn' => 'Shop on JioMart'],
    ['name' => 'Myntra', 'tag' => 'Branded Fashion & Footwear', 'offer' => '40%–70% Off on Top Apparel & Lifestyle Brands', 'url' => 'https://myntr.it/J0aX5Mi', 'domain' => 'myntra.com', 'btn' => 'Shop on Myntra'],
    ['name' => 'AJIO', 'tag' => 'Trendy Styles & Sneakers', 'offer' => 'Flat ₹500 Off on Orders Above ₹2,499', 'url' => 'https://ajiio.in/aKWxj0y', 'domain' => 'ajio.com', 'btn' => 'Shop on AJIO'],
    ['name' => 'Tata CLiQ', 'tag' => 'Authentic Luxury & Gadgets', 'offer' => 'Extra 10% Instant Discount on Top Brands', 'url' => 'https://bitli.in/Ux6aV5r', 'domain' => 'tatacliq.com', 'btn' => 'Shop on Tata CLiQ'],
    ['name' => 'Croma', 'tag' => 'Laptops, TVs & Home Appliances', 'offer' => 'Up to ₹5,000 Bank Cashback + No-Cost EMI', 'url' => 'https://bitli.in/MLuz3f3', 'domain' => 'croma.com', 'btn' => 'Shop on Croma'],
    ['name' => 'Lenovo India', 'tag' => 'Laptops, Tablets & Accessories', 'offer' => 'Student & Corporate Discounts + Bank Offers', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.lenovo.com%2Fin%2Fen%2F', 'domain' => 'lenovo.com', 'btn' => 'Shop Lenovo'],
    ['name' => 'Acer Store', 'tag' => 'Gaming & Office Laptops', 'offer' => 'Direct Store Discounts + Extended Warranty', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fstore.acer.com%2Fen-in%2F', 'domain' => 'acer.com', 'btn' => 'Shop Acer'],
    ['name' => 'Cashify', 'tag' => 'Refurbished Smartphones & Laptops', 'offer' => 'Up to 50% Off on Certified Refurbished Phones', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.cashify.in%2Fbuy-refurbished-gadgets', 'domain' => 'cashify.in', 'btn' => 'Shop Cashify'],
    ['name' => 'boAt Lifestyle', 'tag' => 'Earbuds, Smartwatches & Audio', 'offer' => 'Up to 65% Off on Wireless Audio & Wearables', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.boat-lifestyle.com%2F', 'domain' => 'boat-lifestyle.com', 'btn' => 'Shop on boAt'],
    ['name' => 'Havells India', 'tag' => 'Home Appliances, Fans & Lighting', 'offer' => 'Official Store Deals on Kitchen & Home Appliances', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fhavells.com%2F', 'domain' => 'havells.com', 'btn' => 'Shop Havells'],
    ['name' => 'Interio (Godrej)', 'tag' => 'Home & Office Furniture', 'offer' => 'Up to 35% Off on Modern Home & Office Furniture', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Finterio.com%2F', 'domain' => 'interio.com', 'btn' => 'Shop Interio'],
    ['name' => 'FirstCry', 'tag' => 'Baby, Kids & Maternity Store', 'offer' => 'Up to 50% Off on Kids Fashion & Baby Care', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.firstcry.com%2F', 'domain' => 'firstcry.com', 'btn' => 'Shop on FirstCry'],
    ['name' => 'Campus Shoes', 'tag' => 'Sports & Casual Footwear', 'offer' => 'Flat 30%–50% Off on Trending Sneakers & Shoes', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.campusshoes.com%2F', 'domain' => 'campusshoes.com', 'btn' => 'Shop Campus'],
    ['name' => 'Lotto Sport', 'tag' => 'Sports Shoes & Activewear', 'offer' => 'Up to 55% Off on Sports Footwear & Apparel', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Flottosport.in%2F', 'domain' => 'lottosport.in', 'btn' => 'Shop Lotto Sport'],
    ['name' => 'Levi\'s India', 'tag' => 'Original Denim & Casual Wear', 'offer' => 'Up to 40% Off on Jeans, Shirts & Jackets', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Flevi.in%2F', 'domain' => 'levi.in', 'btn' => 'Shop Levi\'s'],
    ['name' => 'Jockey India', 'tag' => 'Innerwear, Athleisure & Comfort', 'offer' => 'Official Store Collection + Combo Savings', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.jockey.in%2F', 'domain' => 'jockey.in', 'btn' => 'Shop Jockey'],
    ['name' => 'Jaypore', 'tag' => 'Handcrafted Ethnic & Artisanal Wear', 'offer' => 'Exclusive Discounts on Handloom & Jewelry', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.jaypore.com%2F', 'domain' => 'jaypore.com', 'btn' => 'Shop Jaypore'],
    ['name' => 'Ghar Soaps', 'tag' => 'Natural Skincare & Bath Essentials', 'offer' => 'Buy 2 Get 1 Free + Extra Combo Discounts', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.gharsoaps.shop%2F', 'domain' => 'gharsoaps.shop', 'btn' => 'Shop Ghar Soaps'],
    ['name' => 'Nykaa', 'tag' => 'Beauty, Skincare & Wellness', 'offer' => 'Up to 40% Off + Free Gifts on Top Combos', 'url' => 'https://bitli.in/y6eScUr', 'domain' => 'nykaa.com', 'btn' => 'Shop on Nykaa'],
    ['name' => 'Alibaba.com', 'tag' => 'Global Wholesale & B2B Sourcing', 'offer' => 'Direct Factory Wholesale Prices for Businesses', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Foffer.alibaba.com%2F', 'domain' => 'alibaba.com', 'btn' => 'Explore Alibaba'],
    ['name' => 'BigRock', 'tag' => 'Domains, Hosting & Business Email', 'offer' => 'Up to 60% Off on .IN/.COM Domains & Web Hosting', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.bigrock.in', 'domain' => 'bigrock.in', 'btn' => 'Buy on BigRock'],
    ['name' => 'Domain.com', 'tag' => 'Domain Names & SSL Certificates', 'offer' => 'Instant Domain Registration + Website Builder', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.domain.com%2F', 'domain' => 'domain.com', 'btn' => 'Visit Domain.com'],
    ['name' => '360 Total Security', 'tag' => 'PC Antivirus & Cyber Protection', 'offer' => 'Up to 35% Off on Premium Antivirus License', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.360totalsecurity.com', 'domain' => '360totalsecurity.com', 'btn' => 'Get Antivirus'],
	
    
    ['name' => 'Realme India', 'tag' => '5G Smartphones, Narzo & Audio', 'offer' => 'Official Store Flash Deals + Instant Bank Off', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.realme.com%2Fin%2F', 'domain' => 'realme.com', 'btn' => 'Shop Realme'],
    ['name' => 'ShopClues', 'tag' => 'Budget Fashion, Gadgets & Home', 'offer' => 'Wholesale Deals & Daily Flash Discounts', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.shopclues.com%2F', 'domain' => 'shopclues.com', 'btn' => 'Shop on ShopClues'],
    ['name' => 'Libas', 'tag' => 'Women\'s Ethnic & Fusion Wear', 'offer' => 'Up to 60% Off on Kurtas, Suits & Festive Wear', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.libas.in%2F', 'domain' => 'libas.in', 'btn' => 'Shop on Libas'],
    ['name' => 'Pantaloons', 'tag' => 'Family Fashion & Trendy Apparel', 'offer' => 'Flat 40%–60% Off on Men, Women & Kids Fashion', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.pantaloons.com%2F', 'domain' => 'pantaloons.com', 'btn' => 'Shop Pantaloons'],
    ['name' => 'Pepe Jeans', 'tag' => 'Denim, Casual Shirts & T-Shirts', 'offer' => 'Up to 50% Off on Original Denim & Casuals', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.pepejeans.in%2F', 'domain' => 'pepejeans.in', 'btn' => 'Shop Pepe Jeans'],
    ['name' => 'Tanishq (Tata)', 'tag' => 'Gold, Diamond & Solitaire Jewelry', 'offer' => '100% Certified Gold & Diamond Jewelry Collection', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.tanishq.co.in%2F', 'domain' => 'tanishq.co.in', 'btn' => 'Explore Tanishq'],
    ['name' => 'Timex India', 'tag' => 'Analog, Digital & Smart Watches', 'offer' => 'Up to 45% Off on Original Timex Watches', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fshop.timexindia.com%2F', 'domain' => 'timexindia.com', 'btn' => 'Shop Timex'],
    ['name' => 'Whirlpool India', 'tag' => 'Refrigerators, Washing Machines & ACs', 'offer' => 'Direct Brand Discounts + No-Cost EMI & Warranty', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Findia.whirlpool.in%2F', 'domain' => 'whirlpoolindia.com', 'btn' => 'Shop Whirlpool'],
    ['name' => 'Livpure Smart', 'tag' => 'RO Water Purifiers & Subscriptions', 'offer' => 'Zero Maintenance RO Plans & Purifier Deals', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.livpuresmart.com%2Fro-subscription%2Fnlp', 'domain' => 'livpuresmart.com', 'btn' => 'Get Livpure RO'],
    ['name' => 'Milton', 'tag' => 'Thermosteel Bottles, Lunch Boxes & Kitchen', 'offer' => 'Up to 40% Off on Insulated Flasks & Kitchenware', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.milton.in%2F', 'domain' => 'milton.in', 'btn' => 'Shop Milton'],
    ['name' => 'MyTrident', 'tag' => 'Luxury Bedsheets, Towels & Home Linen', 'offer' => 'Flat 35%–50% Off on Premium Cotton Bedsheets', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fmytrident.com%2F', 'domain' => 'mytrident.com', 'btn' => 'Shop MyTrident'],
    ['name' => 'Sleepwell', 'tag' => 'Orthopedic Mattresses & Pillows', 'offer' => 'Up to 25% Off + Free Pillows on Mattresses', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.mysleepwell.com', 'domain' => 'mysleepwell.com', 'btn' => 'Shop Sleepwell'],
    ['name' => 'Corel Software', 'tag' => 'CorelDRAW Graphics & Design Suite', 'offer' => 'Official License Deals for Graphic Designers', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.corel.com', 'domain' => 'corel.com', 'btn' => 'Explore Corel'],
];

// Automatically append ALL other shopping brands connected via Cuelinks API
$seenShoppingBrands = [];
foreach (array_merge($shoppingPartners, $healthPartners, $financePartners) as $spItem) {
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
    $isTravelOffer  = (bool) preg_match('/flight|hotel|bus|train|makemytrip|goibibo|easemytrip|cleartrip|redbus|agoda|booking|travel|holiday|ticket|movie|bookmyshow|airindia|akasa|indigo/i', $textBlob);
    $isHealthOffer  = (bool) preg_match('/medicine|ayurved|netmeds|zandu|jeena|krishna|kapiva|pharma|1mg|pharmeasy|himalaya|healthkart|diagnostic|lab test|supplement/i', $textBlob);
    $isFinanceOffer = (bool) preg_match('/credit card|bank|loan|savings account|insurance|star health|zurich|kotak|sbi card|tata neu|hdfc|axis|idfc|indusind|kiwi|au bank/i', $textBlob);

    if ($activeTab === 'coupons' && !$hasValidCode) {
        continue;
    }
    if ($activeTab === 'travel' && !$isTravelOffer) {
        continue;
    }
    if ($activeTab === 'health' && !$isHealthOffer) {
        continue;
    }
    if ($activeTab === 'finance' && !$isFinanceOffer) {
        continue;
    }
    if ($activeTab === 'shopping' && ($isTravelOffer || $isHealthOffer || $isFinanceOffer)) {
        continue;
    }

    $filteredOffers[] = $offer;
}

$heroConfig = [
    'all'      => ['badge' => 'Live Verified Deals & Promo Codes', 'title' => 'Top Shopping Deals, Travel, Health & Credit Cards', 'sub' => 'Save extra on Shopping, Flights, Hotels, Ayurveda & Credit Cards with verified partner links updated automatically.'],
    'coupons'  => ['badge' => '100% Verified Promo Codes', 'title' => 'Exclusive Discount Coupon Codes', 'sub' => 'Copy single-click promo codes and apply at checkout for instant savings on top partner websites.'],
    'shopping' => ['badge' => 'Top Indian E-Commerce Stores', 'title' => 'Online Shopping Deals & Partner Stores', 'sub' => 'Shop directly from Amazon, Flipkart, JioMart, Myntra, AJIO, Lenovo, boAt & more with extra partner savings.'],
    'travel'   => ['badge' => 'Flights • Trains • Buses • Hotels • Movies', 'title' => 'Ticket & Travel Booking Partners', 'sub' => 'Book flight tickets, train/bus seats, luxury hotels & movie tickets directly on India’s top travel platforms.'],
    'health'   => ['badge' => 'Ayurveda • Wellness • Healthcare', 'title' => 'Ayurvedic Medicines & Healthcare Partners', 'sub' => 'Order authentic Ayurvedic medicines, herbal juices & wellness kits directly from trusted brands.'],
    'finance'  => ['badge' => 'Credit Cards • Zero-Balance Accounts', 'title' => 'Instant Credit Cards & Digital Bank Accounts', 'sub' => 'Apply online for top lifetime-free credit cards and zero-balance savings accounts with instant digital approval.'],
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
            <a href="/offers?tab=health"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'health' ? 'bg-lime-400 text-slate-950 shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-heart-pulse mr-1.5"></i> Health &amp; Ayurveda
            </a>
            <a href="/offers?tab=finance"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition <?= $activeTab === 'finance' ? 'bg-yellow-300 text-slate-950 shadow-sm' : 'text-white hover:bg-white/10' ?>">
                <i class="fa-solid fa-credit-card mr-1.5"></i> Cards &amp; Banking
            </a>
        </div>
    </div>
</section>

<!-- Universal Brand / Company Search Bar -->
<div class="max-w-2xl mx-auto mt-6 px-4">
    <div class="relative flex items-center bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <span class="pl-4 text-slate-400">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>
        <input 
            type="text" 
            id="brandSearchInput" 
            oninput="filterOffersByCompany()" 
            placeholder="Search company or brand (e.g. Amazon, JioMart, HDFC, Zandu, Air India, Lenovo)..." 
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

    const cards = document.querySelectorAll('main .grid > div, main .grid > a');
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
            <i class="fa-solid fa-fire text-rose-600 mr-2"></i> Today's Top Mega Deals &amp; Partner Highlights
        </h2>
        <span class="text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg">Instant Partner Savings</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php
        $bannerDeals = [
            ['brand' => 'HDFC Bank', 'badge' => 'CREDIT CARDS', 'headline' => 'Instant Approval', 'sub' => 'Cashback, Fuel & Airport Lounge Credit Cards', 'price' => 'Apply Online', 'btn' => 'Apply HDFC Card', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fapplyonline.hdfc.bank.in%2Fcards%2Fcredit-cards.html', 'gradient' => 'from-blue-900 via-indigo-900 to-slate-950'],
            ['brand' => 'Zandu Care', 'badge' => 'AYURVEDA & HEALTH', 'headline' => 'Up to 30% Off', 'sub' => '100% Authentic Ayurvedic Medicines & Wellness', 'price' => 'Direct Store', 'btn' => 'Shop Zandu Care', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fzanducare.com%2F', 'gradient' => 'from-emerald-700 via-green-800 to-slate-900'],
            ['brand' => 'AJIO', 'badge' => 'MEGA FASHION', 'headline' => 'Flat 80% Off', 'sub' => 'Indian Garage Clothing, T-Shirts & Sneakers', 'price' => 'Starting ₹147', 'btn' => 'Grab 80% Deal', 'url' => 'https://ajiio.in/aKWxj0y', 'gradient' => 'from-slate-900 via-slate-800 to-blue-950'],
            ['brand' => 'Amazon.in', 'badge' => 'BLOCKBUSTER SALE', 'headline' => 'Upto 60% Off', 'sub' => 'Mobiles, Electronics & Home Essentials', 'price' => '+ Bank Cashback', 'btn' => 'Shop on Amazon', 'url' => 'https://www.amazon.in/?tag=payprome-21', 'gradient' => 'from-amber-500 via-orange-600 to-slate-900'],
            ['brand' => 'Flipkart', 'badge' => 'SUPER VALUE', 'headline' => '50%–75% Off', 'sub' => 'Smartphones, Fashion & Appliances', 'price' => 'Exchange Bonus', 'btn' => 'Shop on Flipkart', 'url' => 'https://fktr.in/ExLdiXu', 'gradient' => 'from-blue-600 via-indigo-700 to-slate-900'],
            ['brand' => 'Air India', 'badge' => 'FLIGHT DEALS', 'headline' => 'Special Airfares', 'sub' => 'Domestic & International Flight Bookings', 'price' => 'Direct Airline', 'btn' => 'Book Flights', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.airindia.com', 'gradient' => 'from-red-600 via-rose-700 to-slate-900'],
            ['brand' => 'Kotak 811', 'badge' => 'ZERO BALANCE A/C', 'headline' => 'Open in 5 Mins', 'sub' => 'Digital Savings Account with Video KYC', 'price' => 'Zero Fee A/C', 'btn' => 'Open Account', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.kotak811.com%2Fopen-zero-balance-savings-account', 'gradient' => 'from-rose-600 via-red-800 to-slate-950'],
            ['brand' => 'Lenovo India', 'badge' => 'LAPTOP FEST', 'headline' => 'Extra Savings', 'sub' => 'ThinkPad, IdeaPad & Gaming Laptops', 'price' => '+ Bank Offers', 'btn' => 'Shop Lenovo', 'url' => 'https://linksredirect.com/?cid=341585&source=linkkit&url=https%3A%2F%2Fwww.lenovo.com%2Fin%2Fen%2F', 'gradient' => 'from-teal-600 via-emerald-700 to-slate-900'],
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

<!-- Health & Ayurveda Partners (Shown on Health Tab) -->
<?php if ($activeTab === 'health'): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-heart-pulse text-emerald-600 mr-2"></i> Official Ayurvedic &amp; Healthcare Stores
        </h2>
        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">100% Authentic Brands</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($healthPartners as $hp): ?>
            <div class="bg-white rounded-2xl border border-slate-300 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <img src="https://www.google.com/s2/favicons?domain=<?= urlencode($hp['domain']) ?>&sz=64"
                             alt="<?= $e($hp['name']) ?>" class="w-8 h-8 rounded-lg border border-slate-200 p-1 bg-white">
                        <div>
                            <h3 class="font-extrabold text-slate-950 text-base leading-tight"><?= $e($hp['name']) ?></h3>
                            <span class="text-[11px] font-semibold text-slate-500"><?= $e($hp['tag']) ?></span>
                        </div>
                    </div>
                    <div class="bg-amber-400 text-slate-950 text-xs font-black px-3 py-1.5 rounded-lg mb-4">
                        <i class="fa-solid fa-bolt mr-1"></i> <?= $e($hp['offer']) ?>
                    </div>
                </div>
                <a href="<?= $e($hp['url']) ?>" target="_blank" rel="nofollow sponsored noopener"
                   class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold py-2.5 px-4 rounded-xl transition">
                    <span><?= $e($hp['btn']) ?></span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Finance, Credit Cards & Bank Accounts (Shown on Finance Tab) -->
<?php if ($activeTab === 'finance'): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-credit-card text-promeBlue mr-2"></i> Official Bank Credit Cards &amp; Digital Accounts
        </h2>
        <span class="text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-lg">Direct Bank Application</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($financePartners as $fp): ?>
            <div class="bg-white rounded-2xl border border-slate-300 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <img src="https://www.google.com/s2/favicons?domain=<?= urlencode($fp['domain']) ?>&sz=64"
                             alt="<?= $e($fp['name']) ?>" class="w-8 h-8 rounded-lg border border-slate-200 p-1 bg-white">
                        <div>
                            <h3 class="font-extrabold text-slate-950 text-base leading-tight"><?= $e($fp['name']) ?></h3>
                            <span class="text-[11px] font-semibold text-slate-500"><?= $e($fp['tag']) ?></span>
                        </div>
                    </div>
                    <div class="bg-amber-400 text-slate-950 text-xs font-black px-3 py-1.5 rounded-lg mb-4">
                        <i class="fa-solid fa-bolt mr-1"></i> <?= $e($fp['offer']) ?>
                    </div>
                </div>
                <a href="<?= $e($fp['url']) ?>" target="_blank" rel="nofollow sponsored noopener"
                   class="w-full inline-flex items-center justify-center gap-2 bg-promeBlue hover:bg-promeDark text-white text-xs font-extrabold py-2.5 px-4 rounded-xl transition">
                    <span><?= $e($fp['btn']) ?></span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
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
                Use Any Official Partner Card Above for Instant Deals &amp; Applications!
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
        <strong>Affiliate Disclosure:</strong> PayProme partners with leading brands via affiliate networks and may earn a small commission when you shop, apply for cards, or book tickets through our links at no extra cost to you.
    </div>
</section>