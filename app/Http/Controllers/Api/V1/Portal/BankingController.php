<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BankingLinkSession;
use App\Models\User;
use App\Services\DwollaService;
use App\Services\PlaidService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BankingController extends Controller
{
    public function __construct(
        private PlaidService $plaid,
        private DwollaService $dwolla,
    ) {}

    public function status(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'phase' => 'B',
                'plaidConfigured' => $this->plaid->isConfigured(),
                'dwollaConfigured' => $this->dwolla->isConfigured(),
                'phaseA' => 'Internal custodial ledger via /portal/transfers',
                'sessions' => BankingLinkSession::query()->orderByDesc('id')->limit(20)->get()->map(fn (BankingLinkSession $s) => [
                    'id' => $s->id,
                    'provider' => $s->provider,
                    'status' => $s->status,
                    'externalId' => $s->external_id,
                    'createdAt' => optional($s->created_at)->toIso8601String(),
                ]),
            ],
        ]);
    }

    public function createPlaidLink(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        $userId = $validated['user_id']
            ?? User::query()->where('role', User::ROLE_STUDENT)->where('is_active', true)->orderBy('id')->value('id')
            ?? $actor->id;

        $token = $this->plaid->createLinkToken($userId);
        $session = BankingLinkSession::query()->create([
            'user_id' => $userId,
            'provider' => 'plaid',
            'external_id' => $token['link_token'] ?: null,
            'status' => $token['mode'] === 'live' ? 'link_token_issued' : ($token['mode'] === 'stub' ? 'stub' : 'error'),
            'meta' => $token,
        ]);

        AuditLog::record('Finance', 'Created Plaid link session #'.$session->id, $request, $actor, 'banking_link_sessions:'.$session->id);

        return response()->json([
            'success' => true,
            'message' => $token['note'],
            'data' => [
                'sessionId' => $session->id,
                'mode' => $token['mode'],
                'linkToken' => $token['link_token'],
                'expiration' => $token['expiration'],
            ],
        ], 201);
    }

    public function createDwollaCustomer(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'email' => 'nullable|email',
            'first_name' => 'nullable|string|max:80',
            'last_name' => 'nullable|string|max:80',
        ]);

        $user = ! empty($validated['user_id'])
            ? User::query()->findOrFail($validated['user_id'])
            : User::query()->where('role', User::ROLE_STUDENT)->where('is_active', true)->orderBy('id')->firstOrFail();

        $name = $user->full_name ?: $user->name;
        $parts = preg_split('/\s+/', trim($name), 2) ?: ['Resident', 'User'];
        $result = $this->dwolla->createCustomer(
            $validated['email'] ?? $user->email,
            $validated['first_name'] ?? ($parts[0] ?: 'Resident'),
            $validated['last_name'] ?? ($parts[1] ?? 'User'),
        );

        $session = BankingLinkSession::query()->create([
            'user_id' => $user->id,
            'provider' => 'dwolla',
            'external_id' => $result['customer_id'],
            'status' => $result['mode'] === 'live' ? 'customer_created' : ($result['mode'] === 'stub' ? 'stub' : 'error'),
            'meta' => $result,
        ]);

        AuditLog::record('Finance', 'Created Dwolla customer session #'.$session->id, $request, $actor, 'banking_link_sessions:'.$session->id);

        return response()->json([
            'success' => true,
            'message' => $result['note'],
            'data' => [
                'sessionId' => $session->id,
                'mode' => $result['mode'],
                'customerId' => $result['customer_id'],
                'customerUrl' => $result['customer_url'],
            ],
        ], 201);
    }
}
