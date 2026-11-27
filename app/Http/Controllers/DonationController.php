<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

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
        ]);

        $donation = Donation::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'amount' => $validated['amount'],
            'is_recurring' => (bool) ($validated['is_recurring'] ?? false),
            'payment_gateway' => $validated['payment_gateway'],
            'receipt_number' => 'CP-'.random_int(100000, 999999),
            'status' => $validated['payment_gateway'] === 'paypal' ? 'redirected' : 'completed',
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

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
                'redirect' => route('testimonials4dc3', ['donation' => 'success']),
            ]);
        }

        return redirect()
            ->route('testimonials4dc3', ['donation' => 'success'])
            ->with('success', 'Thank you for your donation.');
    }
}
