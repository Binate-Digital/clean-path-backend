<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        if (filled($request->input('website_url_trap'))) {
            return response()->json(['success' => true], 200);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:100',
            'message' => 'required|string',
            'privacy_consent' => 'accepted',
        ]);

        unset($validated['privacy_consent']);

        $message = ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status' => 'new',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent securely.',
                'id' => $message->id,
            ]);
        }

        return back()->with('success', 'Your message has been sent securely.');
    }
}
