<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BoardResolution;
use App\Models\BoardResolutionVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BoardResolutionController extends Controller
{
    public function active(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $this->canAccessBoard($actor)) {
            return response()->json(['success' => false, 'message' => 'Board access required.'], 403);
        }

        $resolution = BoardResolution::query()
            ->with('votes')
            ->where('is_active', true)
            ->where('status', 'open')
            ->orderByDesc('id')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $resolution ? $this->serialize($resolution, $actor->id) : null,
        ]);
    }

    public function vote(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isBoard() && ! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Only board members (or director) may vote.'], 403);
        }

        $validated = $request->validate([
            'vote' => 'required|string|in:yes,no,abstain',
            'note' => 'nullable|string|max:500',
        ]);

        $resolution = BoardResolution::query()->with('votes')->findOrFail($id);

        if (! $resolution->is_active || $resolution->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'This resolution is not open for voting.'], 422);
        }

        $vote = BoardResolutionVote::query()->updateOrCreate(
            [
                'board_resolution_id' => $resolution->id,
                'user_id' => $actor->id,
            ],
            [
                'vote' => $validated['vote'],
                'note' => $validated['note'] ?? null,
            ]
        );

        AuditLog::record(
            'Board',
            'Recorded vote '.$vote->vote.' on '.$resolution->code,
            $request,
            $actor,
            'board_resolutions:'.$resolution->id
        );

        $resolution->load('votes');

        return response()->json([
            'success' => true,
            'message' => 'Vote recorded.',
            'data' => $this->serialize($resolution, $actor->id),
        ]);
    }

    private function canAccessBoard($actor): bool
    {
        return $actor->isBoard() || $actor->isDirector() || $actor->isStaff();
    }

    private function serialize(BoardResolution $resolution, int $viewerId): array
    {
        $tally = $resolution->tally();
        $mine = $resolution->votes->firstWhere('user_id', $viewerId);

        return [
            'id' => $resolution->id,
            'code' => $resolution->code,
            'title' => $resolution->title,
            'summary' => $resolution->summary,
            'status' => $resolution->status,
            'tally' => $tally,
            'myVote' => $mine?->vote,
            'opensAt' => optional($resolution->opens_at)->toIso8601String(),
            'closesAt' => optional($resolution->closes_at)->toIso8601String(),
        ];
    }
}
