<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    public function isEnabled(): bool
    {
        if (app()->environment('testing')) {
            return false;
        }

        return (bool) config('services.turnstile.enabled', true)
            && ! empty(config('services.turnstile.site_key'))
            && ! empty(config('services.turnstile.secret_key'));
    }

    public function verify(Request $request): bool
    {
        if (! $this->isEnabled()) {
            return true;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => (string) config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

            if (! $response->successful()) {
                Log::warning('[Turnstile] Verification HTTP error: ' . $response->status());
                return false;
            }

            return (bool) $response->json('success', false);
        } catch (\Throwable $e) {
            Log::warning('[Turnstile] Verification exception: ' . $e->getMessage());
            return false;
        }
    }
}
