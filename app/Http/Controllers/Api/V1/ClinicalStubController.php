<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Placeholder clinical endpoint used to verify board isolation in Module 3.
 * Real clinical data lands in Module 4+.
 */
class ClinicalStubController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->canViewClinicalRecords()) {
            return response()->json([
                'success' => false,
                'message' => 'Your role cannot view clinical records.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Clinical stub OK for authorized roles.',
            'data' => [
                'viewerRole' => $user->role,
                'records' => [],
                'note' => 'Empty placeholder — Module 4 will attach real clinical payloads.',
            ],
        ]);
    }
}
