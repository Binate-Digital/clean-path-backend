<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EmploymentApplication;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmploymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveUserId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $rows = EmploymentApplication::query()
            ->where('user_id', $userId)
            ->orderByDesc('applied_on')
            ->orderByDesc('id')
            ->get()
            ->map(fn (EmploymentApplication $a) => $this->serialize($a));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveUserId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        if ($actor->isStudent() && $userId !== $actor->id) {
            return response()->json(['success' => false, 'message' => 'Students may only log their own applications.'], 403);
        }

        $validated = $request->validate([
            'employer' => 'required|string|max:160',
            'role_title' => 'nullable|string|max:160',
            'applied_on' => 'nullable|date',
            'status' => 'nullable|string|max:80',
            'contact_notes' => 'nullable|string|max:255',
        ]);

        $row = EmploymentApplication::query()->create([
            'user_id' => $userId,
            'employer' => $validated['employer'],
            'role_title' => $validated['role_title'] ?? null,
            'applied_on' => $validated['applied_on'] ?? now()->toDateString(),
            'status' => $validated['status'] ?? 'Applied (Pending)',
            'contact_notes' => $validated['contact_notes'] ?? null,
        ]);

        AuditLog::record('Employment', 'Logged application to '.$row->employer, $request, $actor, 'employment_applications:'.$row->id);

        return response()->json([
            'success' => true,
            'message' => 'Application logged.',
            'data' => $this->serialize($row),
        ], 201);
    }

    private function resolveUserId(Request $request, User $actor): ?int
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

    private function serialize(EmploymentApplication $a): array
    {
        return [
            'id' => $a->id,
            'userId' => $a->user_id,
            'employer' => $a->employer,
            'roleTitle' => $a->role_title,
            'appliedOn' => optional($a->applied_on)->toDateString(),
            'status' => $a->status,
            'contactNotes' => $a->contact_notes,
        ];
    }
}
