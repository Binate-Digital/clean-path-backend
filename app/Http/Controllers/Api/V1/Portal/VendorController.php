<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (! $this->canManageFinance($request->user())) {
            return response()->json(['success' => false, 'message' => 'Finance access required.'], 403);
        }

        $rows = Vendor::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Vendor $v) => $this->serialize($v));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'category' => 'nullable|string|max:80',
            'ein' => 'nullable|string|max:80',
            'payment_terms' => 'nullable|string|max:80',
            'monthly_spend_label' => 'nullable|string|max:80',
            'status' => 'nullable|string|max:40',
        ]);

        $vendor = Vendor::query()->create([
            ...$validated,
            'status' => $validated['status'] ?? 'active',
            'created_by_user_id' => $actor->id,
            'is_active' => true,
        ]);

        AuditLog::record('Finance', 'Added vendor '.$vendor->name, $request, $actor, 'vendors:'.$vendor->id);

        return response()->json([
            'success' => true,
            'message' => 'Vendor added.',
            'data' => $this->serialize($vendor),
        ], 201);
    }

    private function canManageFinance($actor): bool
    {
        return $actor->isDirector() || $actor->isStaff() || $actor->isBoard();
    }

    private function serialize(Vendor $v): array
    {
        return [
            'id' => $v->id,
            'name' => $v->name,
            'category' => $v->category,
            'ein' => $v->ein,
            'paymentTerms' => $v->payment_terms,
            'monthlySpendLabel' => $v->monthly_spend_label,
            'status' => $v->status,
        ];
    }
}
