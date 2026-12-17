<?php

namespace App\Http\Middleware;

use App\Services\Firewall as FirewallService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Application-level firewall. Runs first on every request that reaches Laravel.
 */
class Firewall
{
    public function __construct(protected FirewallService $firewall)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.firewall.enabled', true)) {
            return $next($request);
        }

        $ip = $request->ip();

        if ($this->firewall->isWhitelisted($ip)) {
            return $next($request);
        }

        try {
            if ($blocked = $this->inspect($request, $ip)) {
                return $blocked;
            }
        } catch (\Throwable $e) {
            // Never take the site down because of the firewall itself (e.g. unwritable cache).
            report($e);
        }

        return $next($request);
    }

    protected function inspect(Request $request, ?string $ip): ?Response
    {
        $config = config('security.firewall');

        if ($this->firewall->isBanned($ip)) {
            return $this->deny(403, 'Access denied.');
        }

        $userAgent = strtolower((string) $request->userAgent());
        foreach ($config['bad_user_agents'] as $tool) {
            if ($userAgent !== '' && str_contains($userAgent, $tool)) {
                $this->firewall->ban($ip, "attack tool user agent ({$tool})");
                return $this->deny(403, 'Access denied.');
            }
        }

        $path = $this->decode($request->path());

        foreach ($config['blocked_paths'] as $pattern) {
            if (preg_match($pattern, $path)) {
                $this->firewall->strike($ip, 'blocked path probe');
                return $this->deny(404, 'Not Found');
            }
        }

        $target = $path . '?' . $this->decode((string) $request->server('QUERY_STRING'));
        foreach ($config['attack_patterns'] as $pattern) {
            if (preg_match($pattern, $target)) {
                $this->firewall->strike($ip, 'attack pattern in URL', ['pattern' => $pattern]);
                return $this->deny(403, 'Access denied.');
            }
        }

        foreach ($config['suspicious_paths'] as $pattern) {
            if (preg_match($pattern, $path)) {
                $this->firewall->strike($ip, 'suspicious file request');
                break; // continue to the app: an old-URL redirect may exist
            }
        }

        // Per-IP request rate. The admin panel is left out (bulk uploads send many
        // requests); admin login has its own limiter.
        if ($ip !== null && ! $request->is('admin', 'admin/*')) {
            $key = 'fw:rate:' . $ip;
            if (RateLimiter::tooManyAttempts($key, $config['requests_per_minute'])) {
                $this->firewall->strike($ip, 'request rate exceeded');
                return $this->deny(429, 'Too many requests. Please slow down.', [
                    'Retry-After' => RateLimiter::availableIn($key),
                ]);
            }
            RateLimiter::hit($key, 60);
        }

        return null;
    }

    /**
     * URL-decode repeatedly so double-encoded payloads are caught.
     */
    protected function decode(string $value): string
    {
        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode(str_replace('+', ' ', $value));
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }

        return $value;
    }

    /**
     * Small plain response: blocked requests skip the database and page rendering.
     */
    protected function deny(int $status, string $text, array $headers = []): Response
    {
        return response($text, $status, $headers + [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }
}
