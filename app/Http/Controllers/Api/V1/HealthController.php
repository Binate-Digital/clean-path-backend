<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $dbOk = false;
        try {
            DB::connection()->getPdo();
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }

        $integrations = [
            'paypal' => filled(config('services.paypal.hosted_button_id')),
            'agora' => filled(config('services.agora.app_id')),
            'agoraCertificate' => filled(config('services.agora.app_certificate')),
            'twilio' => filled(config('services.twilio.account_sid'))
                && filled(config('services.twilio.auth_token'))
                && filled(config('services.twilio.from')),
            'plaid' => filled(config('services.plaid.client_id')) && filled(config('services.plaid.secret')),
            'dwolla' => filled(config('services.dwolla.key')) && filled(config('services.dwolla.secret')),
            'mail' => filled(config('mail.mailers.'.config('mail.default'))),
            'journalAesGcm' => true,
            'totpMfa' => true,
        ];

        $status = $dbOk ? 'ok' : 'degraded';

        return response()->json([
            'success' => $dbOk,
            'data' => [
                'status' => $status,
                'app' => config('app.name'),
                'env' => config('app.env'),
                'time' => now()->toIso8601String(),
                'database' => $dbOk ? 'up' : 'down',
                'integrations' => $integrations,
                'notes' => [
                    'twilio' => $integrations['twilio'] ? 'live' : 'log driver',
                    'agora' => $integrations['agoraCertificate'] ? 'AccessToken2 ready' : ($integrations['agora'] ? 'APP_ID only' : 'stub'),
                    'banking' => $integrations['plaid'] || $integrations['dwolla']
                        ? 'phase_b_keys_present'
                        : 'phase_a_ledger + phase_b_stubs',
                    'mfa' => 'totp + sms',
                    'journals' => 'aes-256-gcm',
                ],
            ],
        ], $dbOk ? 200 : 503);
    }
}
