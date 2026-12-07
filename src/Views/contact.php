<?php
$e = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div id="complaint" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Info Panel -->
        <div class="lg:col-span-5 bg-promeBlue text-white rounded-2xl p-8 flex flex-col justify-between shadow-lg">
            <div class="space-y-4">
                <span class="px-3 py-1 bg-white/15 text-promeCyan text-xs font-bold rounded-full">24×7 Customer Care</span>
                <h1 class="text-3xl font-extrabold">Contact & BBPS Dispute Desk</h1>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Have a question about a utility bill payment, failed recharge, or B2B partnership? Send us a message and our support team will respond promptly.
                </p>

                <div class="pt-4 space-y-4 text-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-promeCyan">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <div class="text-xs text-blue-200">Official Support Email</div>
                            <div class="font-bold">payprome.official@gmail.com</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-promeCyan">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                        <div>
                            <div class="text-xs text-blue-200">Official Portal</div>
                            <div class="font-bold">www.payprome.com</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-white/15 text-xs text-blue-200">
                <i class="fa-solid fa-lock text-promeCyan mr-1"></i> Protected by CSRF Token Validation & Anti-Spam Filtering.
            </div>
        </div>

        <!-- Right Contact Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl p-8 border border-slate-200 shadow-sm">
            <?php if (!empty($alert)): ?>
                <div class="mb-6 p-4 rounded-xl text-sm font-semibold <?= $alertType === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-800 border border-red-200' ?>">
                    <?= $e($alert) ?>
                </div>
            <?php endif; ?>

            <form action="/contact" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
                <!-- Honeypot Anti-Bot Field -->
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Name *</label>
                        <input type="text" name="name" required maxlength="80" placeholder="Enter your name"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-promeBlue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Address *</label>
                        <input type="email" name="email" required maxlength="120" placeholder="you@example.com"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-promeBlue outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Mobile Number</label>
                        <input type="tel" name="phone" maxlength="15" placeholder="+91 98XXXXXXXX"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-promeBlue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">BBPS Transaction ID (Optional)</label>
                        <input type="text" name="txn_id" maxlength="40" placeholder="e.g. PP98234120"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-promeBlue outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Query / Complaint Type</label>
                    <select name="subject" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-promeBlue outline-none">
                        <option value="Bill Payment / Recharge Issue">Bill Payment / Recharge Issue</option>
                        <option value="Refund Status Inquiry">Refund Status Inquiry</option>
                        <option value="BBPS Transaction Dispute">BBPS Transaction Dispute</option>
                        <option value="Business / API Partnership">Business / API Partnership</option>
                        <option value="General Feedback">General Feedback</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Message *</label>
                    <textarea name="message" rows="4" required maxlength="2000" placeholder="Describe your query or transaction issue in detail..."
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-promeBlue outline-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-promeBlue hover:bg-promeDark text-white font-extrabold py-3.5 px-6 rounded-xl shadow-md transition">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Send Message to Support
                </button>
            </form>
        </div>
    </div>
</div>