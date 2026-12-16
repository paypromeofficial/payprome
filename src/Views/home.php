<?php
$e = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<!-- Hero Section & Interactive BBPS Desk -->
<section id="bill-desk" class="bg-gradient-to-br from-promeBlue via-promeDark to-slate-900 text-white py-12 lg:py-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <!-- Left Pitch -->
            <div class="lg:col-span-5 space-y-5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-promeCyan text-xs font-bold">
                    <i class="fa-solid fa-sparkles"></i> Bills &amp; Recharge • Shopping • Travel • Coupons
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Bills, Recharge, Shopping &amp; Travel — <span class="text-promeCyan">All in One Place.</span>
                </h1>
                <p class="text-blue-100 text-sm sm:text-base leading-relaxed">
                    Pay Electricity, Mobile, FASTag &amp; Loan EMI via Bharat Connect (BBPS), grab verified shopping coupons, and book flights, buses, hotels &amp; movies with extra savings.
                </p>

                <!-- 4 Core Services Quick Pills (Direct Category Links) -->
                <div class="grid grid-cols-2 gap-2.5 pt-1">
                    <a href="#bbps-services" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-bolt text-promeCyan text-sm"></i>
                        <span class="text-xs font-bold text-white">Recharge &amp; Bills</span>
                    </a>
                    <a href="/offers?tab=coupons" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-tags text-amber-300 text-sm"></i>
                        <span class="text-xs font-bold text-white">Coupons &amp; Deals</span>
                    </a>
                    <a href="/offers?tab=shopping" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-bag-shopping text-emerald-300 text-sm"></i>
                        <span class="text-xs font-bold text-white">Online Shopping</span>
                    </a>
                    <a href="/offers?tab=travel" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-plane-departure text-sky-300 text-sm"></i>
                        <span class="text-xs font-bold text-white">Ticket &amp; Travel</span>
                    </a>
					<a href="/offers?tab=health" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-heart-pulse text-lime-400 text-sm"></i>
                        <span class="text-xs font-bold text-white">Health &amp; Ayurveda</span>
                    </a>
                    <a href="/offers?tab=finance" class="flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl px-3.5 py-2.5 transition">
                        <i class="fa-solid fa-credit-card text-yellow-300 text-sm"></i>
                        <span class="text-xs font-bold text-white">Cards &amp; Banking</span>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-3 border-t border-white/15 text-center sm:text-left">
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">22,000+</div>
                        <div class="text-xs text-blue-200">BBPS Billers</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">500+</div>
                        <div class="text-xs text-blue-200">Shopping &amp; Travel Brands</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">100%</div>
                        <div class="text-xs text-blue-200">Verified Deals &amp; UPI</div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive BBPS Widget -->
            <div class="lg:col-span-7 bg-white text-slate-800 rounded-2xl shadow-2xl p-6 sm:p-8 border border-slate-100">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                    <div>
                        <h2 id="widget-title" class="text-xl font-extrabold text-promeBlue">Mobile Prepaid Recharge</h2>
                        <p class="text-xs text-slate-500">Select operator & enter details to fetch bill / plans</p>
                    </div>
                    <span class="px-3 py-1 bg-promeLight text-promeBlue font-extrabold text-xs rounded-lg border border-blue-200">
                        BBPS Assured
                    </span>
                </div>

                <form id="bbps-fetch-form" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
					<!-- Quick Biller / Company Search (Recharge & Bills) -->
<div class="mb-4 relative">
    <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">
        Search Operator / Biller Company
    </label>
    <div class="relative flex items-center">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-slate-400 text-sm"></i>
        <input 
            type="text" 
            id="billerQuickSearch" 
            oninput="searchBillerCompany(this.value)" 
            placeholder="Type Jio, Airtel, JVVNL, Tata Power, SBI, FASTag, LIC..." 
            class="w-full pl-9 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 font-medium focus:bg-white focus:border-promeBlue outline-none transition"
        >
        <button type="button" id="clearBillerSearchBtn" onclick="clearBillerSearch()" style="display:none;" class="absolute right-3 text-slate-400 hover:text-red-500 text-sm font-bold cursor-pointer">&times;</button>
    </div>
    <div id="billerSearchSuggestions" style="display:none;" class="absolute left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-xl z-30 max-h-56 overflow-y-auto divide-y divide-slate-100"></div>
</div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Select Service Category</label>
                            <select id="category-select" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-promeBlue focus:border-promeBlue outline-none">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $e($cat['id']) ?>"><?= $e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Select Operator / Biller</label>
                            <select id="biller-select" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-promeBlue focus:border-promeBlue outline-none">
                                <?php foreach ($categories[0]['billers'] as $biller): ?>
                                    <option value="<?= $e($biller) ?>"><?= $e($biller) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label id="consumer-label" class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Mobile Number</label>
                            <input type="text" id="consumer-input" required placeholder="Enter 10-digit Mobile Number"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-promeBlue focus:border-promeBlue outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Amount (₹) <span class="text-slate-400 font-normal">(Auto-filled on Fetch)</span></label>
                            <input type="number" id="amount-input" min="10" max="500000" placeholder="₹ 299"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-promeBlue focus:border-promeBlue outline-none">
                        </div>
                    </div>

                    <!-- Simulated BBPS Bill Fetch Box -->
                    <div id="fetched-bill-box" class="hidden bg-promeLight border border-blue-200 rounded-xl p-4 text-sm">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-promeBlue"><i class="fa-solid fa-file-invoice mr-1"></i> Consumer Name: <span id="bill-cust-name">Verified BBPS User</span></span>
                            <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded">Bill Fetched</span>
                        </div>
                        <p class="text-xs text-slate-600">Due Date: <strong><?= date('d M Y', strtotime('+7 days')) ?></strong> &bull; B-Connect Ref: <strong>PP<?= random_int(10000000, 99999999) ?></strong></p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="button" id="fetch-btn" class="flex-1 bg-promeCyan hover:bg-cyan-500 text-promeDark font-extrabold py-3.5 px-6 rounded-xl transition shadow-md">
                            <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Fetch Bill / Browse Plans
                        </button>
                        <button type="submit" class="flex-1 bg-promeBlue hover:bg-promeDark text-white font-extrabold py-3.5 px-6 rounded-xl transition shadow-lg">
                            <i class="fa-solid fa-lock mr-1.5"></i> Proceed to Secure Pay
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes scrollLeftToRight {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0%); }
}
.brand-marquee-track {
    display: flex;
    width: max-content;
    animation: scrollLeftToRight 32s linear infinite;
}
.brand-marquee-wrapper:hover .brand-marquee-track {
    animation-play-state: paused;
}
</style>

<!-- Partner Brand Marquee -->
<section class="bg-white border-y border-slate-200/80 py-5 overflow-hidden brand-marquee-wrapper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-3 flex items-center justify-between">
        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-promeCyan animate-pulse"></span>
            Shop, Book Tickets &amp; Save on Top Partner Brands
        </span>
        <a href="/offers" class="text-xs font-bold text-promeBlue hover:text-promeDark transition">
            View All Coupons &amp; Deals <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="relative w-full overflow-hidden">
        <div class="brand-marquee-track gap-4 px-2">
            <?php
            $partnerBrands = [
                ['name' => 'Amazon.in', 'url' => 'https://www.amazon.in/?tag=payprome-21', 'icon' => 'fa-brands fa-amazon', 'color' => 'text-amber-600 bg-amber-50 border-amber-200'],
                ['name' => 'Flipkart', 'url' => 'https://fktr.in/ExLdiXu', 'icon' => 'fa-solid fa-bag-shopping', 'color' => 'text-blue-600 bg-blue-50 border-blue-200'],
                ['name' => 'Myntra', 'url' => 'https://myntr.it/J0aX5Mi', 'icon' => 'fa-solid fa-shirt', 'color' => 'text-pink-600 bg-pink-50 border-pink-200'],
                ['name' => 'Ajio', 'url' => 'https://ajiio.in/aKWxj0y', 'icon' => 'fa-solid fa-tags', 'color' => 'text-slate-800 bg-slate-100 border-slate-300'],
                ['name' => 'Nykaa', 'url' => 'https://bitli.in/y6eScUr', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'color' => 'text-rose-600 bg-rose-50 border-rose-200'],
                ['name' => 'Meesho', 'url' => 'https://www.meesho.com/', 'icon' => 'fa-solid fa-store', 'color' => 'text-purple-600 bg-purple-50 border-purple-200'],
                ['name' => 'Tata CLiQ', 'url' => 'https://bitli.in/Ux6aV5r', 'icon' => 'fa-solid fa-gem', 'color' => 'text-indigo-600 bg-indigo-50 border-indigo-200'],
                ['name' => 'Croma', 'url' => 'https://bitli.in/MLuz3f3', 'icon' => 'fa-solid fa-laptop', 'color' => 'text-teal-600 bg-teal-50 border-teal-200'],
                ['name' => 'MakeMyTrip', 'url' => 'https://bitli.in/2xXETWV', 'icon' => 'fa-solid fa-plane-departure', 'color' => 'text-red-600 bg-red-50 border-red-200'],
                ['name' => 'Goibibo', 'url' => 'https://www.goibibo.com/', 'icon' => 'fa-solid fa-hotel', 'color' => 'text-orange-600 bg-orange-50 border-orange-200'],
                ['name' => 'EaseMyTrip', 'url' => 'https://www.easemytrip.com/', 'icon' => 'fa-solid fa-plane', 'color' => 'text-sky-700 bg-sky-50 border-sky-200'],
                ['name' => 'BookMyShow', 'url' => 'https://in.bookmyshow.com/', 'icon' => 'fa-solid fa-ticket', 'color' => 'text-rose-700 bg-rose-50 border-rose-200'],
                ['name' => 'Domino\'s', 'url' => 'https://www.dominos.co.in/', 'icon' => 'fa-solid fa-pizza-slice', 'color' => 'text-sky-600 bg-sky-50 border-sky-200'],
                ['name' => 'FirstCry', 'url' => 'https://www.firstcry.com/', 'icon' => 'fa-solid fa-baby-carriage', 'color' => 'text-orange-600 bg-orange-50 border-orange-200'],
            ];
            $loopBrands = array_merge($partnerBrands, $partnerBrands);
            foreach ($loopBrands as $brand):
            ?>
                <a href="<?= htmlspecialchars($brand['url'], ENT_QUOTES, 'UTF-8') ?>"
                   target="_blank"
                   rel="nofollow sponsored noopener"
                   class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl border <?= $brand['color'] ?> shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition shrink-0">
                    <i class="<?= $brand['icon'] ?> text-base"></i>
                    <span class="font-extrabold text-sm tracking-tight"><?= htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trending Flash Deals Carousel (Left-to-Right Auto-Scroll + Permanent Affiliate Links) -->
<section class="bg-slate-50 border-b border-slate-200/80 py-8 overflow-hidden brand-marquee-wrapper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full">
                <i class="fa-solid fa-fire"></i> Today's Mega Deals &amp; Flash Offers
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Top Brand Discounts — Shop &amp; Save Extra</h2>
        </div>
        <a href="/offers" class="inline-flex items-center gap-2 bg-promeBlue hover:bg-promeDark text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition self-start sm:self-auto">
            <span>View All Offers</span>
            <i class="fa-solid fa-arrow-right text-[11px]"></i>
        </a>
    </div>

    <div class="relative w-full overflow-hidden">
        <div class="brand-marquee-track gap-5 px-4">
            <?php
            $flashDeals = [
                [
                    'brand'    => 'AJIO',
                    'badge'    => 'MEGA FASHION',
                    'headline' => 'Flat 80% Off',
                    'sub'      => 'On Indian Garage, T-Shirts & Footwear',
                    'price'    => 'Starting ₹147',
                    'btn'      => 'Grab Deal',
                    'url'      => 'https://ajiio.in/aKWxj0y',
                    'gradient' => 'from-slate-900 via-slate-800 to-blue-950',
                    'accent'   => 'bg-amber-400 text-slate-950',
                ],
                [
                    'brand'    => 'Myntra',
                    'badge'    => 'BEAUTY & STYLE',
                    'headline' => 'Upto 70% Off',
                    'sub'      => 'On Lakme Beauty, Apparel & Sneakers',
                    'price'    => 'Starting ₹134',
                    'btn'      => 'Shop Now',
                    'url'      => 'https://myntr.it/J0aX5Mi',
                    'gradient' => 'from-pink-600 via-rose-600 to-fuchsia-800',
                    'accent'   => 'bg-white text-pink-700',
                ],
                [
                    'brand'    => 'Amazon.in',
                    'badge'    => 'BLOCKBUSTER DEALS',
                    'headline' => 'Upto 60% Off',
                    'sub'      => 'On Mobiles, Laptops & Home Appliances',
                    'price'    => '+ Bank Cashback',
                    'btn'      => 'Shop Amazon',
                    'url'      => 'https://www.amazon.in/?tag=payprome-21',
                    'gradient' => 'from-amber-500 via-orange-600 to-slate-900',
                    'accent'   => 'bg-slate-950 text-amber-300',
                ],
                [
                    'brand'    => 'Flipkart',
                    'badge'    => 'SUPER VALUE DAYS',
                    'headline' => 'Flat 50%–75% Off',
                    'sub'      => 'On Electronics, Fashion & Daily Needs',
                    'price'    => 'Extra Exchange Off',
                    'btn'      => 'Shop Flipkart',
                    'url'      => 'https://fktr.in/ExLdiXu',
                    'gradient' => 'from-blue-600 via-indigo-700 to-slate-900',
                    'accent'   => 'bg-yellow-300 text-slate-950',
                ],
                [
                    'brand'    => 'Nykaa',
                    'badge'    => 'GLOW SALE',
                    'headline' => 'Upto 40% Off',
                    'sub'      => 'On Skincare, Makeup & Wellness Combos',
                    'price'    => '+ Free Gifts',
                    'btn'      => 'Grab Offer',
                    'url'      => 'https://bitli.in/y6eScUr',
                    'gradient' => 'from-rose-500 via-pink-700 to-purple-900',
                    'accent'   => 'bg-amber-300 text-slate-950',
                ],
                [
                    'brand'    => 'MakeMyTrip',
                    'badge'    => 'TRAVEL FEST',
                    'headline' => 'Flat ₹5,000 Off',
                    'sub'      => 'On Domestic Flights & Luxury Hotels',
                    'price'    => 'Instant Discount',
                    'btn'      => 'Book Now',
                    'url'      => 'https://bitli.in/2xXETWV',
                    'gradient' => 'from-red-600 via-rose-700 to-slate-900',
                    'accent'   => 'bg-white text-red-700',
                ],
                [
                    'brand'    => 'Croma',
                    'badge'    => 'GADGETS & TV',
                    'headline' => '₹5,000 Cashback',
                    'sub'      => 'On Smart TVs, ACs & 5G Smartphones',
                    'price'    => 'No-Cost EMI',
                    'btn'      => 'Shop Croma',
                    'url'      => 'https://bitli.in/MLuz3f3',
                    'gradient' => 'from-teal-600 via-emerald-700 to-slate-900',
                    'accent'   => 'bg-amber-300 text-slate-950',
                ],
                [
                    'brand'    => 'Tata CLiQ',
                    'badge'    => 'LUXURY & WATCHES',
                    'headline' => 'Extra 10% Off',
                    'sub'      => 'On Authentic Watches, Audio & Fashion',
                    'price'    => '100% Genuine',
                    'btn'      => 'Explore Deal',
                    'url'      => 'https://bitli.in/Ux6aV5r',
                    'gradient' => 'from-indigo-600 via-violet-700 to-slate-900',
                    'accent'   => 'bg-cyan-300 text-slate-950',
                ],
            ];
            $loopFlashDeals = array_merge($flashDeals, $flashDeals);
            foreach ($loopFlashDeals as $deal):
            ?>
                <a href="<?= htmlspecialchars($deal['url'], ENT_QUOTES, 'UTF-8') ?>"
                   target="_blank"
                   rel="nofollow sponsored noopener"
                   class="w-72 sm:w-80 shrink-0 rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition flex flex-col justify-between group">
                    <!-- Colorful Banner Top -->
                    <div class="bg-gradient-to-br <?= $deal['gradient'] ?> p-5 text-white relative">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="bg-white text-slate-950 text-xs font-black px-3 py-1 rounded-full shadow-xs">
                                <?= htmlspecialchars($deal['brand'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="<?= $deal['accent'] ?> text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-md">
                                <?= htmlspecialchars($deal['badge'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black tracking-tight leading-none mb-1.5">
                            <?= htmlspecialchars($deal['headline'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <p class="text-xs text-white/90 font-medium line-clamp-1">
                            <?= htmlspecialchars($deal['sub'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>

                    <!-- Card Bottom Action Bar -->
                    <div class="px-4 py-3 bg-white flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Special Offer</span>
                            <span class="text-xs font-extrabold text-slate-900"><?= htmlspecialchars($deal['price'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-600 group-hover:bg-promeBlue text-white text-xs font-extrabold px-3.5 py-2 rounded-xl transition">
                            <span><?= htmlspecialchars($deal['btn'], ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4-Pillar Super App Hub: Exact Destination per Card -->
<section id="travel-shopping-hub" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-4">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-7 gap-2">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-promeBlue">Explore PayProme Ecosystem</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Everything You Need in One Portal</h2>
        </div>
        <a href="/offers" class="inline-flex items-center gap-1.5 text-sm font-extrabold text-promeBlue hover:text-promeDark">
            Browse All Live Offers <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Card 1: Recharge & Bills -->
        <a href="#bill-desk" class="group bg-white rounded-2xl border border-slate-200 hover:border-promeBlue p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-promeBlue group-hover:bg-promeBlue group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Recharge &amp; Utility Bills</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Instant Mobile, DTH, Electricity, Water, Gas, FASTag &amp; Loan EMI payments powered by Bharat Connect (BBPS).
                </p>
            </div>
            <span class="text-xs font-extrabold text-promeBlue group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Pay Bills Now <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>

        <!-- Card 2: Coupons & Promo Codes -->
        <a href="/offers?tab=coupons" class="group bg-white rounded-2xl border border-slate-200 hover:border-amber-500 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Verified Promo Coupons</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Copy exclusive discount codes for Electronics, Fashion, Wellness &amp; Home essentials updated hourly.
                </p>
            </div>
            <span class="text-xs font-extrabold text-amber-600 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Get Coupon Codes <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>

        <!-- Card 3: Online Shopping Deals -->
        <a href="/offers?tab=shopping" class="group bg-white rounded-2xl border border-slate-200 hover:border-emerald-600 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Online Shopping Offers</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Direct partner stores &amp; extra savings on Amazon, Flipkart, Myntra, AJIO, Tata CLiQ, Croma &amp; more.
                </p>
            </div>
            <span class="text-xs font-extrabold text-emerald-600 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Open Shopping Stores <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>

        <!-- Card 4: Ticket & Travel Booking -->
        <a href="/offers?tab=travel" class="group bg-white rounded-2xl border border-slate-200 hover:border-sky-600 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-plane-departure"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Ticket &amp; Travel Booking</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Book Flights, Trains, Buses, Hotels &amp; Movie tickets directly via MakeMyTrip, BookMyShow, RedBus &amp; partners.
                </p>
            </div>
            <span class="text-xs font-extrabold text-sky-600 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Open Ticket &amp; Travel <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>
		<!-- Card 5: Health & Ayurveda -->
        <a href="/offers?tab=health" class="group bg-white rounded-2xl border border-slate-200 hover:border-lime-600 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-lime-50 text-lime-700 group-hover:bg-lime-600 group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Health &amp; Ayurveda</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Order authentic Ayurvedic medicines, herbal juices &amp; wellness kits from Zandu Care, Jeena Sikho &amp; Krishna Ayurved.
                </p>
            </div>
            <span class="text-xs font-extrabold text-lime-700 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Explore Health &amp; Ayurveda <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>

        <!-- Card 6: Cards & Banking -->
        <a href="/offers?tab=finance" class="group bg-white rounded-2xl border border-slate-200 hover:border-indigo-600 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center text-xl transition mb-4">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">Cards &amp; Banking</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Apply online for HDFC, AU Bank, Axis, IDFC FIRST, IndusInd &amp; Kiwi Credit Cards or open a Kotak 811 Zero-Balance A/c.
                </p>
            </div>
            <span class="text-xs font-extrabold text-indigo-600 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                Apply for Cards &amp; A/c <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        </a>
    </div>
</section>

<!-- Complete BBPS Services Grid Section (Linked to #bbps-services) -->
<section id="bbps-services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-3">
        <div>
            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-promeBlue bg-blue-50 border border-blue-200 px-3 py-1 rounded-full">
                <i class="fa-solid fa-shield-halved"></i> Bharat Connect (BBPS) Official Categories
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Recharge &amp; Utility Bill Payments</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Click any service below to auto-select it in the instant BBPS desk above.</p>
        </div>
        <a href="#bill-desk" class="inline-flex items-center gap-2 bg-promeCyan hover:bg-cyan-500 text-promeDark text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-xs transition self-start sm:self-auto">
            <i class="fa-solid fa-bolt"></i> Go to Quick Pay Desk
        </a>
    </div>

    <?php
    $bbpsServiceCards = [
        ['name' => 'Mobile Prepaid',      'cat' => 'mobile_prepaid',  'desc' => 'Jio, Airtel, Vi, BSNL Plans',       'icon' => 'fa-solid fa-mobile-screen-button', 'color' => 'bg-blue-50 text-blue-600 border-blue-200'],
        ['name' => 'Mobile Postpaid',     'cat' => 'mobile_postpaid', 'desc' => 'Instant Postpaid Bill Fetch',       'icon' => 'fa-solid fa-sim-card',             'color' => 'bg-indigo-50 text-indigo-600 border-indigo-200'],
        ['name' => 'Electricity Bill',    'cat' => 'electricity',     'desc' => 'All State Discoms & Boards',        'icon' => 'fa-solid fa-lightbulb',            'color' => 'bg-amber-50 text-amber-600 border-amber-200'],
        ['name' => 'DTH Recharge',        'cat' => 'dth',             'desc' => 'Tata Play, Airtel, Dish, Sun',      'icon' => 'fa-solid fa-satellite-dish',       'color' => 'bg-purple-50 text-purple-600 border-purple-200'],
        ['name' => 'FASTag Recharge',     'cat' => 'fastag',          'desc' => 'NHAI, ICICI, HDFC, SBI, Axis',      'icon' => 'fa-solid fa-car-side',             'color' => 'bg-emerald-50 text-emerald-600 border-emerald-200'],
        ['name' => 'LPG Gas Cylinder',    'cat' => 'lpg_gas',         'desc' => 'Indane, HP Gas, Bharat Gas',        'icon' => 'fa-solid fa-fire-flame-simple',    'color' => 'bg-rose-50 text-rose-600 border-rose-200'],
        ['name' => 'Piped Gas (PNG)',     'cat' => 'piped_gas',       'desc' => 'IGL, MGL, Adani, GAIL Gas',         'icon' => 'fa-solid fa-burn',                 'color' => 'bg-orange-50 text-orange-600 border-orange-200'],
        ['name' => 'Water Bill',          'cat' => 'water',           'desc' => 'Municipal & Jal Board Bills',       'icon' => 'fa-solid fa-droplet',              'color' => 'bg-cyan-50 text-cyan-600 border-cyan-200'],
        ['name' => 'Broadband & Wi-Fi',   'cat' => 'broadband',       'desc' => 'JioFiber, Airtel Xstream, BSNL',    'icon' => 'fa-solid fa-wifi',                 'color' => 'bg-sky-50 text-sky-600 border-sky-200'],
        ['name' => 'Landline Postpaid',   'cat' => 'landline',        'desc' => 'BSNL, Airtel, MTNL Landline',       'icon' => 'fa-solid fa-phone-volume',         'color' => 'bg-teal-50 text-teal-600 border-teal-200'],
        ['name' => 'Loan EMI Payment',    'cat' => 'loan_emi',        'desc' => 'Bajaj, HDFC, TVS, Home Credit',     'icon' => 'fa-solid fa-hand-holding-dollar',  'color' => 'bg-lime-50 text-lime-700 border-lime-200'],
        ['name' => 'Credit Card Bill',    'cat' => 'credit_card',     'desc' => 'SBI, HDFC, ICICI, Axis Cards',      'icon' => 'fa-solid fa-credit-card',          'color' => 'bg-violet-50 text-violet-600 border-violet-200'],
        ['name' => 'Insurance Premium',   'cat' => 'insurance',       'desc' => 'LIC, HDFC Life, SBI Life, Health',  'icon' => 'fa-solid fa-umbrella',             'color' => 'bg-fuchsia-50 text-fuchsia-600 border-fuchsia-200'],
        ['name' => 'Cable TV',            'cat' => 'cable_tv',        'desc' => 'Hathway, DEN, GTPL & Local',        'icon' => 'fa-solid fa-tv',                   'color' => 'bg-pink-50 text-pink-600 border-pink-200'],
        ['name' => 'Municipal Tax',       'cat' => 'municipal_tax',   'desc' => 'Property & House Tax Payment',      'icon' => 'fa-solid fa-building-columns',     'color' => 'bg-slate-100 text-slate-700 border-slate-300'],
        ['name' => 'Education Fees',      'cat' => 'education',       'desc' => 'School, College & Coaching Fees',   'icon' => 'fa-solid fa-graduation-cap',       'color' => 'bg-blue-50 text-promeBlue border-blue-200'],
    ];
    ?>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4">
        <?php foreach ($bbpsServiceCards as $svc): ?>
            <button type="button"
                    onclick="selectBbpsService('<?= $e($svc['cat']) ?>', '<?= $e($svc['name']) ?>')"
                    class="group text-left bg-white hover:bg-blue-50/40 rounded-2xl border border-slate-200 hover:border-promeBlue p-4 sm:p-5 shadow-2xs hover:shadow-md transition flex items-start gap-3.5 cursor-pointer">
                <div class="w-11 h-11 rounded-xl border <?= $svc['color'] ?> flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                    <i class="<?= $svc['icon'] ?>"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-extrabold text-slate-900 group-hover:text-promeBlue text-sm leading-snug truncate">
                        <?= $e($svc['name']) ?>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                        <?= $e($svc['desc']) ?>
                    </p>
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-promeBlue mt-2">
                        Pay Now <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition"></i>
                    </span>
                </div>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<script>
const BBPS_DATA = {
    mobile_prepaid: {
        title: 'Mobile Prepaid Recharge',
        label: 'Mobile Number',
        placeholder: 'Enter 10-digit Mobile Number',
        amount: '299',
        billers: ['Jio Prepaid', 'Airtel Prepaid', 'Vi Prepaid', 'BSNL Prepaid']
    },
    mobile_postpaid: {
        title: 'Mobile Postpaid Bill',
        label: 'Postpaid Mobile Number',
        placeholder: 'Enter 10-digit Postpaid Number',
        amount: '599',
        billers: ['Jio Postpaid', 'Airtel Postpaid', 'Vi Postpaid', 'BSNL Postpaid']
    },
    electricity: {
        title: 'Electricity Bill Payment',
        label: 'Consumer Number / K-Number',
        placeholder: 'Enter 10 or 12-digit Consumer / K-No',
        amount: '1450',
        billers: [
            'JVVNL (Jaipur Vidyut Vitran Nigam)',
            'JdVVNL (Jodhpur Vidyut Vitran Nigam)',
            'AVVNL (Ajmer Vidyut Vitran Nigam)',
            'Tata Power Delhi / Mumbai',
            'BSES Rajdhani / Yamuna',
            'Adani Electricity Mumbai',
            'UPPCL (Uttar Pradesh Power)',
            'MSEDCL (Mahavitaran)',
            'PSPCL (Punjab State Power)',
            'DHBVN / UHBVN (Haryana)'
        ]
    },
    dth: {
        title: 'DTH Recharge',
        label: 'Subscriber ID / VC Number',
        placeholder: 'Enter DTH Subscriber ID',
        amount: '350',
        billers: ['Tata Play', 'Airtel Digital TV', 'Dish TV', 'Sun Direct', 'd2h']
    },
    fastag: {
        title: 'FASTag Recharge',
        label: 'Vehicle Registration Number',
        placeholder: 'e.g. RJ14AB1234',
        amount: '500',
        billers: ['NHAI FASTag', 'ICICI Bank FASTag', 'HDFC Bank FASTag', 'SBI FASTag', 'Axis Bank FASTag', 'IDFC FIRST FASTag']
    },
    lpg_gas: {
        title: 'LPG Gas Cylinder Booking',
        label: 'Registered Mobile / Consumer ID',
        placeholder: 'Enter 10-digit Mobile or 17-digit LPG ID',
        amount: '853',
        billers: ['Indane Gas (IndianOil)', 'HP Gas', 'Bharat Gas']
    },
    piped_gas: {
        title: 'Piped Gas (PNG) Bill',
        label: 'BP Number / Customer ID',
        placeholder: 'Enter BP Number',
        amount: '780',
        billers: ['Indraprastha Gas (IGL)', 'Adani Total Gas', 'Mahanagar Gas (MGL)', 'GAIL Gas', 'Rajasthan State Gas']
    },
    water: {
        title: 'Water Bill Payment',
        label: 'K-Number / Connection ID',
        placeholder: 'Enter Water Connection ID',
        amount: '420',
        billers: ['PHED Rajasthan Water', 'Delhi Jal Board (DJB)', 'MCGM Water', 'BWSSB Bangalore', 'HMWSSB Hyderabad']
    },
    broadband: {
        title: 'Broadband & Wi-Fi Bill',
        label: 'Account / Landline Number',
        placeholder: 'Enter Broadband Account ID',
        amount: '799',
        billers: ['JioFiber Postpaid', 'Airtel Xstream Fiber', 'BSNL Bharat Fiber', 'ACT Fibernet', 'Excitel Broadband']
    },
    landline: {
        title: 'Landline Postpaid Bill',
        label: 'Landline Number (with STD Code)',
        placeholder: 'e.g. 0155222XXXX',
        amount: '499',
        billers: ['BSNL Landline', 'Airtel Landline', 'MTNL Delhi / Mumbai']
    },
    loan_emi: {
        title: 'Loan EMI Payment',
        label: 'Loan Account Number',
        placeholder: 'Enter Loan Account / Agreement No',
        amount: '3250',
        billers: ['Bajaj Finance', 'HDFC Bank Loans', 'ICICI Bank Loans', 'TVS Credit', 'Home Credit', 'Hero FinCorp', 'Mahindra Finance']
    },
    credit_card: {
        title: 'Credit Card Bill Payment',
        label: 'Credit Card Number (Last 4 or Full)',
        placeholder: 'Enter Credit Card Number',
        amount: '4500',
        billers: ['SBI Card', 'HDFC Bank Credit Card', 'ICICI Bank Credit Card', 'Axis Bank Credit Card', 'Kotak Credit Card']
    },
    insurance: {
        title: 'Insurance Premium Payment',
        label: 'Policy Number',
        placeholder: 'Enter Insurance Policy Number',
        amount: '2800',
        billers: ['LIC of India', 'HDFC Life Insurance', 'SBI Life Insurance', 'ICICI Prudential Life', 'Star Health Insurance']
    },
    cable_tv: {
        title: 'Cable TV Recharge',
        label: 'Set-Top Box / VC Number',
        placeholder: 'Enter VC / Smart Card Number',
        amount: '260',
        billers: ['Hathway Digital Cable', 'DEN Networks', 'GTPL Cable', 'Siti Cable']
    },
    municipal_tax: {
        title: 'Municipal & Property Tax',
        label: 'Property ID / House Number',
        placeholder: 'Enter Property Tax ID',
        amount: '1800',
        billers: ['Rajasthan Urban Property Tax', 'MCD Delhi Property Tax', 'BMC Mumbai Tax', 'BBMP Property Tax']
    },
    education: {
        title: 'Education Fees Payment',
        label: 'Student Enrollment / Roll Number',
        placeholder: 'Enter Student ID / Roll No',
        amount: '5000',
        billers: ['School / College Fee Portal', 'Coaching Institute Fee', 'University Exam Fee']
    }
};

function updateBbpsFormUI(catKey, customTitle = null) {
    const catSelect     = document.getElementById('category-select');
    const billerSelect  = document.getElementById('biller-select');
    const widgetTitle   = document.getElementById('widget-title');
    const consumerLabel = document.getElementById('consumer-label');
    const consumerInput = document.getElementById('consumer-input');
    const amountInput   = document.getElementById('amount-input');
    const fetchedBox    = document.getElementById('fetched-bill-box');

    // Match category key from dropdown text or value
    let resolvedKey = catKey;
    if (!BBPS_DATA[resolvedKey] && catSelect) {
        const selectedText = (catSelect.options[catSelect.selectedIndex]?.text || '').toLowerCase();
        if (selectedText.includes('postpaid')) resolvedKey = 'mobile_postpaid';
        else if (selectedText.includes('electric')) resolvedKey = 'electricity';
        else if (selectedText.includes('dth')) resolvedKey = 'dth';
        else if (selectedText.includes('fastag')) resolvedKey = 'fastag';
        else if (selectedText.includes('piped') || selectedText.includes('png')) resolvedKey = 'piped_gas';
        else if (selectedText.includes('gas') || selectedText.includes('lpg')) resolvedKey = 'lpg_gas';
        else if (selectedText.includes('water')) resolvedKey = 'water';
        else if (selectedText.includes('broadband') || selectedText.includes('wi-fi')) resolvedKey = 'broadband';
        else if (selectedText.includes('landline')) resolvedKey = 'landline';
        else if (selectedText.includes('loan') || selectedText.includes('emi')) resolvedKey = 'loan_emi';
        else if (selectedText.includes('credit')) resolvedKey = 'credit_card';
        else if (selectedText.includes('insurance')) resolvedKey = 'insurance';
        else if (selectedText.includes('cable')) resolvedKey = 'cable_tv';
        else if (selectedText.includes('municipal') || selectedText.includes('tax')) resolvedKey = 'municipal_tax';
        else if (selectedText.includes('education')) resolvedKey = 'education';
        else resolvedKey = 'mobile_prepaid';
    }

    const cfg = BBPS_DATA[resolvedKey] || BBPS_DATA.mobile_prepaid;

    if (widgetTitle) widgetTitle.textContent = customTitle || cfg.title;
    if (consumerLabel) consumerLabel.textContent = cfg.label;
    if (consumerInput) {
        consumerInput.placeholder = cfg.placeholder;
        consumerInput.value = '';
    }
    if (amountInput) amountInput.placeholder = '₹ ' + cfg.amount;
    if (fetchedBox) fetchedBox.classList.add('hidden');

    if (billerSelect) {
        billerSelect.innerHTML = '';
        cfg.billers.forEach((billerName) => {
            const opt = document.createElement('option');
            opt.value = billerName;
            opt.textContent = billerName;
            billerSelect.appendChild(opt);
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const catSelect = document.getElementById('category-select');
    if (catSelect) {
        // Ensure all 16 categories exist in dropdown
        if (catSelect.options.length < Object.keys(BBPS_DATA).length) {
            catSelect.innerHTML = '';
            Object.entries(BBPS_DATA).forEach(([key, item]) => {
                const opt = document.createElement('option');
                opt.value = key;
                opt.textContent = item.title.replace(' Payment', '').replace(' Booking', '');
                catSelect.appendChild(opt);
            });
        }
        catSelect.addEventListener('change', (e) => {
            updateBbpsFormUI(e.target.value);
        });
        updateBbpsFormUI(catSelect.value);
    }
});

function selectBbpsService(catKey, serviceName) {
    const desk          = document.getElementById('bill-desk');
    const catSelect     = document.getElementById('category-select');
    const consumerInput = document.getElementById('consumer-input');

    if (desk) {
        desk.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    if (catSelect) {
        for (let i = 0; i < catSelect.options.length; i++) {
            const opt = catSelect.options[i];
            if (opt.value === catKey || opt.text.toLowerCase().includes(serviceName.toLowerCase().split(' ')[0])) {
                catSelect.selectedIndex = i;
                break;
            }
        }
    }

    updateBbpsFormUI(catKey, serviceName);

    if (consumerInput) {
        setTimeout(() => consumerInput.focus(), 450);
    }
}
</script>
<script>
const allBillersIndex = [];
Object.entries(BBPS_DATA).forEach(([catKey, catObj]) => {
    const cleanCatLabel = catObj.title.replace(' Payment', '').replace(' Booking', '');
    catObj.billers.forEach(billerName => {
        allBillersIndex.push({
            name: billerName,
            category: catKey,
            categoryLabel: cleanCatLabel
        });
    });
});

function searchBillerCompany(rawQuery) {
    const query = rawQuery.toLowerCase().trim();
    const box = document.getElementById('billerSearchSuggestions');
    const clearBtn = document.getElementById('clearBillerSearchBtn');

    clearBtn.style.display = query.length > 0 ? 'block' : 'none';

    if (query.length === 0) {
        box.style.display = 'none';
        return;
    }

    const matches = allBillersIndex.filter(item =>
        item.name.toLowerCase().includes(query) ||
        item.categoryLabel.toLowerCase().includes(query)
    ).slice(0, 12);

    if (matches.length === 0) {
        box.innerHTML = '<div class="px-4 py-3 text-xs text-slate-500">No matching operator found for "' + rawQuery.replace(/</g, '&lt;') + '"</div>';
        box.style.display = 'block';
        return;
    }

    box.innerHTML = matches.map((item, idx) => `
        <button type="button" onclick="selectSearchedBiller(${idx}, '${encodeURIComponent(query)}')" class="w-full text-left px-4 py-2.5 hover:bg-blue-50 flex items-center justify-between text-xs cursor-pointer">
            <span class="font-bold text-slate-800">${item.name}</span>
            <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[10px] font-semibold">${item.categoryLabel}</span>
        </button>
    `).join('');
    box.style.display = 'block';
}

function selectSearchedBiller(matchIndex, encodedQuery) {
    const query = decodeURIComponent(encodedQuery).toLowerCase();
    const matches = allBillersIndex.filter(item =>
        item.name.toLowerCase().includes(query) ||
        item.categoryLabel.toLowerCase().includes(query)
    );
    const chosen = matches[matchIndex];
    if (!chosen) return;

    const catSelect = document.getElementById('category-select');
    const billerSelect = document.getElementById('biller-select');

    if (catSelect) {
        catSelect.value = chosen.category;
    }
    updateBbpsFormUI(chosen.category);

    if (billerSelect) {
        billerSelect.value = chosen.name;
    }

    document.getElementById('billerQuickSearch').value = chosen.name;
    document.getElementById('billerSearchSuggestions').style.display = 'none';
}

function clearBillerSearch() {
    document.getElementById('billerQuickSearch').value = '';
    document.getElementById('billerSearchSuggestions').style.display = 'none';
    document.getElementById('clearBillerSearchBtn').style.display = 'none';
}
</script>