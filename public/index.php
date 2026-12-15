<?php
declare(strict_types=1);

use Dotenv\Dotenv;
use League\Route\Router;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use PayProme\Controllers\AdminController;
use PayProme\Controllers\AuthController;

use PayProme\Controllers\ContactController;
use PayProme\Controllers\HomeController;
use PayProme\Controllers\PageController;
use PayProme\Middleware\CsrfMiddleware;
use PayProme\Middleware\RateLimitMiddleware;
use PayProme\Middleware\SecurityHeadersMiddleware;
use PayProme\Controllers\OfferController;

require dirname(__DIR__) . '/vendor/autoload.php';

// Load Environment Variables
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

// Disable error display in production
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Initialize PSR-7 Factories & ServerRequest
$psr17Factory = new Psr17Factory();
$creator = new ServerRequestCreator(
    $psr17Factory,
    $psr17Factory,
    $psr17Factory,
    $psr17Factory
);
$request = $creator->fromGlobals();

// Configure Router & Global Security Middlewares
$router = new Router();
$router->middleware(new SecurityHeadersMiddleware());
$router->middleware(new RateLimitMiddleware());
$router->middleware(new CsrfMiddleware());

// Define Routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [PageController::class, 'about']);
$router->get('/terms', [PageController::class, 'terms']);
$router->get('/privacy', [PageController::class, 'privacy']);
$router->get('/refund-policy', [PageController::class, 'refund']);
$router->get('/contact', [ContactController::class, 'showForm']);
$router->get('/offers', [OfferController::class, 'index']);
$router->post('/contact', [ContactController::class, 'submitForm']);
$router->post('/api/auth/send-otp', [AuthController::class, 'sendOtp']);
$router->post('/api/auth/verify-otp', [AuthController::class, 'verifyOtp']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->post('/admin/sync-prilixa', [AdminController::class, 'syncPrilixaMember']);
$router->post('/admin/toggle-status', [AdminController::class, 'toggleUserStatus']);
$router->post('/api/prilixa/sync-user', [AdminController::class, 'apiSyncFromPrilixa']);

// Dispatch Request
try {
    $response = $router->dispatch($request);
} catch (\Throwable $e) {
    error_log($e->getMessage());
    $response = $psr17Factory->createResponse(404);
    $response->getBody()->write('<h1>404 - Page Not Found</h1><p><a href="/">Return to PayProme Home</a></p>');
}

// Emit PSR-7 Response
http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header(sprintf('%s: %s', $name, $value), false);
    }
}
echo $response->getBody();