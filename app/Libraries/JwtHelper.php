<?php

namespace App\Libraries;

/**
 * Lightweight, zero-dependency JWT (JSON Web Token) Helper
 * Implements HMAC-SHA256 (HS256) signature verification and generation.
 */
class JwtHelper
{
    private static function getSecret(): string
    {
        $secret = env('JWT_SECRET', 'karma_secret_puja_jwt_token_2026_super_secure_key_123456');
        return $secret;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Generate a signed JWT token
     */
    public static function generate(array $payload, int $ttlSeconds = 86400): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $now = time();
        $payload['iat'] = $now;
        $payload['exp'] = $now + $ttlSeconds;

        $encodedHeader  = self::base64UrlEncode(json_encode($header));
        $encodedPayload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', "$encodedHeader.$encodedPayload", self::getSecret(), true);
        $encodedSignature = self::base64UrlEncode($signature);

        return "$encodedHeader.$encodedPayload.$encodedSignature";
    }

    /**
     * Validate and decode a signed JWT token
     * Returns decoded array if valid, or null if invalid/expired.
     */
    public static function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        list($encodedHeader, $encodedPayload, $encodedSignature) = $parts;

        // Verify signature
        $expectedSignature = self::base64UrlEncode(
            hash_hmac('sha256', "$encodedHeader.$encodedPayload", self::getSecret(), true)
        );

        if (!hash_equals($expectedSignature, $encodedSignature)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($encodedPayload), true);
        if (!$payload || !isset($payload['exp'])) {
            return null;
        }

        // Verify expiration
        if (time() > $payload['exp']) {
            return null; // Expired
        }

        return $payload;
    }
}
