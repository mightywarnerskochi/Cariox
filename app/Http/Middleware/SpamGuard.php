<?php

namespace App\Http\Middleware;

use App\Services\Firewall;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

/**
 * Drops spam submissions on the public forms before they are saved or emailed.
 *
 * Forms must include the website.partials.spam-guard fields (honeypot + timer).
 */
class SpamGuard
{
    public function __construct(protected Firewall $firewall)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $reason = $this->spamReason($request);

        if ($reason === null) {
            return $next($request);
        }

        $this->firewall->strike($request->ip(), 'spam submission', [
            'reason' => $reason,
            'email' => $request->input('email'),
        ]);

        // Answer like a success so bots learn nothing; nothing is saved or emailed.
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'errors' => ['form' => ['Your request could not be sent. Please contact us by phone or email.']],
            ], 422);
        }

        return redirect()->route('thank-you');
    }

    protected function spamReason(Request $request): ?string
    {
        $config = config('security.spam');

        // Honeypot: hidden from people, filled in by bots.
        if (filled($request->input('website_url'))) {
            return 'honeypot filled';
        }

        // Timer: the form must have come from our page, and not be submitted instantly.
        try {
            $renderedAt = (int) Crypt::decryptString((string) $request->input('_form_ts'));
        } catch (\Throwable) {
            return 'missing or forged form timer';
        }
        if (time() - $renderedAt < $config['min_seconds']) {
            return 'submitted too fast';
        }

        $name = (string) $request->input('name');
        $text = implode("\n", array_map('strval', array_filter([
            $name,
            $request->input('company'),
            $request->input('message'),
        ], 'is_scalar')));

        if (preg_match('~https?://|www\.~i', $name)) {
            return 'link in name';
        }

        if (preg_match('~\[(url|link)[=\]]|<a\s+href~i', $text)) {
            return 'link markup';
        }

        if (preg_match_all('~https?://|www\.~i', $text) > $config['max_links']) {
            return 'too many links';
        }

        foreach ($config['blocked_words'] as $word) {
            if ($word !== '' && stripos($text, $word) !== false) {
                return 'blocked word: ' . $word;
            }
        }

        return null;
    }
}
