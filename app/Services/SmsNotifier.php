<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsNotifier
{
    /**
     * @param  list<string>  $toPhones
     * @return array{driver: string, sent: int, failed: int, results: list<array<string, mixed>>}
     */
    public function sendMany(array $toPhones, string $body): array
    {
        $results = [];
        $sent = 0;
        $failed = 0;

        foreach (array_unique(array_filter($toPhones)) as $phone) {
            $result = $this->send($phone, $body);
            $results[] = $result;
            if ($result['ok']) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return [
            'driver' => $this->driver(),
            'sent' => $sent,
            'failed' => $failed,
            'results' => $results,
        ];
    }

    /**
     * @return array{ok: bool, driver: string, to: string, sid?: string|null, error?: string|null}
     */
    public function send(string $to, string $body): array
    {
        $to = trim($to);
        $driver = $this->driver();

        if ($to === '') {
            return ['ok' => false, 'driver' => $driver, 'to' => $to, 'error' => 'Empty phone'];
        }

        if ($driver === 'log' || ! $this->credentialsReady()) {
            Log::info('[SmsNotifier] '.$body, ['to' => $to, 'driver' => 'log']);

            return ['ok' => true, 'driver' => 'log', 'to' => $to, 'sid' => null];
        }

        try {
            $sid = config('services.twilio.account_sid');
            $token = config('services.twilio.auth_token');
            $from = config('services.twilio.from');

            $response = Http::asForm()
                ->withBasicAuth($sid, $token)
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'To' => $to,
                    'From' => $from,
                    'Body' => $body,
                ]);

            if (! $response->successful()) {
                Log::warning('[SmsNotifier] Twilio failed', [
                    'to' => $to,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return [
                    'ok' => false,
                    'driver' => 'twilio',
                    'to' => $to,
                    'error' => 'Twilio HTTP '.$response->status(),
                ];
            }

            return [
                'ok' => true,
                'driver' => 'twilio',
                'to' => $to,
                'sid' => $response->json('sid'),
            ];
        } catch (\Throwable $e) {
            Log::error('[SmsNotifier] '.$e->getMessage(), ['to' => $to]);

            return ['ok' => false, 'driver' => 'twilio', 'to' => $to, 'error' => $e->getMessage()];
        }
    }

    public function driver(): string
    {
        return $this->credentialsReady() ? 'twilio' : 'log';
    }

    public function credentialsReady(): bool
    {
        return filled(config('services.twilio.account_sid'))
            && filled(config('services.twilio.auth_token'))
            && filled(config('services.twilio.from'));
    }
}
