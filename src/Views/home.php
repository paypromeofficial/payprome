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
                    <i class="fa-solid fa-bolt"></i> One Platform • 22,000+ Billers Across India
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Pay Every Utility Bill & Recharge in <span class="text-promeCyan">Seconds.</span>
                </h1>
                <p class="text-blue-100 text-sm sm:text-base leading-relaxed">
                    Instant bill fetch, real-time Bharat Connect (BBPS) payment confirmation, and instant digital receipts for Electricity, Mobile, FASTag, Gas, Loan EMI, and more.
                </p>
                <div class="grid grid-cols-3 gap-4 pt-3 border-t border-white/15 text-center sm:text-left">
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">25+</div>
                        <div class="text-xs text-blue-200">BBPS Categories</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">Instant</div>
                        <div class="text-xs text-blue-200">B-Connect Receipt</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-promeCyan">100%</div>
                        <div class="text-xs text-blue-200">Secure UPI / Cards</div>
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


	


<section class="bg-white border-y border-slate-200/80 py-5 overflow-hidden brand-marquee-wrapper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-3 flex items-center justify-between">
        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-promeCyan animate-pulse"></span>
            Shop &amp; Save on Top Partner Brands
        </span>
        <a href="/offers" class="text-xs font-bold text-promeBlue hover:text-promeDark transition">
            View All Coupons &amp; Deals <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="relative w-full overflow-hidden">
        <div class="brand-marquee-track gap-4 px-2">
            <?php
            $partnerBrands = [
                ['name' => 'Amazon.in', 'url' => 'https://www.amazon.in/', 'icon' => 'fa-brands fa-amazon', 'color' => 'text-amber-600 bg-amber-50 border-amber-200'],
                ['name' => 'Flipkart', 'url' => 'https://www.flipkart.com/', 'icon' => 'fa-solid fa-bag-shopping', 'color' => 'text-blue-600 bg-blue-50 border-blue-200'],
                ['name' => 'Myntra', 'url' => 'https://www.myntra.com/', 'icon' => 'fa-solid fa-shirt', 'color' => 'text-pink-600 bg-pink-50 border-pink-200'],
                ['name' => 'Ajio', 'url' => 'https://www.ajio.com/', 'icon' => 'fa-solid fa-tags', 'color' => 'text-slate-800 bg-slate-100 border-slate-300'],
                ['name' => 'Nykaa', 'url' => 'https://www.nykaa.com/', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'color' => 'text-rose-600 bg-rose-50 border-rose-200'],
                ['name' => 'Meesho', 'url' => 'https://www.meesho.com/', 'icon' => 'fa-solid fa-store', 'color' => 'text-purple-600 bg-purple-50 border-purple-200'],
                ['name' => 'Tata CLiQ', 'url' => 'https://www.tatacliq.com/', 'icon' => 'fa-solid fa-gem', 'color' => 'text-indigo-600 bg-indigo-50 border-indigo-200'],
                ['name' => 'Croma', 'url' => 'https://www.croma.com/', 'icon' => 'fa-solid fa-laptop', 'color' => 'text-teal-600 bg-teal-50 border-teal-200'],
                ['name' => 'MakeMyTrip', 'url' => 'https://www.makemytrip.com/', 'icon' => 'fa-solid fa-plane-departure', 'color' => 'text-red-600 bg-red-50 border-red-200'],
                ['name' => 'BookMyShow', 'url' => 'https://in.bookmyshow.com/', 'icon' => 'fa-solid fa-ticket', 'color' => 'text-rose-700 bg-rose-50 border-rose-200'],
                ['name' => 'Domino\'s', 'url' => 'https://www.dominos.co.in/', 'icon' => 'fa-solid fa-pizza-slice', 'color' => 'text-sky-600 bg-sky-50 border-sky-200'],
                ['name' => 'FirstCry', 'url' => 'https://www.firstcry.com/', 'icon' => 'fa-solid fa-baby-carriage', 'color' => 'text-orange-600 bg-orange-50 border-orange-200'],
            ];
            // Duplicate array for seamless infinite loop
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
<!-- All BBPS Categories Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-promeBlue">All Bharat Connect (BBPS) Services</h2>
        <p class="text-sm text-slate-600 mt-2">Click any category below to load its billers instantly in the payment desk above.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
        <?php foreach ($categories as $cat): ?>
            <button type="button" onclick="selectCategory('<?= $e($cat['id']) ?>')"
                    class="group bg-white hover:bg-promeBlue border border-slate-200 hover:border-promeBlue rounded-2xl p-4 text-center shadow-sm hover:shadow-lg transition-all duration-200 flex flex-col items-center justify-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-promeLight group-hover:bg-white/15 text-promeBlue group-hover:text-promeCyan flex items-center justify-center text-xl transition">
                    <i class="fa-solid <?= $e($cat['icon']) ?>"></i>
                </div>
                <span class="text-xs font-bold text-slate-700 group-hover:text-white leading-snug">
                    <?= $e($cat['name']) ?>
                </span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<!-- Why PayProme & Security Assurance -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-promeBlue flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Instant BBPS Receipt</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Every bill payment generates an official Bharat Connect reference ID valid across all government and private boards.</p>
            </div>
        </div>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Bank-Grade Protection</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Strict CSP headers, CSRF token validation, and TLS 1.3 encryption keep every transaction safe from tampering.</p>
            </div>
        </div>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Centralized Dispute Desk</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Failed transaction or delayed bill update? Raise a BBPS complaint directly with automated TAT resolution.</p>
            </div>
        </div>
    </div>
</section>

<script>
const categoriesData = <?= json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

function selectCategory(catId) {
    const cat = categoriesData.find(c => c.id === catId);
    if (!cat) return;

    document.getElementById('category-select').value = cat.id;
    document.getElementById('widget-title').textContent = cat.name + ' Payment';
    document.getElementById('consumer-label').textContent = cat.label;
    document.getElementById('consumer-input').placeholder = cat.placeholder;
    document.getElementById('fetched-bill-box').classList.add('hidden');

    const billerSelect = document.getElementById('biller-select');
    billerSelect.innerHTML = '';
    cat.billers.forEach(b => {
        const opt = document.createElement('option');
        opt.value = b;
        opt.textContent = b;
        billerSelect.appendChild(opt);
    });

    document.getElementById('bill-desk').scrollIntoView({ behavior: 'smooth' });
}

document.getElementById('category-select').addEventListener('change', function() {
    selectCategory(this.value);
});

document.getElementById('fetch-btn').addEventListener('click', function() {
    const consumer = document.getElementById('consumer-input').value.trim();
    if (!consumer) {
        alert('Please enter your Consumer / Mobile / Account Number first.');
        return;
    }
    document.getElementById('fetched-bill-box').classList.remove('hidden');
    if (!document.getElementById('amount-input').value) {
        document.getElementById('amount-input').value = 499;
    }
});

document.getElementById('bbps-fetch-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('API Integration Ready: Connect your BBPS Operating Unit (OU) & Payment Gateway credentials in .env to process live payments.');
});
</script>

