<?php
$e = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Quick Tab Navigation -->
    <div class="flex flex-wrap gap-2 mb-8 border-b border-slate-200 pb-4">
        <a href="/about" class="px-4 py-2 rounded-lg text-sm font-bold <?= $section === 'about' ? 'bg-promeBlue text-white' : 'bg-white text-slate-700 border' ?>">About Us</a>
        <a href="/terms" class="px-4 py-2 rounded-lg text-sm font-bold <?= $section === 'terms' ? 'bg-promeBlue text-white' : 'bg-white text-slate-700 border' ?>">Terms & Conditions</a>
        <a href="/privacy" class="px-4 py-2 rounded-lg text-sm font-bold <?= $section === 'privacy' ? 'bg-promeBlue text-white' : 'bg-white text-slate-700 border' ?>">Privacy Policy</a>
        <a href="/refund-policy" class="px-4 py-2 rounded-lg text-sm font-bold <?= $section === 'refund' ? 'bg-promeBlue text-white' : 'bg-white text-slate-700 border' ?>">Refund Policy</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 sm:p-10 space-y-6 text-slate-700 leading-relaxed">
        <?php if ($section === 'about'): ?>
            <h1 class="text-3xl font-extrabold text-promeBlue">About PayProme</h1>
            <p><strong>PayProme (payprome.com)</strong> is a digital utility and bill payment platform engineered to simplify recurring household and business payments across India through the <strong>Bharat Connect (BBPS)</strong> ecosystem.</p>
            <p>From instant prepaid mobile and DTH recharges to electricity, piped gas, water, FASTag, municipal taxes, insurance premiums, credit card bills, and loan EMI repayments, PayProme brings 25+ essential categories onto a single, secure interface.</p>
            <h2 class="text-xl font-bold text-slate-900 pt-2">Our Core Commitments</h2>
            <ul class="list-disc pl-6 space-y-2">
                <li><strong>Instant Bill Fetch & Settlement:</strong> Real-time bill validation before payment so you never overpay or miss a due date.</li>
                <li><strong>Enterprise-Grade Security:</strong> Built on modern PSR-7 architecture with end-to-end TLS encryption and strict anti-fraud controls.</li>
                <li><strong>Transparent Grievance Redressal:</strong> Every transaction carries a unique Bharat Connect Reference ID for instant status tracking and dispute resolution.</li>
            </ul>

        <?php elseif ($section === 'terms'): ?>
            <h1 class="text-3xl font-extrabold text-promeBlue">Terms & Conditions</h1>
            <p class="text-xs text-slate-500">Last Updated: <?= date('F Y') ?></p>
            <p>Welcome to <strong>PayProme (payprome.com)</strong>. By accessing or using our website and bill payment services, you agree to comply with and be bound by the following terms:</p>
            <h2 class="text-lg font-bold text-slate-900">1. Role of PayProme</h2>
            <p>PayProme acts as a digital facilitation platform enabling customers to pay utility bills and perform recharges via authorized Bharat Connect (BBPS) Operating Units and RBI-regulated payment gateways.</p>
            <h2 class="text-lg font-bold text-slate-900">2. User Responsibility & Accuracy</h2>
            <p>Users must verify the Consumer Number, Mobile Number, Vehicle Registration, or Account ID along with the fetched biller name before authorizing payment. PayProme is not responsible for funds transferred to an incorrect consumer number entered by the user.</p>
            <h2 class="text-lg font-bold text-slate-900">3. Biller Settlement Timelines</h2>
            <p>While most recharges and BBPS payments reflect immediately, certain utility boards or loan billers may take up to 24–48 working hours to update their internal ledgers.</p>

        <?php elseif ($section === 'privacy'): ?>
            <h1 class="text-3xl font-extrabold text-promeBlue">Privacy Policy</h1>
            <p>At <strong>PayProme</strong>, safeguarding your financial and personal information is our highest priority.</p>
            <h2 class="text-lg font-bold text-slate-900">1. Information We Collect</h2>
            <p>We collect only the minimum information required to process your bill fetch and payment request—such as your mobile number, email address (for digital receipts), and biller consumer ID. We <strong>never</strong> store your UPI PIN, net banking passwords, or full card CVV details.</p>
            <h2 class="text-lg font-bold text-slate-900">2. Data Security</h2>
            <p>All data transmitted between your browser and PayProme servers is protected using 256-bit HTTPS/TLS encryption, strict Content Security Policy (CSP) headers, and isolated server environments.</p>

        <?php elseif ($section === 'refund'): ?>
            <h1 class="text-3xl font-extrabold text-promeBlue">Refund & Cancellation Policy</h1>
            <p>All successful mobile recharges and utility bill payments processed through Bharat Connect (BBPS) are final and cannot be cancelled once settled with the respective biller.</p>
            <h2 class="text-lg font-bold text-slate-900">1. Failed Transactions (Amount Debited)</h2>
            <p>If your bank account or UPI is debited during a transaction that fails or times out at the biller end, the deducted amount is automatically refunded to your original payment source within <strong>5 to 7 working days</strong>.</p>
            <h2 class="text-lg font-bold text-slate-900">2. Raising a Refund / Dispute Request</h2>
            <p>If a refund is not credited within 7 working days, please share your Transaction ID and BBPS Reference Number via our <a href="/contact" class="text-promeBlue font-bold underline">Contact & Complaint Desk</a> or email <strong>payprome.official@gmail.com</strong>.</p>
        <?php endif; ?>
    </div>
</div>