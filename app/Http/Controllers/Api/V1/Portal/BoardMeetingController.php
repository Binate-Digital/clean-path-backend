<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\BoardMeeting;
use App\Services\AgoraRtcTokenBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BoardMeetingController extends Controller
{
    public function upcoming(Request $request): JsonResponse
    {
        $actor = $request->user();

        if (! $actor->isBoard() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json([
                'success' => false,
                'message' => 'Board meeting details are limited to board/staff roles.',
            ], 403);
        }

        $meeting = BoardMeeting::query()
            ->where('is_active', true)
            ->where('scheduled_at', '>=', now()->subHours(2))
            ->orderBy('scheduled_at')
            ->first();

        if (! $meeting) {
            $meeting = BoardMeeting::query()
                ->where('is_active', true)
                ->orderByDesc('scheduled_at')
                ->first();
        }

        $agoraAppId = config('services.agora.app_id');
        $hasAgoraKeys = filled($agoraAppId);

        if (! $meeting) {
            return response()->json(['success' => true, 'data' => null]);
        }

        $provider = $meeting->video_provider;
        $readyForLiveSdk = $provider === 'agora_stub' && $hasAgoraKeys && filled($meeting->agora_channel);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $meeting->id,
                'title' => $meeting->title,
                'scheduledAt' => optional($meeting->scheduled_at)->toIso8601String(),
                'agenda' => $meeting->agenda,
                'videoProvider' => $provider,
                'joinUrl' => $meeting->join_url,
                'agoraChannel' => $meeting->agora_channel,
                'agoraAppId' => $hasAgoraKeys ? $agoraAppId : null,
                'agoraAppIdHint' => $hasAgoraKeys ? null : ($meeting->agora_app_id_hint ?: 'SET_AGORA_APP_ID'),
                'agoraReady' => $readyForLiveSdk,
                'tokenEndpoint' => $readyForLiveSdk ? url('/api/v1/portal/board/agora-token') : null,
                'packetPath' => $meeting->packet_path,
                'note' => $readyForLiveSdk
                    ? 'Agora APP_ID configured — use tokenEndpoint + Web SDK to join channel.'
                    : ($provider === 'agora_stub'
                        ? 'Agora channel reserved — set AGORA_APP_ID in .env to enable live video.'
                        : null),
            ],
        ]);
    }

    public function agoraToken(Request $request, AgoraRtcTokenBuilder $tokens): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isBoard() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $appId = config('services.agora.app_id');
        if (! filled($appId)) {
            return response()->json([
                'success' => false,
                'message' => 'AGORA_APP_ID is not configured.',
            ], 422);
        }

        $validated = $request->validate([
            'channel' => 'required|string|max:120',
            'uid' => 'nullable|integer|min:0',
            'role' => 'nullable|string|in:publisher,subscriber',
        ]);

        $uid = $validated['uid'] ?? $actor->id;
        $ttl = (int) config('services.agora.token_ttl_seconds', 3600);
        $expiresAt = now()->addSeconds($ttl)->timestamp;
        $role = ($validated['role'] ?? 'publisher') === 'subscriber'
            ? AgoraRtcTokenBuilder::ROLE_SUBSCRIBER
            : AgoraRtcTokenBuilder::ROLE_PUBLISHER;

        $token = $tokens->buildToken($validated['channel'], $uid, $role, $ttl);

        return response()->json([
            'success' => true,
            'data' => [
                'appId' => $appId,
                'channel' => $validated['channel'],
                'uid' => $uid,
                'token' => $token,
                'tokenReady' => filled($token),
                'tokenFormat' => filled($token) ? 'AccessToken2' : null,
                'expiresIn' => $ttl,
                'expiresAt' => $expiresAt,
                'note' => filled($token)
                    ? 'Agora AccessToken2 minted.'
                    : 'Set AGORA_APP_CERTIFICATE to enable AccessToken2 minting.',
            ],
        ]);
    }
}
