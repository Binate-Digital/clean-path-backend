<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MutualConsent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = MutualConsent::query()
            ->with(['student:id,name,full_name,email,role', 'viewer:id,name,full_name,email,role'])
            ->latest();

        if (! $user->isDirector() && ! $user->isStaff()) {
            $query->where(function ($q) use ($user) {
                $q->where('student_user_id', $user->id)
                    ->orWhere('viewer_user_id', $user->id)
                    ->orWhere('case_manager_user_id', $user->id);
            });
        }

        $items = $query->limit(100)->get()->map(fn (MutualConsent $c) => $this->serialize($c));

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_user_id' => 'required|integer|exists:users,id',
            'viewer_user_id' => 'nullable|integer|exists:users,id',
            'resource_type' => 'nullable|string|in:curriculum,reflection,clinical',
        ]);

        $viewerId = (int) ($validated['viewer_user_id'] ?? $request->user()->id);
        $resource = $validated['resource_type'] ?? MutualConsent::RESOURCE_CURRICULUM;
        $granted = MutualConsent::isGranted((int) $validated['student_user_id'], $viewerId, $resource);

        return response()->json([
            'success' => true,
            'data' => [
                'granted' => $granted,
                'studentUserId' => (int) $validated['student_user_id'],
                'viewerUserId' => $viewerId,
                'resourceType' => $resource,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'student_user_id' => 'required|integer|exists:users,id',
            'viewer_user_id' => 'required|integer|exists:users,id',
            'case_manager_user_id' => 'nullable|integer|exists:users,id',
            'resource_type' => 'nullable|string|in:curriculum,reflection,clinical',
            'approve_as' => 'required|string|in:student,case_manager,both',
            'notes' => 'nullable|string|max:500',
        ]);

        $student = User::query()->findOrFail($validated['student_user_id']);
        $viewer = User::query()->findOrFail($validated['viewer_user_id']);

        if (! $student->isStudent()) {
            return response()->json([
                'success' => false,
                'message' => 'student_user_id must be a student account.',
            ], 422);
        }

        if (! $viewer->isMentor() && ! $viewer->hasAnyRole([User::ROLE_STAFF, User::ROLE_DIRECTOR])) {
            return response()->json([
                'success' => false,
                'message' => 'viewer_user_id must be a mentor or staff account.',
            ], 422);
        }

        // Student can only approve as themselves; staff/director can act as case manager / both.
        if ($validated['approve_as'] === 'student' && ! $actor->isDirector() && $actor->id !== $student->id) {
            return response()->json(['success' => false, 'message' => 'Only the student can grant student consent.'], 403);
        }

        if (in_array($validated['approve_as'], ['case_manager', 'both'], true)
            && ! $actor->isDirector()
            && ! $actor->isStaff()
        ) {
            return response()->json(['success' => false, 'message' => 'Only staff/director can grant case-manager consent.'], 403);
        }

        $resource = $validated['resource_type'] ?? MutualConsent::RESOURCE_CURRICULUM;

        $consent = MutualConsent::query()->firstOrNew([
            'student_user_id' => $student->id,
            'viewer_user_id' => $viewer->id,
            'resource_type' => $resource,
        ]);

        $consent->case_manager_user_id = $validated['case_manager_user_id']
            ?? $consent->case_manager_user_id
            ?? ($actor->isStaff() || $actor->isDirector() ? $actor->id : null);
        $consent->notes = $validated['notes'] ?? $consent->notes;
        $consent->revoked_at = null;

        if (in_array($validated['approve_as'], ['student', 'both'], true)) {
            $consent->student_approved_at = now();
        }
        if (in_array($validated['approve_as'], ['case_manager', 'both'], true)) {
            $consent->case_manager_approved_at = now();
        }

        $consent->save();

        AuditLog::record(
            'Consent',
            'Mutual consent updated ('.$resource.') for student #'.$student->id.' → viewer #'.$viewer->id,
            $request,
            $actor,
            'mutual_consents:'.$consent->id,
            'Success'
        );

        return response()->json([
            'success' => true,
            'message' => 'Consent saved.',
            'data' => $this->serialize($consent->fresh(['student', 'viewer'])),
        ], 201);
    }

    public function revoke(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        $consent = MutualConsent::query()->findOrFail($id);

        $allowed = $actor->isDirector()
            || $actor->isStaff()
            || $actor->id === $consent->student_user_id
            || $actor->id === $consent->case_manager_user_id;

        if (! $allowed) {
            return response()->json(['success' => false, 'message' => 'Not allowed to revoke this consent.'], 403);
        }

        $consent->forceFill(['revoked_at' => now()])->save();

        AuditLog::record(
            'Consent',
            'Mutual consent revoked #'.$consent->id,
            $request,
            $actor,
            'mutual_consents:'.$consent->id,
            'Success'
        );

        return response()->json([
            'success' => true,
            'message' => 'Consent revoked.',
            'data' => $this->serialize($consent),
        ]);
    }

    private function serialize(MutualConsent $consent): array
    {
        return [
            'id' => $consent->id,
            'studentUserId' => $consent->student_user_id,
            'viewerUserId' => $consent->viewer_user_id,
            'caseManagerUserId' => $consent->case_manager_user_id,
            'resourceType' => $consent->resource_type,
            'studentApprovedAt' => optional($consent->student_approved_at)->toIso8601String(),
            'caseManagerApprovedAt' => optional($consent->case_manager_approved_at)->toIso8601String(),
            'revokedAt' => optional($consent->revoked_at)->toIso8601String(),
            'isActive' => $consent->isActive(),
            'notes' => $consent->notes,
            'studentName' => $consent->student?->full_name ?: $consent->student?->name,
            'viewerName' => $consent->viewer?->full_name ?: $consent->viewer?->name,
        ];
    }
}
