<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\BudgetLedgerEntry;
use App\Models\StudentBudgetSnapshot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $userId = $this->resolveTargetUserId($request);
        $snapshot = StudentBudgetSnapshot::query()->where('user_id', $userId)->first();

        return response()->json([
            'success' => true,
            'data' => $snapshot ? $this->serializeSnapshot($snapshot) : null,
        ]);
    }

    public function upsert(Request $request): JsonResponse
    {
        $actor = $request->user();
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'income' => 'nullable|numeric|min:0',
            'program_fee' => 'nullable|numeric|min:0',
            'car' => 'nullable|numeric|min:0',
            'insurance' => 'nullable|numeric|min:0',
            'child_support' => 'nullable|numeric|min:0',
            'debt' => 'nullable|numeric|min:0',
            'misc' => 'nullable|numeric|min:0',
            'custom_lines' => 'nullable|array',
        ]);

        $userId = $this->resolveTargetUserId($request, $validated['user_id'] ?? null);
        if ($userId !== $actor->id && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        unset($validated['user_id']);

        $snapshot = StudentBudgetSnapshot::query()->updateOrCreate(
            ['user_id' => $userId],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Budget saved.',
            'data' => $this->serializeSnapshot($snapshot),
        ]);
    }

    public function ledger(Request $request): JsonResponse
    {
        $userId = $this->resolveTargetUserId($request);

        $rows = BudgetLedgerEntry::query()
            ->where('user_id', $userId)
            ->orderByDesc('occurred_at')
            ->limit(100)
            ->get()
            ->map(fn (BudgetLedgerEntry $row) => [
                'id' => $row->id,
                'occurredAt' => optional($row->occurred_at)->toIso8601String(),
                'entryType' => $row->entry_type,
                'description' => $row->description,
                'amountCents' => $row->amount_cents,
                'amount' => round($row->amount_cents / 100, 2),
                'balanceAfterCents' => $row->balance_after_cents,
                'balanceAfter' => $row->balance_after_cents !== null ? round($row->balance_after_cents / 100, 2) : null,
                'metadata' => $row->metadata,
            ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    private function serializeSnapshot(StudentBudgetSnapshot $snapshot): array
    {
        $expenses = (float) $snapshot->program_fee
            + (float) $snapshot->car
            + (float) $snapshot->insurance
            + (float) $snapshot->child_support
            + (float) $snapshot->debt
            + (float) $snapshot->misc;

        foreach ($snapshot->custom_lines ?? [] as $line) {
            $expenses += (float) ($line['amount'] ?? 0);
        }

        $income = (float) $snapshot->income;

        return [
            'userId' => $snapshot->user_id,
            'income' => $income,
            'programFee' => (float) $snapshot->program_fee,
            'car' => (float) $snapshot->car,
            'insurance' => (float) $snapshot->insurance,
            'childSupport' => (float) $snapshot->child_support,
            'debt' => (float) $snapshot->debt,
            'misc' => (float) $snapshot->misc,
            'customLines' => $snapshot->custom_lines ?? [],
            'totalExpenses' => round($expenses, 2),
            'netSavings' => round($income - $expenses, 2),
            'updatedAt' => optional($snapshot->updated_at)->toIso8601String(),
        ];
    }

    private function resolveTargetUserId(Request $request, ?int $requested = null): int
    {
        $actor = $request->user();
        $requested = $requested ?? ($request->integer('user_id') ?: null);

        if ($requested && ($actor->isDirector() || $actor->isStaff() || $requested === $actor->id)) {
            return $requested;
        }

        return $actor->id;
    }
}
