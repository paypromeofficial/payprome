<?php
declare(strict_types=1);

namespace PayProme\Controllers;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class HomeController
{
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $categories = [
            ['id' => 'mobile', 'name' => 'Mobile Prepaid', 'icon' => 'fa-mobile-screen-button', 'label' => 'Mobile Number', 'placeholder' => 'Enter 10-digit Mobile Number', 'billers' => ['Jio Prepaid', 'Airtel Prepaid', 'Vi Prepaid', 'BSNL Prepaid']],
            ['id' => 'electricity', 'name' => 'Electricity', 'icon' => 'fa-bolt', 'label' => 'Consumer / K Number', 'placeholder' => 'Enter 12-digit Consumer Number', 'billers' => ['JVVNL (Jaipur)', 'AVVNL (Ajmer)', 'JdVVNL (Jodhpur)', 'Tata Power', 'Adani Electricity', 'BSES Rajdhani', 'UPPCL']],
            ['id' => 'dth', 'name' => 'DTH Recharge', 'icon' => 'fa-satellite-dish', 'label' => 'Subscriber ID', 'placeholder' => 'Enter DTH Subscriber / VC Number', 'billers' => ['Tata Play', 'Airtel Digital TV', 'Dish TV', 'Sun Direct', 'd2h']],
            ['id' => 'fastag', 'name' => 'FASTag', 'icon' => 'fa-car', 'label' => 'Vehicle Registration No.', 'placeholder' => 'e.g. RJ31CA1234', 'billers' => ['ICICI FASTag', 'SBI FASTag', 'HDFC FASTag', 'Paytm FASTag', 'IDFC First FASTag', 'Axis FASTag']],
            ['id' => 'lpg', 'name' => 'LPG Cylinder', 'icon' => 'fa-fire-flame-simple', 'label' => 'Registered Mobile / LPG ID', 'placeholder' => 'Enter 10-digit Mobile or 17-digit LPG ID', 'billers' => ['Indane Gas (IOCL)', 'Bharat Gas (BPCL)', 'HP Gas (HPCL)']],
            ['id' => 'water', 'name' => 'Water Bill', 'icon' => 'fa-droplet', 'label' => 'K Number / Account ID', 'placeholder' => 'Enter Water Connection ID', 'billers' => ['PHED Rajasthan', 'Delhi Jal Board', 'MCGM Mumbai', 'BWSSB Bangalore']],
            ['id' => 'gas', 'name' => 'Piped Gas (PNG)', 'icon' => 'fa-burn', 'label' => 'Customer ID / BP Number', 'placeholder' => 'Enter BP Number', 'billers' => ['Adani Total Gas', 'Indraprastha Gas (IGL)', 'Mahanagar Gas (MGL)', 'GAIL Gas']],
            ['id' => 'postpaid', 'name' => 'Mobile Postpaid', 'icon' => 'fa-sim-card', 'label' => 'Postpaid Number', 'placeholder' => 'Enter 10-digit Postpaid Number', 'billers' => ['Jio Postpaid', 'Airtel Postpaid', 'Vi Postpaid', 'BSNL Postpaid']],
            ['id' => 'broadband', 'name' => 'Broadband & Landline', 'icon' => 'fa-wifi', 'label' => 'Landline / Account No.', 'placeholder' => 'Enter Number with STD Code', 'billers' => ['JioFiber', 'Airtel Xstream Fiber', 'BSNL Bharat Fiber', 'ACT Fibernet']],
            ['id' => 'loan', 'name' => 'Loan EMI', 'icon' => 'fa-hand-holding-dollar', 'label' => 'Loan Account Number', 'placeholder' => 'Enter Loan / LAN Number', 'billers' => ['Bajaj Finance', 'HDFC Bank Loans', 'SBI Loan', 'IDFC First Bank', 'Muthoot Finance', 'L&T Finance']],
            ['id' => 'creditcard', 'name' => 'Credit Card Bill', 'icon' => 'fa-credit-card', 'label' => 'Card Number & Mobile', 'placeholder' => 'Enter Last 4 Digits / Card Ref', 'billers' => ['SBI Card', 'HDFC Bank Credit Card', 'ICICI Bank Credit Card', 'Axis Bank Credit Card', 'Kotak Credit Card']],
            ['id' => 'insurance', 'name' => 'Insurance Premium', 'icon' => 'fa-shield-halved', 'label' => 'Policy Number', 'placeholder' => 'Enter Insurance Policy Number', 'billers' => ['LIC of India', 'SBI Life Insurance', 'HDFC Life', 'ICICI Prudential', 'Star Health Insurance']],
            ['id' => 'echallan', 'name' => 'Traffic e-Challan', 'icon' => 'fa-traffic-light', 'label' => 'Challan / Vehicle No.', 'placeholder' => 'Enter Challan Number', 'billers' => ['Parivahan Traffic Challan', 'Rajasthan Traffic Police', 'Delhi Traffic Police']],
            ['id' => 'municipal', 'name' => 'Municipal Tax', 'icon' => 'fa-city', 'label' => 'Property / UD Tax ID', 'placeholder' => 'Enter Property Tax ID', 'billers' => ['Jaipur Nagar Nigam', 'MCD Delhi', 'BMC Mumbai', 'Local Self Govt Rajasthan']],
            ['id' => 'ncmc', 'name' => 'NCMC / Metro Card', 'icon' => 'fa-train-subway', 'label' => 'Card Serial Number', 'placeholder' => 'Enter NCMC Card Number', 'billers' => ['Airtel NCMC', 'SBI NCMC', 'Delhi Metro', 'Jaipur Metro']],
            ['id' => 'ev', 'name' => 'EV Recharge', 'icon' => 'fa-charging-station', 'label' => 'EV Wallet / User ID', 'placeholder' => 'Enter Registered Mobile / Wallet ID', 'billers' => ['Tata Power EZ Charge', 'Statiq EV', 'Jio-bp pulse']],
        ];

        $html = $this->render('home', [
            'title' => 'PayProme — Fast & Secure Bharat Connect (BBPS) Recharge & Bill Payments',
            'categories' => $categories,
        ]);

        return new Response(200, ['Content-Type' => 'text/html; charset=UTF-8'], $html);
    }

    private function render(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require dirname(__DIR__) . "/Views/{$view}.php";
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__) . '/Views/layout.php';
        return (string)ob_get_clean();
    }
}