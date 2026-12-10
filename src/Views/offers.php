<?php
$e = static fn($str): string => htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<!-- Hero Banner -->
<section class="bg-gradient-to-r from-promeDark via-promeBlue to-blue-800 text-white py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <span class="inline-block bg-promeCyan text-promeDark text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
            Live Verified Deals &amp; Promo Codes
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-3">Top Shopping Deals &amp; Discount Coupons</h1>
        <p class="text-blue-100 max-w-2xl mx-auto text-sm sm:text-base">
            Save extra on Amazon, Flipkart, Myntra, Ajio, Electronics, Fashion &amp; Travel with verified promo codes updated automatically.
        </p>
    </div>
</section>

<!-- Direct Amazon Featured Section (100% Direct Commission via payprome-21) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-brands fa-amazon"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h2 class="text-lg font-extrabold text-slate-900">Amazon.in Today's Blockbuster Deals</h2>
                    <span class="bg-emerald-100 text-emerald-700 text-[11px] font-bold px-2 py-0.5 rounded">Up to 70% OFF</span>
                </div>
                <p class="text-sm text-slate-600">
                    Explore lightning deals on smartphones, laptops, home appliances, and daily essentials directly on Amazon India.
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="https://www.amazon.in/deals?tag=<?= $e($amazonTag) ?>" target="_blank" rel="nofollow sponsored noopener"
               class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm px-5 py-2.5 rounded-xl transition shadow-sm">
                Shop Today's Deals <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
            </a>
            <a href="https://www.amazon.in/gp/bestsellers?tag=<?= $e($amazonTag) ?>" target="_blank" rel="nofollow sponsored noopener"
               class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm px-4 py-2.5 rounded-xl transition">
                Bestsellers
            </a>
        </div>
    </div>
</section>

<!-- Live Cuelinks Coupons & Offers Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">
            <i class="fa-solid fa-tags text-promeBlue mr-2"></i> Latest Brand Coupons &amp; Offers
        </h2>
        <span class="text-xs text-slate-500 font-medium">Auto-updated hourly</span>
    </div>

    <?php if (empty($offers)): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <i class="fa-solid fa-gift text-4xl text-promeCyan mb-3"></i>
            <h3 class="text-lg font-bold text-slate-800 mb-1">New Deals Loading Soon!</h3>
            <p class="text-sm text-slate-500 mb-4">Explore top shopping offers across Amazon, Flipkart &amp; leading Indian brands.</p>
            <a href="https://www.amazon.in/?tag=<?= $e($amazonTag) ?>" target="_blank" rel="nofollow sponsored noopener"
               class="inline-block bg-promeBlue text-white text-sm font-bold px-6 py-2.5 rounded-xl">
                Explore Amazon Store
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($offers as $offer):
                $campaignName = $offer['campaign_name'] ?? ($offer['campaign']['name'] ?? 'Partner Brand');
                $offerTitle   = $offer['title'] ?? 'Special Discount Offer';
                $couponCode   = trim((string) ($offer['coupon_code'] ?? ''));
                $offerUrl     = $offer['affiliate_url'] ?? ($offer['url'] ?? '#');
                $endDate      = $offer['end_date'] ?? '';
                $terms        = $offer['description'] ?? ($offer['terms'] ?? '');
            ?>
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="bg-promeLight text-promeBlue text-xs font-extrabold px-3 py-1 rounded-lg">
                                <?= $e($campaignName) ?>
                            </span>
                            <?php if ($couponCode !== ''): ?>
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-2 py-0.5 rounded">
                                    COUPON CODE
                                </span>
                            <?php else: ?>
                                <span class="bg-blue-50 text-blue-700 text-[11px] font-bold px-2 py-0.5 rounded">
                                    DEAL ACTIVATED
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 class="font-bold text-slate-900 text-base leading-snug mb-2">
                            <?= $e($offerTitle) ?>
                        </h3>

                        <?php if ($terms !== ''): ?>
                            <p class="text-xs text-slate-500 line-clamp-2 mb-4">
                                <?= $e(strip_tags((string) $terms)) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <?php if ($couponCode !== ''): ?>
                            <div class="flex items-center justify-between bg-slate-50 border border-dashed border-promeBlue rounded-xl px-3 py-2 mb-3">
                                <span class="font-mono font-extrabold text-sm text-promeDark tracking-wider">
                                    <?= $e($couponCode) ?>
                                </span>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText('<?= $e($couponCode) ?>'); this.innerText='Copied!'; setTimeout(()=>this.innerText='Copy', 2000);"
                                        class="text-xs font-bold text-promeBlue hover:text-promeDark">
                                    Copy
                                </button>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] text-slate-400">
                                <?= $endDate !== '' ? 'Valid till: ' . $e(substr((string) $endDate, 0, 10)) : 'Limited Time Offer' ?>
                            </span>
                            <a href="<?= $e($offerUrl) ?>" target="_blank" rel="nofollow sponsored noopener"
                               class="bg-promeBlue hover:bg-promeDark text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                                <?= $couponCode !== '' ? 'Copy & Shop' : 'Grab Deal' ?> <i class="fa-solid fa-chevron-right ml-1 text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Mandatory Amazon & Affiliate Disclosure -->
    <div class="mt-10 bg-slate-100 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 text-center">
        <strong>Affiliate Disclosure:</strong> As an Amazon Associate, PayProme earns from qualifying purchases. We also partner with leading brands via affiliate networks and may earn a small commission when you shop through our links at no extra cost to you.
    </div>
</section>