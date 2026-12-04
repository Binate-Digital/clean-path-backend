<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PortalAlert;
use App\Models\User;
use App\Services\SmsNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlertDispatchController extends Controller
{
    public function __construct(private SmsNotifier $sms) {}

    public function dispatch(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff() && ! $actor->isProbation()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'alert_type' => 'required|string|in:curfew_breach,safety',
            'student_user_id' => 'nullable|integer|exists:users,id',
            'message' => 'nullable|string|max:1000',
            'severity' => 'nullable|string|in:info,staff,urgent',
        ]);

        $student = null;
        if (! empty($validated['student_user_id'])) {
            $student = User::query()->find($validated['student_user_id']);
        } else {
            $student = User::query()->where('role', User::ROLE_STUDENT)->where('is_active', true)->orderBy('id')->first();
        }

        $studentName = $student?->full_name ?: ($student?->name ?: 'Student');
        $defaultMessage = $validated['alert_type'] === PortalAlert::TYPE_CURFEW_BREACH
            ? "CURFEW BREACH: {$studentName} outside approved geofence past curfew. Case manager & director notified."
            : "SAFETY ALERT: {$studentName} — staff review required.";

        $message = $validated['message'] ?? $defaultMessage;
        $severity = $validated['severity'] ?? 'urgent';

        $recipients = User::query()
            ->whereIn('role', [User::ROLE_DIRECTOR, User::ROLE_STAFF])
            ->where('is_active', true)
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->get(['id', 'full_name', 'name', 'phone', 'role']);

        $phones = $recipients->pluck('phone')->all();
        // Always include configured fallback numbers when no user phones on file.
        if ($phones === []) {
            $fallback = array_filter([
                config('services.twilio.alert_fallback_phone'),
            ]);
            $phones = $fallback;
        }

        $delivery = $this->sms->sendMany($phones, '[Clean Pathways] '.$message);

        $alert = PortalAlert::query()->create([
            'alert_type' => $validated['alert_type'],
            'student_user_id' => $student?->id,
            'triggered_by_user_id' => $actor->id,
            'severity' => $severity,
            'message' => $message,
            'recipients' => $recipients->map(fn (User $u) => [
                'userId' => $u->id,
                'name' => $u->full_name ?: $u->name,
                'phone' => $u->phone,
                'role' => $u->role,
            ])->values()->all(),
            'delivery_status' => $delivery['driver'] === 'twilio' && $delivery['sent'] > 0 ? 'sent' : 'logged',
            'dispatched_at' => now(),
        ]);

        AuditLog::record(
            'Safety',
            'Dispatched '.$validated['alert_type'].' alert',
            $request,
            $actor,
            'portal_alerts:'.$alert->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Alert dispatched.',
            'data' => [
                'id' => $alert->id,
                'alertType' => $alert->alert_type,
                'severity' => $alert->severity,
                'message' => $alert->message,
                'studentUserId' => $alert->student_user_id,
                'deliveryStatus' => $alert->delivery_status,
                'smsDriver' => $delivery['driver'],
                'smsSent' => $delivery['sent'],
                'dispatchedAt' => optional($alert->dispatched_at)->toIso8601String(),
            ],
        ], 201);
    }

    public function recent(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $rows = PortalAlert::query()
            ->orderByDesc('id')
            ->limit(25)
            ->get()
            ->map(fn (PortalAlert $a) => [
                'id' => $a->id,
                'alertType' => $a->alert_type,
                'severity' => $a->severity,
                'message' => $a->message,
                'deliveryStatus' => $a->delivery_status,
                'dispatchedAt' => optional($a->dispatched_at)->toIso8601String(),
            ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }
}
