<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceivedMail;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'amount' => 'required|numeric|min:5',
            'is_recurring' => 'nullable|boolean',
            'payment_gateway' => 'required|string|in:paypal,card',
            'external_txn_id' => 'nullable|string|max:120',
        ]);

        $donation = Donation::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'amount' => $validated['amount'],
            'currency' => 'USD',
            'is_recurring' => (bool) ($validated['is_recurring'] ?? false),
            'payment_gateway' => $validated['payment_gateway'],
            'external_txn_id' => $validated['external_txn_id'] ?? null,
            'receipt_number' => 'CP-'.random_int(100000, 999999),
            'status' => $validated['payment_gateway'] === 'paypal' ? 'redirected' : 'completed',
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        $treasurer = config('services.cleanpathways.emails.treasurer', 'treasurer@cleanpathways.com');

        try {
            Mail::to($treasurer)->send(new DonationReceivedMail($donation));
        } catch (\Throwable $e) {
            Log::warning('Donation mail failed', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Donation recorded successfully.',
                'donation' => [
                    'id' => $donation->id,
                    'amount' => (float) $donation->amount,
                    'is_recurring' => $donation->is_recurring,
                    'donor_name' => $donation->full_name,
                    'receipt_no' => $donation->receipt_number,
                    'date' => now()->format('F j, Y'),
                ],
                'redirect' => route('testimonials4dc3', [
                    'donation' => 'success',
                    'receipt' => $donation->receipt_number,
                ]),
            ]);
        }

        return redirect()
            ->route('testimonials4dc3', [
                'donation' => 'success',
                'receipt' => $donation->receipt_number,
            ])
            ->with('success', 'Thank you for your donation.');
    }
}
