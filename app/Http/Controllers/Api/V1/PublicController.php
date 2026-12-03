<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class PublicController extends Controller
{
    public function stats(): JsonResponse
    {
        $stats = SiteSetting::getValue('public_stats', [
            'legacyStudents' => 71,
            'drugFreePct' => 100,
            'estYear' => 2019,
            'supportHours' => '24/7',
        ]);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    public function siteStatus(): JsonResponse
    {
        $board = SiteSetting::getValue('board_recruiting', ['status' => 'open']);
        $hiring = SiteSetting::getValue('hiring_status', ['status' => 'not_hiring']);

        return response()->json([
            'success' => true,
            'data' => [
                'boardRecruiting' => $board['status'] ?? 'open',
                'hiringStatus' => $hiring['status'] ?? 'not_hiring',
            ],
        ]);
    }

    public function scripture(): JsonResponse
    {
        // Placeholder until scripture provider/worker is wired (Module 2+).
        return response()->json([
            'success' => true,
            'data' => [
                'reference' => '2 Corinthians 5:17',
                'text' => 'Therefore, if anyone is in Christ, the new creation has come: The old has gone, the new is here!',
                'translation' => 'NIV',
            ],
        ]);
    }
}
