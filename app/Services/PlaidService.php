<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PlaidService
{
    public function isConfigured(): bool
    {
        return filled(config('services.plaid.client_id'))
            && filled(config('services.plaid.secret'));
    }

    /**
     * @return array{mode: string, link_token: string, expiration: ?string, note: string}
     */
    public function createLinkToken(int $userId, string $clientName = 'Clean Pathways'): array
    {
        if (! $this->isConfigured()) {
            $token = 'link-sandbox-stub-'.Str::lower(Str::random(12));

            return [
                'mode' => 'stub',
                'link_token' => $token,
                'expiration' => now()->addHours(4)->toIso8601String(),
                'note' => 'Set PLAID_CLIENT_ID + PLAID_SECRET to mint live link tokens.',
            ];
        }

        $base = rtrim((string) config('services.plaid.base_url'), '/');
        $response = Http::withHeaders([
            'PLAID-CLIENT-ID' => config('services.plaid.client_id'),
            'PLAID-SECRET' => config('services.plaid.secret'),
            'Content-Type' => 'application/json',
        ])->post($base.'/link/token/create', [
            'client_name' => $clientName,
            'language' => 'en',
            'country_codes' => ['US'],
            'user' => ['client_user_id' => (string) $userId],
            'products' => ['auth', 'transactions'],
        ]);

        if (! $response->successful()) {
            Log::warning('[Plaid] link token failed', ['body' => $response->json()]);

            return [
                'mode' => 'error',
                'link_token' => '',
                'expiration' => null,
                'note' => 'Plaid API error HTTP '.$response->status(),
            ];
        }

        return [
            'mode' => 'live',
            'link_token' => (string) $response->json('link_token'),
            'expiration' => $response->json('expiration'),
            'note' => 'Live Plaid link token issued.',
        ];
    }
}
