<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BudgetLedgerEntry;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    private const PRESETS = [
        '1' => [
            'label' => 'Chime Card Living Allowance',
            'amount_cents' => -12500,
            'entry_type' => 'transfer',
            'description' => 'P2P ACH — Chime Card Living Allowance (****4892)',
        ],
        '2' => [
            'label' => 'Court Restitution',
            'amount_cents' => -15000,
            'entry_type' => 'transfer',
            'description' => 'Judicial ACH — Davis County Justice Court restitution',
        ],
        '3' => [
            'label' => 'Exit Savings Reserve',
            'amount_cents' => -20000,
            'entry_type' => 'transfer',
            'description' => 'Supervised escrow — Post-Graduation Housing Savings Reserve',
        ],
    ];

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'preset' => 'required|string|in:1,2,3',
            'user_id' => 'nullable|integer|exists:users,id',
            'note' => 'nullable|string|max:255',
        ]);

        $preset = self::PRESETS[$validated['preset']];
        $userId = $validated['user_id']
            ?? User::query()->where('role', User::ROLE_STUDENT)->where('is_active', true)->orderBy('id')->value('id');

        if (! $userId) {
            return response()->json(['success' => false, 'message' => 'No active student found.'], 422);
        }

        $lastBalance = (int) (BudgetLedgerEntry::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->value('balance_after_cents') ?? 0);

        $balanceAfter = $lastBalance + $preset['amount_cents'];

        $entry = BudgetLedgerEntry::query()->create([
            'user_id' => $userId,
            'occurred_at' => now(),
            'entry_type' => $preset['entry_type'],
            'description' => $preset['description'].(! empty($validated['note']) ? ' — '.$validated['note'] : ''),
            'amount_cents' => $preset['amount_cents'],
            'balance_after_cents' => $balanceAfter,
            'metadata' => [
                'preset' => $validated['preset'],
                'initiated_by' => $actor->id,
                'phase' => 'A_internal_ledger',
            ],
        ]);

        AuditLog::record(
            'Finance',
            'Initiated custodial transfer: '.$preset['label'],
            $request,
            $actor,
            'budget_ledger_entries:'.$entry->id
        );

        return response()->json([
            'success' => true,
            'message' => $preset['label'].' recorded on custodial ledger.',
            'data' => [
                'id' => $entry->id,
                'label' => $preset['label'],
                'amount' => round($preset['amount_cents'] / 100, 2),
                'balanceAfter' => round($balanceAfter / 100, 2),
                'description' => $entry->description,
                'occurredAt' => optional($entry->occurred_at)->toIso8601String(),
            ],
        ], 201);
    }
}
