<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PurchaseProposal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseProposalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff() && ! $actor->isBoard()) {
            return response()->json(['success' => false, 'message' => 'Finance access required.'], 403);
        }

        $rows = PurchaseProposal::query()
            ->with(['submittedBy', 'reviewedBy'])
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn (PurchaseProposal $p) => $this->serialize($p));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'amount' => 'required|numeric|min:0',
            'funding_source' => 'nullable|string|max:120',
            'vendor_name' => 'nullable|string|max:160',
            'vendor_id' => 'nullable|integer|exists:vendors,id',
            'urgency' => 'nullable|string|max:40',
            'justification' => 'nullable|string|max:2000',
        ]);

        $proposal = PurchaseProposal::query()->create([
            'title' => $validated['title'],
            'amount_cents' => (int) round(((float) $validated['amount']) * 100),
            'funding_source' => $validated['funding_source'] ?? null,
            'vendor_name' => $validated['vendor_name'] ?? null,
            'vendor_id' => $validated['vendor_id'] ?? null,
            'urgency' => $validated['urgency'] ?? 'standard',
            'justification' => $validated['justification'] ?? null,
            'status' => 'pending',
            'submitted_by_user_id' => $actor->id,
        ]);

        AuditLog::record('Finance', 'Submitted purchase proposal '.$proposal->title, $request, $actor, 'purchase_proposals:'.$proposal->id);

        return response()->json([
            'success' => true,
            'message' => 'Proposal submitted.',
            'data' => $this->serialize($proposal->fresh(['submittedBy', 'reviewedBy'])),
        ], 201);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isBoard() && ! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Board/director approval required.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $proposal = PurchaseProposal::query()->findOrFail($id);
        $proposal->forceFill([
            'status' => $validated['status'],
            'reviewed_by_user_id' => $actor->id,
            'reviewed_at' => now(),
        ])->save();

        AuditLog::record(
            'Finance',
            'Marked proposal '.$proposal->title.' as '.$validated['status'],
            $request,
            $actor,
            'purchase_proposals:'.$proposal->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Proposal updated.',
            'data' => $this->serialize($proposal->fresh(['submittedBy', 'reviewedBy'])),
        ]);
    }

    private function serialize(PurchaseProposal $p): array
    {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'amount' => round($p->amount_cents / 100, 2),
            'amountCents' => $p->amount_cents,
            'fundingSource' => $p->funding_source,
            'vendorName' => $p->vendor_name,
            'vendorId' => $p->vendor_id,
            'urgency' => $p->urgency,
            'justification' => $p->justification,
            'status' => $p->status,
            'submittedBy' => $p->submittedBy?->full_name ?: $p->submittedBy?->name,
            'reviewedBy' => $p->reviewedBy?->full_name ?: $p->reviewedBy?->name,
            'reviewedAt' => optional($p->reviewed_at)->toIso8601String(),
            'createdAt' => optional($p->created_at)->toIso8601String(),
        ];
    }
}
