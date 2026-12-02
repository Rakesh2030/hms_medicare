<?php

namespace App\Support;

/**
 * Small helpers used by the public home page views.
 */
class HomePage
{
    /**
     * 'site/home/...' = uploaded from the admin panel (storage disk)
     * anything else    = a file inside /public (the template images)
     */
    public static function image(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, 'site/home/')) {
            return asset('storage/' . $path);
        }

        return asset($path);
    }

    /**
     * "+1 (555) 482-7390" -> "tel:+15554827390"
     */
    public static function tel(?string $phone): string
    {
        return 'tel:' . preg_replace('/[^\d+]/', '', (string) $phone);
    }

    /**
     * Returns a safe "bi bi-xxx" class string. Falls back if the icon name is invalid.
     */
    public static function icon(?string $icon, string $fallback = 'bi-circle'): string
    {
        $icon = trim((string) $icon);

        if (! preg_match('/^bi-[a-z0-9-]+$/', $icon)) {
            $icon = $fallback;
        }

        return 'bi ' . $icon;
    }
}
