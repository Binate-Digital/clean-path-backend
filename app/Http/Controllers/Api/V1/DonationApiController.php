<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DonationApiController extends Controller
{
    public function receipt(string $receiptNo): JsonResponse
    {
        $donation = Donation::query()
            ->where('receipt_number', $receiptNo)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'receiptNo' => $donation->receipt_number,
                'donorName' => $donation->full_name,
                'email' => $donation->email,
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency ?? 'USD',
                'isRecurring' => $donation->is_recurring,
                'status' => $donation->status,
                'date' => optional($donation->created_at)->format('F j, Y'),
                'paymentGateway' => $donation->payment_gateway,
            ],
        ]);
    }

    /**
     * PayPal webhook stub — verifies payload shape and upserts donation status.
     * Full signature verification lands when PAYPAL_WEBHOOK_ID + live credentials are set.
     */
    public function paypalWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $eventType = (string) data_get($payload, 'event_type', 'unknown');
        $resource = data_get($payload, 'resource', []);

        Log::info('PayPal webhook received', [
            'event_type' => $eventType,
            'id' => data_get($payload, 'id'),
        ]);

        $externalTxnId = (string) (
            data_get($resource, 'id')
            ?? data_get($resource, 'supplementary_data.related_ids.order_id')
            ?? data_get($payload, 'id')
            ?? ''
        );

        if ($externalTxnId === '') {
            return response()->json([
                'success' => true,
                'message' => 'Webhook acknowledged (no txn id).',
            ]);
        }

        $amount = (float) (
            data_get($resource, 'amount.value')
            ?? data_get($resource, 'amount.total')
            ?? data_get($resource, 'purchase_units.0.amount.value')
            ?? 0
        );

        $email = (string) (
            data_get($resource, 'payer.email_address')
            ?? data_get($resource, 'payee.email')
            ?? 'donor@unknown.paypal'
        );

        $name = trim(implode(' ', array_filter([
            data_get($resource, 'payer.name.given_name'),
            data_get($resource, 'payer.name.surname'),
        ]))) ?: 'PayPal Donor';

        $status = match (true) {
            Str::contains(Str::lower($eventType), ['completed', 'captured', 'payment.sale.completed']) => 'completed',
            Str::contains(Str::lower($eventType), ['denied', 'failed', 'refunded']) => 'failed',
            default => 'pending',
        };

        $donation = Donation::query()->firstOrNew(['external_txn_id' => $externalTxnId]);

        if (! $donation->exists) {
            $donation->full_name = $name;
            $donation->email = $email;
            $donation->amount = $amount > 0 ? $amount : 0;
            $donation->is_recurring = Str::contains(Str::lower($eventType), ['subscription', 'billing']);
            $donation->payment_gateway = 'paypal';
            $donation->receipt_number = 'CP-'.random_int(100000, 999999);
            $donation->currency = (string) (
                data_get($resource, 'amount.currency_code')
                ?? data_get($resource, 'amount.currency')
                ?? 'USD'
            );
        }

        $donation->status = $status;
        $donation->save();

        return response()->json([
            'success' => true,
            'message' => 'Webhook processed.',
            'data' => [
                'receiptNo' => $donation->receipt_number,
                'status' => $donation->status,
                'externalTxnId' => $donation->external_txn_id,
            ],
        ]);
    }
}
