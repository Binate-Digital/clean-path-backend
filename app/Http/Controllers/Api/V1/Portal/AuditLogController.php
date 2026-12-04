<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'q' => 'nullable|string|max:120',
            'category' => 'nullable|string|max:40',
            'limit' => 'nullable|integer|min:1|max:200',
        ]);

        $query = AuditLog::query()->orderByDesc('id');

        if (! empty($validated['category']) && $validated['category'] !== 'all') {
            $query->where('category', $validated['category']);
        }

        if (! empty($validated['q'])) {
            $q = $validated['q'];
            $query->where(function ($inner) use ($q) {
                $inner->where('actor_name', 'like', "%{$q}%")
                    ->orWhere('action_performed', 'like', "%{$q}%")
                    ->orWhere('target_resource', 'like', "%{$q}%")
                    ->orWhere('client_ip', 'like', "%{$q}%");
            });
        }

        $rows = $query->limit($validated['limit'] ?? 75)->get()->map(fn (AuditLog $log) => [
            'id' => $log->id,
            'time' => optional($log->timestamp_utc)->timezone(config('app.timezone'))->format('M j, Y g:i A'),
            'actor' => $log->actor_name,
            'role' => $log->actor_role,
            'action' => $log->action_performed,
            'resource' => $log->target_resource ?: '—',
            'ip' => $log->client_ip ?: '—',
            'category' => $log->category,
            'status' => $log->status,
            'statusColor' => $this->statusColor($log->status, $log->category),
        ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    private function statusColor(string $status, string $category): string
    {
        $s = strtolower($status);
        if (str_contains($s, 'fail') || str_contains($s, 'revok') || str_contains($s, 'rate')) {
            return '#dc2626';
        }
        if ($category === 'Privacy' || str_contains($s, 'purg')) {
            return '#9333ea';
        }
        if ($category === 'Sync' || str_contains($s, 'ok')) {
            return '#0284c7';
        }

        return '#16a34a';
    }
}
