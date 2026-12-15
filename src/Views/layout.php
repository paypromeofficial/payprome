<?php
$csrfToken = $_SESSION['csrf_token'] ?? '';
$e = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="cuelinks-verification" content="VERIFY-CL-TEAZTDUN">
	<meta name="mitgo-verification" content="bfaa992e-4d74-40df-a838-13e166436f0b" />
    <title><?= $e($title ?? 'PayProme - Bharat Connect Bill Payments') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        promeBlue: '#003B95',
                        promeDark: '#00245E',
                        promeCyan: '#00C2CB',
                        promeLight: '#F0F7FF'
                    }
                }
            }
        }
    </script>
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="apple-touch-icon" href="/favicon.svg">
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Top Security & Bharat Connect Bar -->
    <div class="bg-promeDark text-white text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span><i class="fa-solid fa-shield-halved text-promeCyan mr-1"></i> 256-Bit SSL Encrypted</span>
                <span class="hidden sm:inline"><i class="fa-solid fa-check-circle text-promeCyan mr-1"></i> Bharat Connect (BBPS) Enabled</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="mailto:payprome.official@gmail.com" class="hover:text-promeCyan transition">
                    <i class="fa-solid fa-envelope mr-1"></i> payprome.official@gmail.com
                </a>
                <a href="/contact#complaint" class="bg-promeCyan text-promeDark font-bold px-2.5 py-0.5 rounded text-[11px] hover:bg-white transition">
                    Track / Raise BBPS Complaint
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <img src="/assets/images/payprome-logo.png" alt="PayProme Logo" class="h-10 sm:h-11 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-8 font-semibold text-sm text-slate-700">
                <a href="/" class="hover:text-promeBlue transition">Recharge & Bills</a>
                <a href="/about" class="hover:text-promeBlue transition">About Us</a>
                <a href="/offers" class="hover:text-promeBlue transition">Offers &amp; Coupons</a>
                <a href="/refund-policy" class="hover:text-promeBlue transition">Refund Policy</a>
                <a href="/contact" class="hover:text-promeBlue transition">Contact & Support</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <span class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-promeLight text-promeBlue text-xs font-bold border border-blue-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Instant Bill Fetch
                </span>
                <a href="/#bill-desk" class="bg-promeBlue hover:bg-promeDark text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-900/15 transition">
                    Pay Now
                </a>

                <?php if (!empty($_SESSION['auth_user'])): ?>
                    <div class="inline-flex items-center gap-2 bg-promeLight border border-blue-200 px-3 py-1.5 rounded-xl text-xs font-bold text-promeBlue">
                        <span>+91-<?= $e((string)$_SESSION['auth_user']['mobile']) ?></span>
                        <?php if (($_SESSION['auth_user']['user_type'] ?? '') === 'prilixa_member'): ?>
                            <span class="bg-amber-600 text-white text-[10px] px-1.5 py-0.5 rounded">Prilixa Partner</span>
                        <?php endif; ?>
                        <a href="/logout" class="text-red-600 hover:underline ml-1">Logout</a>
						<?php if (($_SESSION['auth_user']['user_type'] ?? '') === 'admin'): ?>
    <a href="/admin" class="bg-promeBlue text-white text-[11px] px-2 py-0.5 rounded hover:bg-promeDark">Admin Panel</a>
<?php endif; ?>
                    </div>
                <?php else: ?>
                    <button type="button" onclick="openOtpModal()" class="bg-slate-900 hover:bg-promeDark text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                        Login / Register
                    </button>
                <?php endif; ?>
            </div>
       
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-14 pb-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-slate-800">
                <div class="col-span-1 md:col-span-1">
                    <div class="bg-white inline-block p-2.5 rounded-xl mb-4">
                        <img src="/assets/images/payprome-logo.png" alt="PayProme" class="h-8 w-auto">
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        PayProme is India's unified digital utility & Bharat Connect (BBPS) bill payment platform offering instant recharges, electricity, FASTag, gas, loan EMI, and insurance payments.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-4 text-sm uppercase tracking-wider">Popular Services</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="/#bill-desk" class="hover:text-promeCyan transition">Mobile Prepaid & Postpaid</a></li>
                        <li><a href="/#bill-desk" class="hover:text-promeCyan transition">Electricity & Water Bills</a></li>
                        <li><a href="/#bill-desk" class="hover:text-promeCyan transition">FASTag & NCMC Recharge</a></li>
                        <li><a href="/#bill-desk" class="hover:text-promeCyan transition">LPG Cylinder Booking</a></li>
                        <li><a href="/#bill-desk" class="hover:text-promeCyan transition">Credit Card & Loan EMI</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-4 text-sm uppercase tracking-wider">Company & Legal</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="/about" class="hover:text-promeCyan transition">About PayProme</a></li>
                        <li><a href="/terms" class="hover:text-promeCyan transition">Terms & Conditions</a></li>
                        <li><a href="/privacy" class="hover:text-promeCyan transition">Privacy Policy</a></li>
                        <li><a href="/refund-policy" class="hover:text-promeCyan transition">Refund & Cancellation Policy</a></li>
                        <li><a href="/contact" class="hover:text-promeCyan transition">Grievance Redressal</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-4 text-sm uppercase tracking-wider">24×7 Support Desk</h4>
                    <p class="text-sm text-slate-400 mb-3">Need help with a pending bill or refund?</p>
                    <p class="text-sm font-semibold text-white mb-2">
                        <i class="fa-solid fa-envelope text-promeCyan mr-2"></i> payprome.official@gmail.com
                    </p>
                    <div class="mt-4 inline-flex items-center gap-2 bg-slate-800 px-3.5 py-2 rounded-lg border border-slate-700">
                        <i class="fa-solid fa-building-columns text-promeCyan"></i>
                        <span class="text-xs font-semibold text-white">Powered by Bharat Connect</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>&copy; <?= date('Y') ?> PayProme (payprome.com). All Rights Reserved.</p>
                <p>Protected by PSR-7 Enterprise Security Architecture &bull; Zero Platform Fee on UPI</p>
            </div>
        </div>
    </footer>
	<script type='text/javascript'>
      var cId = '341585';

      (function(d, t) {
        var s = document.createElement('script');
        s.type = 'text/javascript';
        s.async = true;
        s.src = (document.location.protocol == 'https:' ? 'https://cdn0.cuelinks.com/js/' : 'http://cdn0.cuelinks.com/js/')  + 'cuelinksv2.js';
        document.getElementsByTagName('body')[0].appendChild(s);
      }());
</script>
            <!-- Unified Mobile OTP Login & Register Modal -->
    <div id="otpAuthModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:9999; align-items:center; justify-content:center; padding:16px;">
        <div style="background:#FFFFFF; width:100%; max-width:400px; border-radius:14px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2); position:relative;">
            <button type="button" onclick="closeOtpModal()" style="position:absolute; top:14px; right:16px; background:none; border:none; font-size:22px; color:#64748B; cursor:pointer;">&times;</button>
            
            <div style="margin-bottom:16px;">
                <span style="background:#EFF6FF; color:#003B95; font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px; text-transform:uppercase;">Instant Mobile Verification</span>
                <h3 style="margin:10px 0 4px; color:#0F172A; font-size:20px; font-weight:700;">Login or Register on PayProme</h3>
                <p style="margin:0; color:#64748B; font-size:13px;">Enter your 10-digit mobile number. New users are registered automatically; Prilixa members get instant commission benefits.</p>
            </div>

            <div id="otpAlertBox" style="display:none; padding:10px 12px; border-radius:8px; font-size:13px; margin-bottom:14px;"></div>

            <!-- Step 1: Mobile Input -->
            <div id="otpStep1">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:6px;">MOBILE NUMBER</label>
                <div style="display:flex; border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; margin-bottom:14px;">
                    <span style="background:#F8FAFC; padding:11px 12px; font-weight:600; color:#334155; border-right:1px solid #CBD5E1;">+91</span>
                    <input type="tel" id="authMobileInput" maxlength="10" placeholder="Enter 10-digit Mobile Number" style="flex:1; border:none; padding:11px 12px; font-size:15px; outline:none;">
                </div>
                <button type="button" id="sendOtpBtn" onclick="handleSendOtp()" style="width:100%; background:#003B95; color:#FFFFFF; border:none; padding:12px; border-radius:8px; font-weight:600; font-size:15px; cursor:pointer;">
                    Get OTP &rarr;
                </button>
            </div>

            <!-- Step 2: 6-Digit OTP Input -->
            <div id="otpStep2" style="display:none;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:6px;">ENTER 6-DIGIT OTP</label>
                <input type="text" id="authOtpInput" maxlength="6" placeholder="123456" style="width:100%; box-sizing:border-box; border:1px solid #CBD5E1; border-radius:8px; padding:11px 12px; font-size:18px; letter-spacing:6px; text-align:center; font-weight:700; margin-bottom:14px; outline:none;">
                <button type="button" id="verifyOtpBtn" onclick="handleVerifyOtp()" style="width:100%; background:#0D9488; color:#FFFFFF; border:none; padding:12px; border-radius:8px; font-weight:600; font-size:15px; cursor:pointer;">
                    Verify & Continue
                </button>
                <button type="button" onclick="resetOtpSteps()" style="width:100%; background:none; border:none; color:#003B95; font-size:13px; margin-top:10px; cursor:pointer;">
                    &larr; Change Mobile Number
                </button>
            </div>
        </div>
    </div>

    <script>
    const csrfToken = "<?= $e($csrfToken) ?>";

    function openOtpModal() {
        document.getElementById('otpAuthModal').style.display = 'flex';
        resetOtpSteps();
    }
    function closeOtpModal() {
        document.getElementById('otpAuthModal').style.display = 'none';
    }
    function resetOtpSteps() {
        document.getElementById('otpStep1').style.display = 'block';
        document.getElementById('otpStep2').style.display = 'none';
        document.getElementById('otpAlertBox').style.display = 'none';
    }
    function showOtpAlert(msg, isError) {
        const box = document.getElementById('otpAlertBox');
        box.style.display = 'block';
        box.style.background = isError ? '#FEF2F2' : '#ECFDF5';
        box.style.color = isError ? '#B91C1C' : '#047857';
        box.style.border = isError ? '1px solid #FECACA' : '1px solid #A7F3D0';
        box.textContent = msg;
    }

    async function handleSendOtp() {
        const mobile = document.getElementById('authMobileInput').value.trim();
        const btn = document.getElementById('sendOtpBtn');
        btn.disabled = true; btn.textContent = 'Sending OTP...';

        try {
            const res = await fetch('/api/auth/send-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({ mobile })
            });
            const data = await res.json();
            if (data.status === 'success') {
                showOtpAlert(data.message, false);
                document.getElementById('otpStep1').style.display = 'none';
                document.getElementById('otpStep2').style.display = 'block';
                document.getElementById('authOtpInput').focus();
            } else {
                showOtpAlert(data.message || 'Failed to send OTP.', true);
            }
        } catch (e) {
            showOtpAlert('Network error. Please try again.', true);
        } finally {
            btn.disabled = false; btn.textContent = 'Get OTP \u2192';
        }
    }

    async function handleVerifyOtp() {
        const mobile = document.getElementById('authMobileInput').value.trim();
        const otp = document.getElementById('authOtpInput').value.trim();
        const btn = document.getElementById('verifyOtpBtn');
        btn.disabled = true; btn.textContent = 'Verifying...';

        try {
            const res = await fetch('/api/auth/verify-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({ mobile, otp })
            });
            const data = await res.json();
            if (data.status === 'success') {
                showOtpAlert(data.message, false);
                setTimeout(() => window.location.reload(), 900);
            } else {
                showOtpAlert(data.message || 'Verification failed.', true);
            }
        } catch (e) {
            showOtpAlert('Network error. Please try again.', true);
        } finally {
            btn.disabled = false; btn.textContent = 'Verify & Continue';
        }
    }
    </script>
</body>
</html>
