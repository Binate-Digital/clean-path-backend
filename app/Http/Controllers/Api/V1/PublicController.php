<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    public function stats(): JsonResponse
    {
        $stats = Cache::remember('public.stats', 120, function () {
            return SiteSetting::getValue('public_stats', [
                'legacyStudents' => 71,
                'drugFreePct' => 100,
                'estYear' => 2019,
                'supportHours' => '24/7',
            ]);
        });

        return response()->json([
            'success' => true,
            'data' => $stats,
        ])->header('Cache-Control', 'public, max-age=60');
    }

    public function siteStatus(): JsonResponse
    {
        $data = Cache::remember('public.site_status', 120, function () {
            $board = SiteSetting::getValue('board_recruiting', ['status' => 'open']);
            $hiring = SiteSetting::getValue('hiring_status', ['status' => 'not_hiring']);

            return [
                'boardRecruiting' => $board['status'] ?? 'open',
                'hiringStatus' => $hiring['status'] ?? 'not_hiring',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ])->header('Cache-Control', 'public, max-age=60');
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
