<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminOpsController extends Controller
{
    public function index()
    {
        $checks = [
            'app_env' => config('app.env'),
            'app_debug' => (bool) config('app.debug'),
            'app_url' => config('app.url'),
            'database' => $this->dbOk(),
            'mailer' => config('mail.default'),
            'session_driver' => config('session.driver'),
            'paypal_button' => filled(config('services.paypal.hosted_button_id') ?? env('PAYPAL_HOSTED_BUTTON_ID')),
            'twilio' => filled(env('TWILIO_ACCOUNT_SID')) && filled(env('TWILIO_AUTH_TOKEN')),
            'agora' => filled(env('AGORA_APP_ID')) && filled(env('AGORA_APP_CERTIFICATE')),
            'plaid' => filled(env('PLAID_CLIENT_ID')) && filled(env('PLAID_SECRET')),
            'dwolla' => filled(env('DWOLLA_KEY')) && filled(env('DWOLLA_SECRET')),
            'journal_key' => filled(env('JOURNAL_ENCRYPTION_KEY')),
        ];

        $counts = [
            'users' => User::query()->count(),
            'active_users' => User::query()->where('is_active', true)->count(),
            'anonymized' => User::query()->where('enrollment_status', 'anonymized')->count(),
            'audit_logs' => Schema::hasTable('audit_logs') ? AuditLog::query()->count() : 0,
        ];

        return view('admin.ops.index', compact('checks', 'counts'));
    }

    private function dbOk(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
