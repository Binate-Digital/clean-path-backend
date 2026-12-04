<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FamilySupportContact;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrivacyController extends Controller
{
    public function anonymize(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Director access required.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'email_or_label' => 'nullable|string|max:160',
        ]);

        $user = null;
        if (! empty($validated['user_id'])) {
            $user = User::query()->find($validated['user_id']);
        } elseif (! empty($validated['email_or_label'])) {
            $label = $validated['email_or_label'];
            $user = User::query()
                ->where('email', $label)
                ->orWhere('username', $label)
                ->orWhere('full_name', $label)
                ->orWhere('name', $label)
                ->first();
        }

        if (! $user || $user->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Resident record not found (or protected).'], 404);
        }

        if ($user->enrollment_status === 'anonymized') {
            return response()->json(['success' => false, 'message' => 'Record already anonymized.'], 422);
        }

        $token = Str::lower(Str::random(8));
        $anonName = 'Anonymized Resident '.$user->id;

        $user->forceFill([
            'name' => $anonName,
            'full_name' => $anonName,
            'email' => "anon.{$user->id}.{$token}@anonymized.local",
            'username' => 'anon_'.$user->id.'_'.$token,
            'phone' => null,
            'is_active' => false,
            'enrollment_status' => 'anonymized',
            'anonymized_at' => now(),
            'mfa_enabled' => false,
            'mfa_secret_enc' => null,
            'token_version' => ((int) $user->token_version) + 1,
        ])->save();

        FamilySupportContact::query()
            ->where('resident_user_id', $user->id)
            ->update([
                'phone' => null,
                'notes' => '[redacted]',
                'first_name' => 'Redacted',
                'last_name' => 'Contact',
                'is_active' => false,
            ]);

        AuditLog::record(
            'Privacy',
            'Anonymized PII for resident #'.$user->id.' (Right to be Forgotten)',
            $request,
            $actor,
            'users:'.$user->id,
            'PII Purged'
        );

        return response()->json([
            'success' => true,
            'message' => 'Resident PII anonymized. Aggregate metrics retained.',
            'data' => [
                'userId' => $user->id,
                'enrollmentStatus' => $user->enrollment_status,
                'anonymizedAt' => optional($user->anonymized_at)->toIso8601String(),
                'displayName' => $user->full_name,
            ],
        ]);
    }

    public function revokeAccess(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Director access required.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'email_or_label' => 'nullable|string|max:160',
            'reason' => 'nullable|string|max:160',
        ]);

        $user = null;
        if (! empty($validated['user_id'])) {
            $user = User::query()->find($validated['user_id']);
        } elseif (! empty($validated['email_or_label'])) {
            $label = $validated['email_or_label'];
            $user = User::query()
                ->where('email', $label)
                ->orWhere('username', $label)
                ->orWhere('full_name', $label)
                ->first();
        }

        if (! $user || $user->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Account not found (or protected).'], 404);
        }

        $user->forceFill([
            'is_active' => false,
            'token_version' => ((int) $user->token_version) + 1,
        ])->save();

        AuditLog::record(
            'Permissions',
            'Revoked portal access for '.$user->email.' ('.($validated['reason'] ?? 'unspecified').')',
            $request,
            $actor,
            'users:'.$user->id,
            'Revoked'
        );

        return response()->json([
            'success' => true,
            'message' => 'Access revoked and sessions invalidated.',
            'data' => ['userId' => $user->id, 'isActive' => false],
        ]);
    }
}
