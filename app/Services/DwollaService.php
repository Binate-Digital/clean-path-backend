<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DwollaService
{
    public function isConfigured(): bool
    {
        return filled(config('services.dwolla.key'))
            && filled(config('services.dwolla.secret'));
    }

    /**
     * @return array{mode: string, customer_url: ?string, customer_id: ?string, note: string}
     */
    public function createCustomer(string $email, string $firstName, string $lastName): array
    {
        if (! $this->isConfigured()) {
            $id = 'dwolla-stub-'.Str::lower(Str::random(10));

            return [
                'mode' => 'stub',
                'customer_url' => 'https://api-sandbox.dwolla.com/customers/'.$id,
                'customer_id' => $id,
                'note' => 'Set DWOLLA_KEY + DWOLLA_SECRET for live customers.',
            ];
        }

        $token = $this->accessToken();
        if (! $token) {
            return [
                'mode' => 'error',
                'customer_url' => null,
                'customer_id' => null,
                'note' => 'Unable to obtain Dwolla access token.',
            ];
        }

        $base = rtrim((string) config('services.dwolla.base_url'), '/');
        $response = Http::withToken($token)
            ->withHeaders([
                'Accept' => 'application/vnd.dwolla.v1.hal+json',
                'Content-Type' => 'application/vnd.dwolla.v1.hal+json',
            ])
            ->post($base.'/customers', [
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => $email,
                'type' => 'receive-only',
            ]);

        if (! $response->successful() && $response->status() !== 201) {
            Log::warning('[Dwolla] create customer failed', ['status' => $response->status(), 'body' => $response->json()]);

            return [
                'mode' => 'error',
                'customer_url' => null,
                'customer_id' => null,
                'note' => 'Dwolla API error HTTP '.$response->status(),
            ];
        }

        $location = $response->header('Location');
        $id = $location ? basename(parse_url($location, PHP_URL_PATH) ?: '') : null;

        return [
            'mode' => 'live',
            'customer_url' => $location,
            'customer_id' => $id,
            'note' => 'Live Dwolla customer created.',
        ];
    }

    private function accessToken(): ?string
    {
        $base = rtrim((string) config('services.dwolla.base_url'), '/');
        $response = Http::asForm()
            ->withBasicAuth((string) config('services.dwolla.key'), (string) config('services.dwolla.secret'))
            ->post($base.'/token', ['grant_type' => 'client_credentials']);

        if (! $response->successful()) {
            Log::warning('[Dwolla] token failed', ['status' => $response->status()]);

            return null;
        }

        return $response->json('access_token');
    }
}
