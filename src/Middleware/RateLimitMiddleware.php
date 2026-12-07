<?php
declare(strict_types=1);

namespace PayProme\Middleware;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class RateLimitMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $serverParams = $request->getServerParams();
        $forwardedFor = $serverParams['HTTP_X_FORWARDED_FOR'] ?? '';
        $ip = $forwardedFor !== ''
            ? trim(explode(',', $forwardedFor)[0])
            : ($serverParams['REMOTE_ADDR'] ?? '0.0.0.0');

        $hash = hash('sha256', $ip);
        $file = sys_get_temp_dir() . '/payprome_rl_' . $hash . '.json';

        $limit = 60;
        $window = 60;
        $now = time();

        $data = ['count' => 0, 'start' => $now];
        if (file_exists($file)) {
            $decoded = json_decode((string)file_get_contents($file), true);
            if (is_array($decoded) && ($now - ($decoded['start'] ?? 0)) < $window) {
                $data = $decoded;
            }
        }

        $data['count']++;
        @file_put_contents($file, json_encode($data), LOCK_EX);

        if ($data['count'] > $limit) {
            return new Response(429, ['Retry-After' => '60'], 'Too Many Requests. Please try again after 1 minute.');
        }

        return $handler->handle($request);
    }
}