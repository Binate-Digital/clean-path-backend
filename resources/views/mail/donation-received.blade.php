A new Clean Pathways donation was recorded.

Receipt: {{ $donation->receipt_number }}
Donor: {{ $donation->full_name }} <{{ $donation->email }}>
Amount: ${{ number_format((float) $donation->amount, 2) }} {{ $donation->currency ?? 'USD' }}
Recurring: {{ $donation->is_recurring ? 'Yes' : 'No' }}
Gateway: {{ $donation->payment_gateway }}
Status: {{ $donation->status }}
Date: {{ $donation->created_at }}

PayPal payouts / notifications for completed card payments are configured in the PayPal Business account that owns hosted button ID {{ config('services.paypal.hosted_button_id') }}.
This email is the Clean Pathways internal ledger notice (treasurer inbox).
