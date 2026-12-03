<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteSettingsController extends Controller
{
    /**
     * Director-only site settings (locked in Module 3).
     */
    public function update(Request $request): JsonResponse
    {
        $actor = $request->user();

        if (! $actor || ! $actor->canManageSiteSettings()) {
            return response()->json([
                'success' => false,
                'message' => 'Only the Executive Director can update site settings.',
            ], 403);
        }

        $validated = $request->validate([
            'board_recruiting' => 'nullable|string|in:open,closed',
            'hiring_status' => 'nullable|string|in:actively_hiring,not_hiring',
        ]);

        if (empty($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Provide board_recruiting and/or hiring_status.',
            ], 422);
        }

        if (array_key_exists('board_recruiting', $validated)) {
            SiteSetting::putValue('board_recruiting', [
                'status' => $validated['board_recruiting'],
            ]);
        }

        if (array_key_exists('hiring_status', $validated)) {
            SiteSetting::putValue('hiring_status', [
                'status' => $validated['hiring_status'],
            ]);
        }

        AuditLog::record(
            'Permissions',
            'Updated public site settings',
            $request,
            $actor,
            'site_settings',
            'Success'
        );

        $board = SiteSetting::getValue('board_recruiting', ['status' => 'open']);
        $hiring = SiteSetting::getValue('hiring_status', ['status' => 'not_hiring']);

        return response()->json([
            'success' => true,
            'message' => 'Site settings updated.',
            'data' => [
                'boardRecruiting' => $board['status'] ?? 'open',
                'hiringStatus' => $hiring['status'] ?? 'not_hiring',
            ],
        ]);
    }
}
