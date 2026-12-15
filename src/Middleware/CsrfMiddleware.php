<?php
declare(strict_types=1);

namespace PayProme\Middleware;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class CsrfMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_secure'   => true,
                'cookie_samesite' => 'Strict',
                'use_strict_mode' => true,
            ]);
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $method = strtoupper($request->getMethod());
		if ($request->getUri()->getPath() === '/api/prilixa/sync-user') {
            return $handler->handle($request);
        }
        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            $parsedBody = (array)$request->getParsedBody();
            $submittedToken = (string)($parsedBody['csrf_token'] ?? $request->getHeaderLine('X-CSRF-Token'));

            if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
                if (str_contains($request->getHeaderLine('Accept'), 'application/json') || str_contains($request->getHeaderLine('Content-Type'), 'application/json')) {
                    return new Response(
                        403,
                        ['Content-Type' => 'application/json; charset=UTF-8'],
                        (string)json_encode(['status' => 'error', 'message' => 'Session expired. Please refresh the page and try again.'])
                    );
                }
                return new Response(403, ['Content-Type' => 'text/plain'], '403 Forbidden: Invalid Security Token.');
            }
        }

        return $handler->handle($request);
    }
}