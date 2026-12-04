<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\MutualConsent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MentorConsentStatusController extends Controller
{
    /**
     * For mentors: list students with curriculum consent status toward this mentor.
     * For staff/director: optional viewer_user_id to inspect a mentor's consents.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $actor = $request->user();

        $viewerId = $actor->id;
        if ($request->filled('viewer_user_id') && ($actor->isDirector() || $actor->isStaff())) {
            $viewerId = (int) $request->integer('viewer_user_id');
        }

        if (! $actor->isMentor() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json([
                'success' => false,
                'message' => 'Mentor/staff access required.',
            ], 403);
        }

        if ($actor->isMentor() && $viewerId !== $actor->id) {
            return response()->json(['success' => false, 'message' => 'Mentors may only view their own consent status.'], 403);
        }

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get(['id', 'name', 'full_name', 'email']);

        $rows = $students->map(function (User $student) use ($viewerId) {
            $granted = MutualConsent::isGranted(
                $student->id,
                $viewerId,
                MutualConsent::RESOURCE_CURRICULUM
            );

            return [
                'studentUserId' => $student->id,
                'studentName' => $student->full_name ?: $student->name,
                'email' => $student->email,
                'resourceType' => MutualConsent::RESOURCE_CURRICULUM,
                'granted' => $granted,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => [
                'viewerUserId' => $viewerId,
                'students' => $rows,
                'grantedCount' => $rows->where('granted', true)->count(),
                'deniedCount' => $rows->where('granted', false)->count(),
            ],
        ]);
    }
}
