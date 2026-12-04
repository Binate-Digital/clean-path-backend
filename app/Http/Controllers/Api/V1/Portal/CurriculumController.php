<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\CurriculumLessonProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $this->resolveTargetUserId($request);

        $rows = CurriculumLessonProgress::query()
            ->where('user_id', $userId)
            ->orderBy('study_id')
            ->orderBy('lesson_key')
            ->get()
            ->map(fn (CurriculumLessonProgress $row) => [
                'studyId' => $row->study_id,
                'lessonKey' => $row->lesson_key,
                'status' => $row->status,
                'completedAt' => optional($row->completed_at)->toIso8601String(),
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'userId' => $userId,
                'progress' => $rows,
            ],
        ]);
    }

    public function upsert(Request $request): JsonResponse
    {
        $actor = $request->user();
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'study_id' => 'required|integer|min:1|max:12',
            'lesson_key' => 'required|string|max:80',
            'status' => 'required|string|in:not_started,in_progress,completed',
        ]);

        $userId = $this->resolveTargetUserId($request, $validated['user_id'] ?? null);

        if ($userId !== $actor->id && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Not allowed to update this progress.'], 403);
        }

        $row = CurriculumLessonProgress::query()->updateOrCreate(
            [
                'user_id' => $userId,
                'study_id' => $validated['study_id'],
                'lesson_key' => $validated['lesson_key'],
            ],
            [
                'status' => $validated['status'],
                'completed_at' => $validated['status'] === 'completed' ? now() : null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Progress saved.',
            'data' => [
                'studyId' => $row->study_id,
                'lessonKey' => $row->lesson_key,
                'status' => $row->status,
                'completedAt' => optional($row->completed_at)->toIso8601String(),
            ],
        ]);
    }

    private function resolveTargetUserId(Request $request, ?int $requested = null): int
    {
        $actor = $request->user();
        $requested = $requested ?? ($request->integer('user_id') ?: null);

        if ($requested && ($actor->isDirector() || $actor->isStaff() || $requested === $actor->id)) {
            return $requested;
        }

        return $actor->id;
    }
}
