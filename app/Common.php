<?php

/**
 * Global Karma helper functions automatically loaded by CodeIgniter 4.
 */
if (!function_exists('karma_asset_url')) {
    function karma_asset_url(?string $path, string $fallback = 'images/puja_box.jpg'): string
    {
        $clean = trim((string)$path);
        if ($clean === '' || str_contains($clean, 'unsplash.com') || str_contains($clean, 'karma.local')) {
            return base_url($fallback);
        }
        if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://') || str_starts_with($clean, 'data:')) {
            return $clean;
        }
        return base_url(ltrim($clean, '/'));
    }
}
