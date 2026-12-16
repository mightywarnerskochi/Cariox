<?php

namespace App\Services;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Strike counting and temporary IP bans shared by the firewall and spam guard.
 */
class Firewall
{
    protected function cache(): Repository
    {
        return Cache::store(config('security.firewall.cache_store', 'file'));
    }

    public function isWhitelisted(?string $ip): bool
    {
        return $ip !== null && in_array($ip, config('security.firewall.whitelist', []), true);
    }

    public function isBanned(?string $ip): bool
    {
        if ($ip === null || $this->isWhitelisted($ip)) {
            return false;
        }

        return in_array($ip, config('security.firewall.blacklist', []), true)
            || $this->cache()->has($this->banKey($ip));
    }

    /**
     * Record misbehaviour; enough strikes inside the window bans the IP.
     */
    public function strike(?string $ip, string $reason, array $context = []): void
    {
        if ($ip === null || $this->isWhitelisted($ip)) {
            return;
        }

        $key = 'fw:strikes:' . $ip;
        $window = now()->addMinutes(config('security.firewall.strike_window_minutes', 10));
        $this->cache()->add($key, 0, $window);
        $strikes = (int) $this->cache()->increment($key);

        $this->log('strike', $ip, $reason, $context + ['strikes' => $strikes]);

        if ($strikes >= config('security.firewall.strikes_to_ban', 5)) {
            $this->ban($ip, 'too many strikes (last: ' . $reason . ')');
        }
    }

    public function ban(string $ip, string $reason, ?int $minutes = null): void
    {
        if ($this->isWhitelisted($ip)) {
            return;
        }

        $minutes ??= config('security.firewall.ban_minutes', 1440);
        $until = now()->addMinutes($minutes);

        $this->cache()->put($this->banKey($ip), ['reason' => $reason, 'until' => $until->toIso8601String()], $until);
        $this->cache()->forget('fw:strikes:' . $ip);

        // Keep an index so bans can be listed and removed from the command line.
        $index = array_filter(
            $this->cache()->get('fw:ban-index', []),
            fn ($entry) => now()->lt($entry['until'])
        );
        $index[$ip] = ['reason' => $reason, 'until' => $until->toIso8601String()];
        $this->cache()->forever('fw:ban-index', $index);

        $this->log('ban', $ip, $reason, ['minutes' => $minutes]);
    }

    public function unban(string $ip): bool
    {
        $wasBanned = $this->cache()->has($this->banKey($ip));

        $this->cache()->forget($this->banKey($ip));
        $this->cache()->forget('fw:strikes:' . $ip);

        $index = $this->cache()->get('fw:ban-index', []);
        unset($index[$ip]);
        $this->cache()->forever('fw:ban-index', $index);

        return $wasBanned;
    }

    /**
     * Active bans, keyed by IP.
     */
    public function bans(): array
    {
        return array_filter(
            $this->cache()->get('fw:ban-index', []),
            fn ($entry, $ip) => now()->lt($entry['until']) && $this->cache()->has($this->banKey($ip)),
            ARRAY_FILTER_USE_BOTH
        );
    }

    public function log(string $event, ?string $ip, string $reason, array $context = []): void
    {
        $request = request();

        Log::channel('security')->warning("firewall {$event}: {$reason}", $context + [
            'ip' => $ip,
            'method' => $request?->method(),
            'url' => $request ? \Illuminate\Support\Str::limit($request->fullUrl(), 500) : null,
            'user_agent' => $request ? \Illuminate\Support\Str::limit((string) $request->userAgent(), 300) : null,
        ]);
    }

    protected function banKey(string $ip): string
    {
        return 'fw:ban:' . $ip;
    }
}
