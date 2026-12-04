<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\GeofenceDestination;
use App\Models\GpsCheckin;
use App\Models\User;
use App\Services\GeofenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SafetyGpsController extends Controller
{
    public function showPhase(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveResidentId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $user = User::query()->findOrFail($userId);
        $phase = (int) ($user->safety_phase ?: 2);

        return response()->json([
            'success' => true,
            'data' => [
                'userId' => $user->id,
                'safetyPhase' => $phase,
                'curfewTime' => $user->curfew_time ?: User::curfewForPhase($phase),
                'phaseLabel' => User::phaseLabel($phase),
                'enrollmentStatus' => $user->enrollment_status ?: 'active',
            ],
        ]);
    }

    public function updatePhase(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'safety_phase' => 'required|integer|in:1,2,3',
        ]);

        $userId = $validated['user_id'] ?? User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');
        $user = User::query()->findOrFail($userId);
        $phase = (int) $validated['safety_phase'];

        $user->forceFill([
            'safety_phase' => $phase,
            'curfew_time' => User::curfewForPhase($phase),
        ])->save();

        AuditLog::record('Safety', 'Updated safety phase to '.$phase.' for user '.$user->id, $request, $actor, 'users:'.$user->id);

        return response()->json([
            'success' => true,
            'message' => 'Phase updated.',
            'data' => [
                'userId' => $user->id,
                'safetyPhase' => $phase,
                'curfewTime' => $user->curfew_time,
                'phaseLabel' => User::phaseLabel($phase),
            ],
        ]);
    }

    public function destinations(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveResidentId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $rows = GeofenceDestination::query()
            ->where('user_id', $userId)
            ->where('is_authorized', true)
            ->orderByDesc('id')
            ->get()
            ->map(fn (GeofenceDestination $d) => $this->serializeDestination($d));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function storeDestination(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff() && ! $actor->isStudent()) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'name' => 'required|string|max:160',
            'category' => 'nullable|string|max:80',
            'schedule_notes' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $userId = $actor->isStudent()
            ? $actor->id
            : ($validated['user_id'] ?? User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id'));

        $row = GeofenceDestination::query()->create([
            'user_id' => $userId,
            'name' => $validated['name'],
            'category' => $validated['category'] ?? 'General',
            'schedule_notes' => $validated['schedule_notes'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'is_authorized' => true,
            'created_by_user_id' => $actor->id,
        ]);

        AuditLog::record('Safety', 'Added geofence destination '.$row->name, $request, $actor, 'geofence_destinations:'.$row->id);

        return response()->json([
            'success' => true,
            'message' => 'Destination authorized.',
            'data' => $this->serializeDestination($row),
        ], 201);
    }

    public function checkins(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveResidentId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $rows = GpsCheckin::query()
            ->where('user_id', $userId)
            ->orderByDesc('checked_in_at')
            ->limit(50)
            ->get()
            ->map(fn (GpsCheckin $c) => [
                'id' => $c->id,
                'latitude' => $c->latitude,
                'longitude' => $c->longitude,
                'curfewCompliant' => $c->curfew_compliant,
                'source' => $c->source,
                'note' => $c->note,
                'checkedInAt' => optional($c->checked_in_at)->toIso8601String(),
            ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function storeCheckin(Request $request, GeofenceService $geofence): JsonResponse
    {
        $actor = $request->user();
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'curfew_compliant' => 'nullable|boolean',
            'source' => 'nullable|string|max:40',
            'note' => 'nullable|string|max:255',
            'checked_in_at' => 'nullable|date',
        ]);

        $userId = $actor->isStudent()
            ? $actor->id
            : ($validated['user_id'] ?? $actor->id);

        if ($actor->isStudent() && isset($validated['user_id']) && (int) $validated['user_id'] !== $actor->id) {
            return response()->json(['success' => false, 'message' => 'Students may only check in themselves.'], 403);
        }

        $lat = isset($validated['latitude']) ? (float) $validated['latitude'] : null;
        $lng = isset($validated['longitude']) ? (float) $validated['longitude'] : null;
        $evaluation = $geofence->evaluate($lat, $lng, (int) $userId);
        $compliant = array_key_exists('curfew_compliant', $validated)
            ? (bool) $validated['curfew_compliant']
            : (bool) $evaluation['compliant'];

        $row = GpsCheckin::query()->create([
            'user_id' => $userId,
            'latitude' => $lat,
            'longitude' => $lng,
            'curfew_compliant' => $compliant,
            'source' => $validated['source'] ?? 'portal',
            'note' => $validated['note'] ?? ($evaluation['note'] ?? null),
            'checked_in_at' => $validated['checked_in_at'] ?? now(),
        ]);

        AuditLog::record(
            'Sync',
            $compliant ? 'GPS check-in recorded (compliant)' : 'GPS check-in recorded (OUT OF GEOFENCE)',
            $request,
            $actor,
            'gps_checkins:'.$row->id
        );

        return response()->json([
            'success' => true,
            'message' => $compliant ? 'Check-in saved.' : 'Check-in saved — outside authorized geofence.',
            'data' => [
                'id' => $row->id,
                'curfewCompliant' => $row->curfew_compliant,
                'geofence' => $evaluation,
                'checkedInAt' => optional($row->checked_in_at)->toIso8601String(),
            ],
        ], 201);
    }

    private function resolveResidentId(Request $request, User $actor): ?int
    {
        if ($actor->isStudent()) {
            return $actor->id;
        }

        if ($actor->isDirector() || $actor->isStaff() || $actor->isProbation()) {
            if ($request->filled('user_id')) {
                return (int) $request->integer('user_id');
            }

            return User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');
        }

        return null;
    }

    private function serializeDestination(GeofenceDestination $d): array
    {
        return [
            'id' => $d->id,
            'userId' => $d->user_id,
            'name' => $d->name,
            'category' => $d->category,
            'scheduleNotes' => $d->schedule_notes,
            'latitude' => $d->latitude,
            'longitude' => $d->longitude,
            'isAuthorized' => $d->is_authorized,
        ];
    }
}
