<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\SmsNotifier;
use App\Services\TotpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class MfaController extends Controller
{
    public function __construct(
        private SmsNotifier $sms,
        private TotpService $totp,
    ) {}

    public function status(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'enabled' => (bool) $user->mfa_enabled,
                'method' => $user->mfa_method,
                'phoneOnFile' => filled($user->phone),
                'smsDriver' => $this->sms->driver(),
                'supports' => ['totp', 'sms'],
            ],
        ]);
    }

    public function enable(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'method' => 'nullable|string|in:totp,sms',
            'phone' => 'nullable|string|max:30',
        ]);

        $method = $validated['method'] ?? 'totp';

        if ($method === 'totp') {
            $secret = $this->totp->generateSecret();
            Cache::put($this->cacheKey($user->id), [
                'method' => 'totp',
                'secret' => $secret,
            ], now()->addMinutes(15));

            $uri = $this->totp->provisioningUri($secret, $user->email ?: ('user-'.$user->id));

            AuditLog::record('Auth', 'Started TOTP MFA enrollment', $request, $user, 'users:'.$user->id);

            return response()->json([
                'success' => true,
                'message' => 'Scan the authenticator URI / secret, then verify with a 6-digit code.',
                'data' => [
                    'pending' => true,
                    'method' => 'totp',
                    'secret' => $secret,
                    'otpauthUrl' => $uri,
                    'devCode' => app()->environment('local') ? $this->totp->codeAt($secret) : null,
                ],
            ]);
        }

        if (! empty($validated['phone'])) {
            $user->forceFill(['phone' => $validated['phone']])->save();
        }

        if (! filled($user->phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Add a phone number before enabling SMS MFA.',
            ], 422);
        }

        $code = (string) random_int(100000, 999999);
        Cache::put($this->cacheKey($user->id), [
            'method' => 'sms',
            'code' => $code,
        ], now()->addMinutes(10));

        $delivery = $this->sms->send(
            $user->phone,
            "[Clean Pathways] Your MFA code is {$code}. Expires in 10 minutes."
        );

        AuditLog::record('Auth', 'Requested SMS MFA enrollment OTP', $request, $user, 'users:'.$user->id);

        return response()->json([
            'success' => true,
            'message' => 'Verification code sent.',
            'data' => [
                'pending' => true,
                'method' => 'sms',
                'smsDriver' => $delivery['driver'],
                'devCode' => $delivery['driver'] === 'log' ? $code : null,
            ],
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $pending = Cache::get($this->cacheKey($user->id));
        if (! $pending) {
            return response()->json(['success' => false, 'message' => 'No pending MFA enrollment. Call enable first.'], 422);
        }

        $method = $pending['method'] ?? 'sms';
        $ok = false;
        $secretToStore = null;

        if ($method === 'totp') {
            $secretToStore = $pending['secret'] ?? null;
            $ok = $secretToStore && $this->totp->verify($secretToStore, $validated['code']);
        } else {
            $ok = ($pending['code'] ?? null) === $validated['code'];
            $secretToStore = $pending['code'] ?? null;
        }

        if (! $ok) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired code.'], 422);
        }

        $user->forceFill([
            'mfa_enabled' => true,
            'mfa_method' => $method,
            'mfa_secret_enc' => Crypt::encryptString((string) $secretToStore),
        ])->save();

        Cache::forget($this->cacheKey($user->id));

        AuditLog::record('Auth', 'Enabled MFA ('.$method.')', $request, $user, 'users:'.$user->id);

        return response()->json([
            'success' => true,
            'message' => 'MFA enabled.',
            'data' => ['enabled' => true, 'method' => $method],
        ]);
    }

    public function challenge(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user->mfa_enabled) {
            return response()->json(['success' => false, 'message' => 'MFA is not enabled.'], 422);
        }

        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        try {
            $secret = Crypt::decryptString((string) $user->mfa_secret_enc);
        } catch (\Throwable) {
            return response()->json(['success' => false, 'message' => 'MFA secret unreadable.'], 422);
        }

        $ok = false;
        if ($user->mfa_method === 'totp') {
            $ok = $this->totp->verify($secret, $validated['code']);
        } else {
            // SMS re-challenge: compare against a fresh cached challenge if present.
            $cached = Cache::get('mfa_challenge:'.$user->id);
            $ok = $cached && hash_equals((string) $cached, $validated['code']);
        }

        if (! $ok) {
            return response()->json(['success' => false, 'message' => 'Invalid MFA code.'], 422);
        }

        $request->session()->put('mfa_passed_at', now()->timestamp);

        return response()->json([
            'success' => true,
            'message' => 'MFA challenge passed.',
            'data' => ['passed' => true],
        ]);
    }

    public function disable(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->forceFill([
            'mfa_enabled' => false,
            'mfa_method' => null,
            'mfa_secret_enc' => null,
        ])->save();

        Cache::forget($this->cacheKey($user->id));

        AuditLog::record('Auth', 'Disabled MFA', $request, $user, 'users:'.$user->id);

        return response()->json([
            'success' => true,
            'message' => 'MFA disabled.',
            'data' => ['enabled' => false],
        ]);
    }

    private function cacheKey(int $userId): string
    {
        return 'mfa_enroll:'.$userId;
    }
}
