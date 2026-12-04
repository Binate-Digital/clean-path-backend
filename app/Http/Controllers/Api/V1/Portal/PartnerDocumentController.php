<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PartnerDocument;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerDocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isPartner() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Partner/staff access required.'], 403);
        }

        $query = PartnerDocument::query()->orderByDesc('id')->limit(50);
        if ($actor->isPartner()) {
            $query->where('uploaded_by_user_id', $actor->id);
        }

        $rows = $query->get()->map(fn (PartnerDocument $d) => $this->serialize($d));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isPartner() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Partner/staff access required.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'partner_label' => 'nullable|string|max:160',
            'resident_user_id' => 'nullable|integer|exists:users,id',
        ]);

        $residentId = $validated['resident_user_id']
            ?? User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');

        $doc = PartnerDocument::query()->create([
            'uploaded_by_user_id' => $actor->id,
            'resident_user_id' => $residentId,
            'partner_label' => $validated['partner_label'] ?? ($actor->full_name ?: $actor->name),
            'title' => $validated['title'],
            'status' => 'transmitted',
            'original_filename' => $validated['title'].'.pdf',
        ]);

        AuditLog::record('Clinical', 'Partner transmitted document '.$doc->title, $request, $actor, 'partner_documents:'.$doc->id);

        return response()->json([
            'success' => true,
            'message' => 'Document transmitted to director.',
            'data' => $this->serialize($doc),
        ], 201);
    }

    private function serialize(PartnerDocument $d): array
    {
        return [
            'id' => $d->id,
            'title' => $d->title,
            'partnerLabel' => $d->partner_label,
            'status' => $d->status,
            'originalFilename' => $d->original_filename,
            'createdAt' => optional($d->created_at)->toIso8601String(),
            'createdAtLabel' => optional($d->created_at)->timezone(config('app.timezone'))->format('M j, Y'),
        ];
    }
}
