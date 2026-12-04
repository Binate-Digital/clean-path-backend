<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OpsStatusController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $dbOk = false;
        try {
            DB::connection()->getPdo();
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }

        $checklist = [
            [
                'key' => 'database',
                'label' => 'Database connectivity',
                'ready' => $dbOk,
                'detail' => $dbOk ? 'Connected' : 'Unreachable',
            ],
            [
                'key' => 'app_key',
                'label' => 'APP_KEY set',
                'ready' => filled(config('app.key')),
                'detail' => filled(config('app.key')) ? 'Present' : 'Missing — run key:generate',
            ],
            [
                'key' => 'app_url',
                'label' => 'APP_URL configured',
                'ready' => filled(config('app.url')),
                'detail' => (string) config('app.url'),
            ],
            [
                'key' => 'paypal',
                'label' => 'PayPal hosted button',
                'ready' => filled(config('services.paypal.hosted_button_id')),
                'detail' => filled(config('services.paypal.hosted_button_id')) ? 'Configured' : 'Missing PAYPAL_HOSTED_BUTTON_ID',
            ],
            [
                'key' => 'twilio',
                'label' => 'Twilio SMS',
                'ready' => filled(config('services.twilio.account_sid'))
                    && filled(config('services.twilio.auth_token'))
                    && filled(config('services.twilio.from')),
                'detail' => 'Log driver until TWILIO_* keys are set',
            ],
            [
                'key' => 'agora',
                'label' => 'Agora AccessToken2',
                'ready' => filled(config('services.agora.app_id')) && filled(config('services.agora.app_certificate')),
                'detail' => filled(config('services.agora.app_certificate'))
                    ? 'APP_ID + certificate set'
                    : 'Need AGORA_APP_ID + AGORA_APP_CERTIFICATE',
            ],
            [
                'key' => 'plaid',
                'label' => 'Plaid (banking Phase B)',
                'ready' => filled(config('services.plaid.client_id')) && filled(config('services.plaid.secret')),
                'detail' => 'Stub link tokens until PLAID_* keys are set',
            ],
            [
                'key' => 'dwolla',
                'label' => 'Dwolla (banking Phase B)',
                'ready' => filled(config('services.dwolla.key')) && filled(config('services.dwolla.secret')),
                'detail' => 'Stub customers until DWOLLA_* keys are set',
            ],
            [
                'key' => 'mail',
                'label' => 'Mailer',
                'ready' => filled(config('mail.default')),
                'detail' => (string) config('mail.default'),
            ],
            [
                'key' => 'totp',
                'label' => 'TOTP MFA available',
                'ready' => true,
                'detail' => 'Authenticator enrollment via /api/v1/auth/mfa',
            ],
            [
                'key' => 'journal_gcm',
                'label' => 'Journal AES-256-GCM',
                'ready' => true,
                'detail' => 'Optional JOURNAL_ENCRYPTION_KEY; defaults to APP_KEY derived key',
            ],
            [
                'key' => 'https',
                'label' => 'HTTPS / HSTS ready',
                'ready' => config('app.env') === 'production' || filter_var(env('FORCE_HTTPS', false), FILTER_VALIDATE_BOOLEAN),
                'detail' => 'Enable FORCE_HTTPS=true or APP_ENV=production for HSTS',
            ],
            [
                'key' => 'route_cache_warning',
                'label' => 'Avoid route:cache on subdirectory staging',
                'ready' => true,
                'detail' => 'Use /clear-cache instead of route:cache under subdirectory deploys',
            ],
        ];

        $readyCount = collect($checklist)->where('ready', true)->count();
        $total = count($checklist);

        $stats = [
            'activeUsers' => Schema::hasTable('users')
                ? User::query()->where('is_active', true)->count()
                : 0,
            'anonymizedUsers' => Schema::hasTable('users')
                ? User::query()->where('enrollment_status', 'anonymized')->count()
                : 0,
            'auditLogs' => Schema::hasTable('audit_logs')
                ? AuditLog::query()->count()
                : 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'score' => $total > 0 ? (int) round(($readyCount / $total) * 100) : 0,
                'readyCount' => $readyCount,
                'total' => $total,
                'env' => config('app.env'),
                'checklist' => $checklist,
                'stats' => $stats,
                'generatedAt' => now()->toIso8601String(),
            ],
        ]);
    }
}
