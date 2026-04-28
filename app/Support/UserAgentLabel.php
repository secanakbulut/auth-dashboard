<?php

namespace App\Support;

class UserAgentLabel
{
    /**
     * Tiny UA sniffer. Not exhaustive on purpose, just enough to render
     * a friendly "Chrome on macOS" line on the dashboard. Falls back to
     * a truncated raw string when nothing matches.
     */
    public static function short(?string $ua): string
    {
        if ($ua === null || trim($ua) === '') {
            return 'unknown';
        }

        $browser = self::browser($ua);
        $os = self::os($ua);

        if ($browser && $os) {
            return $browser . ' on ' . $os;
        }
        if ($browser) {
            return $browser;
        }
        if ($os) {
            return $os;
        }

        return mb_strimwidth($ua, 0, 60, '...');
    }

    private static function browser(string $ua): ?string
    {
        // order matters, edge and opera both pretend to be chrome
        if (stripos($ua, 'Edg/') !== false) return 'Edge';
        if (stripos($ua, 'OPR/') !== false || stripos($ua, 'Opera') !== false) return 'Opera';
        if (stripos($ua, 'Firefox/') !== false) return 'Firefox';
        if (stripos($ua, 'Chrome/') !== false) return 'Chrome';
        if (stripos($ua, 'Safari/') !== false) return 'Safari';
        return null;
    }

    private static function os(string $ua): ?string
    {
        if (stripos($ua, 'Windows') !== false) return 'Windows';
        if (stripos($ua, 'Mac OS X') !== false || stripos($ua, 'Macintosh') !== false) return 'macOS';
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) return 'iOS';
        if (stripos($ua, 'Android') !== false) return 'Android';
        if (stripos($ua, 'Linux') !== false) return 'Linux';
        return null;
    }
}
