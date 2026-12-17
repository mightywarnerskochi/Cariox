<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Validates a Google reCAPTCHA v3 token.
 *
 * Usage: 'g-recaptcha-response' => [new Recaptcha('login')]
 *
 * When RECAPTCHA_SECRET_KEY is not set the check is skipped, so local
 * development works without keys.
 */
class Recaptcha implements ValidationRule
{
    /**
     * Run even when the field is missing or empty, so a request that leaves
     * out the token is rejected instead of skipping the check.
     */
    public bool $implicit = true;

    public function __construct(protected ?string $action = null)
    {
    }

    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret_key'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! static::enabled()) {
            return;
        }

        $message = 'reCAPTCHA verification failed. Please refresh the page and try again.';

        if (! is_string($value) || $value === '') {
            $fail($message);
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ])
                ->json();
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification request failed', ['error' => $e->getMessage()]);
            $fail($message);
            return;
        }

        $success = (bool) ($response['success'] ?? false);
        $score = (float) ($response['score'] ?? 0);
        $actionMatches = $this->action === null || ($response['action'] ?? null) === $this->action;
        $minScore = (float) config('services.recaptcha.min_score', 0.5);

        if (! $success || ! $actionMatches || $score < $minScore) {
            Log::info('reCAPTCHA rejected', [
                'success' => $success,
                'score' => $score,
                'action' => $response['action'] ?? null,
                'errors' => $response['error-codes'] ?? [],
            ]);
            $fail($message);
        }
    }
}
