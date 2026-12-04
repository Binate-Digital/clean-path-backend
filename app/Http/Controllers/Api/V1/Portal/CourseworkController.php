<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CourseworkAssignment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseworkController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = CourseworkAssignment::query()->with('user:id,name,full_name,email')->orderByDesc('id');

        if ($actor->isStudent()) {
            $query->where('user_id', $actor->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        $rows = $query->limit(100)->get()->map(fn (CourseworkAssignment $a) => $this->serialize($a));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function bulkAssign(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'course_title' => 'required|string|max:200',
            'course_key' => 'nullable|string|max:80',
            'due_on' => 'nullable|date',
            'user_ids' => 'nullable|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
            'assign_all_students' => 'nullable|boolean',
        ]);

        $userIds = $validated['user_ids'] ?? [];
        if (! empty($validated['assign_all_students']) || $userIds === []) {
            $userIds = User::query()
                ->where('role', User::ROLE_STUDENT)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('enrollment_status')
                        ->orWhere('enrollment_status', 'active');
                })
                ->pluck('id')
                ->all();
        }

        $created = [];
        foreach ($userIds as $uid) {
            $row = CourseworkAssignment::query()->updateOrCreate(
                [
                    'user_id' => $uid,
                    'course_title' => $validated['course_title'],
                ],
                [
                    'course_key' => $validated['course_key'] ?? null,
                    'due_on' => $validated['due_on'] ?? null,
                    'progress_pct' => 15,
                    'status' => 'assigned',
                    'assigned_by_user_id' => $actor->id,
                ]
            );
            $created[] = $this->serialize($row);
        }

        AuditLog::record(
            'Coursework',
            'Bulk assigned "'.$validated['course_title'].'" to '.count($created).' student(s)',
            $request,
            $actor,
            'coursework_assignments'
        );

        return response()->json([
            'success' => true,
            'message' => 'Assigned to '.count($created).' student(s).',
            'data' => $created,
        ], 201);
    }

    private function serialize(CourseworkAssignment $a): array
    {
        return [
            'id' => $a->id,
            'userId' => $a->user_id,
            'studentName' => $a->user?->full_name ?: $a->user?->name,
            'courseTitle' => $a->course_title,
            'courseKey' => $a->course_key,
            'dueOn' => optional($a->due_on)->toDateString(),
            'progressPct' => $a->progress_pct,
            'status' => $a->status,
        ];
    }
}
