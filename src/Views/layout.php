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
				<a href="/offers" class="hover:text-promeBlue transition flex items-center gap-1">
    Offers &amp; Coupons <span class="bg-promeCyan text-promeDark text-[10px] font-extrabold px-1.5 py-0.5 rounded">NEW</span>
</a>
                <a href="/refund-policy" class="hover:text-promeBlue transition">Refund Policy</a>
                <a href="/contact" class="hover:text-promeBlue transition">Contact & Support</a>
				
            </nav>

            <div class="flex items-center gap-3">
                <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-promeLight text-promeBlue text-xs font-bold border border-blue-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Instant Bill Fetch
                </span>
                <a href="/#bill-desk" class="bg-promeBlue hover:bg-promeDark text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md shadow-blue-900/15 transition">
                    Pay Now
                </a>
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
            
</body>
</html>