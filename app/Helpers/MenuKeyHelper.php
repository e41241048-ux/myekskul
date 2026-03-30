<?php

namespace App\Helpers;

class MenuKeyHelper
{
    /**
     * Normalize a provided menu key or derive one from a display name.
     * If the input already looks like a key (contains a dot or only URL-safe chars), return normalized.
     */
    public static function normalize(string $input): string
    {
        $s = trim((string) $input);
        if ($s === '') {
            return '';
        }

        // If already contains a dot or slash or only letters/numbers/._-, treat as key and sanitize
        if (preg_match('/[\.\/]/', $s) || preg_match('/^[a-z0-9_\-\.]+$/i', $s)) {
            $normalized = strtolower($s);
            $normalized = preg_replace('/[^a-z0-9_\-\.]/', '', $normalized);
            return $normalized;
        }

        // Otherwise derive from a human-friendly name: remove non-alnum/spaces, replace spaces with dots
        $clean = preg_replace('/[^A-Za-z0-9 ]/', '', $s);
        $clean = trim(preg_replace('/\s+/', ' ', $clean));
        $key = strtolower(str_replace(' ', '.', $clean));
        return $key;
    }
}
