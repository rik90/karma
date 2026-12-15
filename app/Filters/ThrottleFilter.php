<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ThrottleFilter implements FilterInterface
{
    private static ?array $requestPolicy = null;

    public function before(RequestInterface $request, $arguments = null)
    {
        $method = strtoupper($request->getMethod());
        if ($method === 'OPTIONS') {
            return;
        }

        $path   = $this->normalizePath($request);
        $policy = $this->resolvePolicy($method, $path);
        if ($policy === null) {
            self::$requestPolicy = null;
            return;
        }

        self::$requestPolicy = $policy;

        $ip        = $this->resolveClientIp($request);
        $bucketKey = md5($ip . '|' . $policy['bucket']);
        $throttler = Services::throttler();

        if (! $throttler->check($bucketKey, $policy['limit'], $policy['window'])) {
            $retryAfter = max(1, (int) $throttler->getTokenTime());
            $response   = service('response');
            $response->setHeader('Retry-After', (string) $retryAfter);
            $response->setHeader('X-RateLimit-Limit', (string) $policy['limit']);
            $response->setHeader('X-RateLimit-Policy', "{$policy['limit']};w={$policy['window']}");
            $response->setHeader('Access-Control-Allow-Origin', '*');

            if (str_starts_with($path, 'api/')) {
                return $response->setJSON([
                    'success'     => false,
                    'message'     => 'Too many requests. Please wait a moment before trying again.',
                    'retry_after' => $retryAfter,
                ])->setStatusCode(429);
            }

            return $response
                ->setStatusCode(429)
                ->setBody("Too many login attempts. Please wait {$retryAfter} seconds and try again.");
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if (self::$requestPolicy !== null) {
            $response->setHeader('X-RateLimit-Limit', (string) self::$requestPolicy['limit']);
            $response->setHeader(
                'X-RateLimit-Policy',
                self::$requestPolicy['limit'] . ';w=' . self::$requestPolicy['window']
            );
        }
    }

    private function normalizePath(RequestInterface $request): string
    {
        $path = trim(strtolower($request->getUri()->getPath()), '/');
        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }
        if (str_starts_with($path, 'index.php/')) {
            $path = substr($path, 10);
        }
        return $path;
    }

    private function resolveClientIp(RequestInterface $request): string
    {
        foreach (['CF-Connecting-IP', 'X-Forwarded-For'] as $header) {
            $raw = trim($request->getHeaderLine($header));
            if ($raw !== '') {
                $candidate = trim(explode(',', $raw)[0]);
                if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                    return $candidate;
                }
            }
        }

        $ip = $request->getIPAddress();
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
    }

    /**
     * Tiered per-IP rate limiting (sliding token bucket):
     * - auth   (8 / 60s):  admin login, admin JWT login, customer OTP endpoints
     * - strict (15 / 60s): guest order creation, custom list uploads, referral/coupon validation
     * - admin  (180 / 60s): authenticated admin panel API calls
     * - api    (90 / 60s): public catalog, utilities, pages, i18n
     */
    private function resolvePolicy(string $method, string $path): ?array
    {
        // Only rate-limit POST form submissions on web /admin/login; GET login page stays normal
        if ($path === 'admin/login') {
            return $method === 'POST'
                ? ['bucket' => 'auth', 'limit' => 8, 'window' => 60]
                : null;
        }

        if (! str_starts_with($path, 'api/')) {
            return null;
        }

        if ($method === 'POST' && in_array($path, [
            'api/v1/admin/auth/login',
            'api/v1/auth/send-otp',
            'api/v1/auth/verify-otp',
        ], true)) {
            return ['bucket' => 'auth', 'limit' => 8, 'window' => 60];
        }

        if ($method === 'POST' && (
            in_array($path, [
                'api/v1/orders',
                'api/v1/orders/quote-summary',
                'api/v1/custom-lists',
                'api/v1/coupons/validate',
                'api/v1/referral-codes/validate',
            ], true)
            || preg_match('#^api/v1/custom-lists/\d+/approve-quote$#', $path) === 1
        )) {
            return ['bucket' => 'strict', 'limit' => 15, 'window' => 60];
        }

        if (str_starts_with($path, 'api/v1/admin')) {
            return ['bucket' => 'admin', 'limit' => 180, 'window' => 60];
        }

        return ['bucket' => 'api', 'limit' => 90, 'window' => 60];
    }
}
