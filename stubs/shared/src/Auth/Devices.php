<?php

namespace App\Auth;

use Carbon\Carbon;
use Phaseolies\Support\Facades\Auth;

class Devices
{
    private const LIMIT = 20;

    private const BROWSERS = [
        'Edge' => '/Edg/',
        'Opera' => '/OPR|Opera/',
        'Firefox' => '/Firefox|FxiOS/',
        'Chrome' => '/Chrome|CriOS/',
        'Safari' => '/Safari/',
    ];

    private const PLATFORMS = [
        'iPhone' => '/iPhone/',
        'iPad' => '/iPad/',
        'Android' => '/Android/',
        'Windows' => '/Windows/',
        'macOS' => '/Macintosh/',
        'Linux' => '/Linux|X11/',
    ];

    /**
     * Get the devices where the user is logged in, this one first
     *
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public static function all(): array
    {
        $sessions = Auth::sessions();
        $others = array_values(array_filter($sessions, static fn (array $session): bool => !$session['is_current']));

        $items = array_map(
            static fn (array $session): array => self::describe($session['user_agent'], $session['ip_address'], (int) $session['last_activity']),
            array_slice($others, 0, self::LIMIT - 1),
        );

        return [
            'items' => [self::describe(request()->headers->get('User-Agent'), request()->ip()), ...$items],
            'total' => count($others) + 1,
        ];
    }

    /**
     * Describe a device from its user agent
     *
     * @param string|null $agent
     * @param string|null $ip
     * @param int|null $lastActivity
     * @return array{browser: string, platform: string, mobile: bool, ip: string, current: bool, seen: string}
     */
    public static function describe(?string $agent, ?string $ip, ?int $lastActivity = null): array
    {
        return [
            'browser' => self::match(self::BROWSERS, (string) $agent) ?? 'Unknown browser',
            'platform' => self::match(self::PLATFORMS, (string) $agent) ?? 'unknown system',
            'mobile' => (bool) preg_match('/iPhone|iPad|Android|Mobile/', (string) $agent),
            'ip' => $ip ?? 'Unknown address',
            'current' => $lastActivity === null,
            'seen' => $lastActivity === null ? 'Active now' : 'Active ' . Carbon::createFromTimestamp($lastActivity)->diffForHumans(),
        ];
    }

    /**
     * Get the first name whose pattern matches
     *
     * @param array<string, string> $patterns
     * @param string $agent
     * @return string|null
     */
    private static function match(array $patterns, string $agent): ?string
    {
        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $agent)) {
                return $name;
            }
        }

        return null;
    }
}
