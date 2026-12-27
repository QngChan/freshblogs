<?php

namespace App\Services;

/**
 * Uzun user-agent metnini "Chrome · Windows" gibi okunur bir ada çevirir.
 */
class DeviceName
{
    /** Sıra önemlidir: Edge ve Opera kendini Chrome, Chrome da kendini Safari olarak tanıtır. */
    private const BROWSERS = ['Edg' => 'Edge', 'OPR' => 'Opera', 'Firefox' => 'Firefox', 'Chrome' => 'Chrome', 'Safari' => 'Safari'];

    private const SYSTEMS = ['Windows' => 'Windows', 'Android' => 'Android', 'iPhone' => 'iPhone', 'iPad' => 'iPad', 'Mac OS' => 'macOS', 'Linux' => 'Linux'];

    public static function from(?string $userAgent): string
    {
        $names = array_filter([
            self::match($userAgent, self::BROWSERS),
            self::match($userAgent, self::SYSTEMS),
        ]);

        return $names === []
            ? (filled($userAgent) ? str($userAgent)->limit(60)->toString() : 'Bilinmeyen cihaz')
            : implode(' · ', $names);
    }

    /**
     * @param  array<string, string>  $names
     */
    private static function match(?string $userAgent, array $names): ?string
    {
        foreach ($names as $needle => $name) {
            if (str_contains((string) $userAgent, $needle)) {
                return $name;
            }
        }

        return null;
    }
}
