<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FamilySupportContact;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilySupportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $residentId = $this->resolveResidentId($request, $actor);
        if ($residentId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $rows = FamilySupportContact::query()
            ->where('resident_user_id', $residentId)
            ->where('is_active', true)
            ->orderBy('last_name')
            ->get()
            ->map(fn (FamilySupportContact $c) => $this->serialize($c));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        $residentId = $this->resolveResidentId($request, $actor);
        if ($residentId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        if ($actor->isStudent() && $residentId !== $actor->id) {
            return response()->json(['success' => false, 'message' => 'Students may only manage their own support network.'], 403);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'role_label' => 'nullable|string|max:80',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:40',
            'schedule_notes' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'next_appointment_at' => 'nullable|date',
            'next_appointment_purpose' => 'nullable|string|max:160',
        ]);

        $contact = FamilySupportContact::query()->create([
            ...$validated,
            'resident_user_id' => $residentId,
            'created_by_user_id' => $actor->id,
            'is_active' => true,
        ]);

        AuditLog::record('Care', 'Added family support '.$contact->fullName(), $request, $actor, 'family_support_contacts:'.$contact->id);

        return response()->json([
            'success' => true,
            'message' => 'Support contact added.',
            'data' => $this->serialize($contact),
        ], 201);
    }

    private function resolveResidentId(Request $request, User $actor): ?int
    {
        if ($actor->isStudent()) {
            return $actor->id;
        }

        if ($actor->isDirector() || $actor->isStaff() || $actor->isMentor()) {
            if ($request->filled('resident_user_id')) {
                return (int) $request->integer('resident_user_id');
            }
            if ($request->filled('user_id')) {
                return (int) $request->integer('user_id');
            }

            return User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');
        }

        return null;
    }

    private function serialize(FamilySupportContact $c): array
    {
        return [
            'id' => $c->id,
            'residentUserId' => $c->resident_user_id,
            'firstName' => $c->first_name,
            'lastName' => $c->last_name,
            'fullName' => $c->fullName(),
            'roleLabel' => $c->role_label,
            'dateOfBirth' => optional($c->date_of_birth)->toDateString(),
            'phone' => $c->phone,
            'scheduleNotes' => $c->schedule_notes,
            'notes' => $c->notes,
            'nextAppointmentAt' => optional($c->next_appointment_at)->toDateString(),
            'nextAppointmentPurpose' => $c->next_appointment_purpose,
        ];
    }
}
