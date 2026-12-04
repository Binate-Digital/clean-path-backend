<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AchievementBadge;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BadgeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $actor->isStudent()
            ? $actor->id
            : ($request->filled('user_id')
                ? (int) $request->integer('user_id')
                : (User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id') ?? $actor->id));

        $rows = AchievementBadge::query()
            ->where('user_id', $userId)
            ->orderBy('badge_name')
            ->get()
            ->map(fn (AchievementBadge $b) => $this->serialize($b));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function toggleShare(Request $request): JsonResponse
    {
        $actor = $request->user();
        $validated = $request->validate([
            'badge_key' => 'required|string|max:80',
            'badge_name' => 'nullable|string|max:160',
            'shared' => 'required|boolean',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        $userId = $actor->isStudent()
            ? $actor->id
            : ($validated['user_id'] ?? $actor->id);

        if ($actor->isStudent() && $userId !== $actor->id) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $badge = AchievementBadge::query()->updateOrCreate(
            [
                'user_id' => $userId,
                'badge_key' => Str::slug($validated['badge_key']),
            ],
            [
                'badge_name' => $validated['badge_name'] ?? $validated['badge_key'],
                'earned_at' => now(),
            ]
        );

        $badge->forceFill([
            'shared_to_feed' => (bool) $validated['shared'],
            'shared_at' => $validated['shared'] ? now() : null,
        ])->save();

        AuditLog::record(
            'Curriculum',
            ($validated['shared'] ? 'Shared' : 'Unshared').' badge '.$badge->badge_name,
            $request,
            $actor,
            'achievement_badges:'.$badge->id
        );

        return response()->json([
            'success' => true,
            'message' => $validated['shared'] ? 'Badge shared to feed.' : 'Badge removed from feed.',
            'data' => $this->serialize($badge),
        ]);
    }

    private function serialize(AchievementBadge $b): array
    {
        return [
            'id' => $b->id,
            'badgeKey' => $b->badge_key,
            'badgeName' => $b->badge_name,
            'sharedToFeed' => $b->shared_to_feed,
            'earnedAt' => optional($b->earned_at)->toIso8601String(),
            'sharedAt' => optional($b->shared_at)->toIso8601String(),
        ];
    }
}
