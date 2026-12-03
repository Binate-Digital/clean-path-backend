<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageRoutedMail;
use App\Models\ContactMessage;
use App\Support\ContactRouting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        if (filled($request->input('website_url_trap'))) {
            return response()->json(['success' => true], 200);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|in:admissions,family,volunteer,donation,director',
            'message' => 'required|string|max:5000',
            'privacy_consent' => 'accepted',
        ]);

        unset($validated['privacy_consent']);

        $routedTo = ContactRouting::emailForSubject($validated['subject']);

        $message = ContactMessage::create([
            ...$validated,
            'phone' => $validated['phone'] ?? '',
            'routed_to_email' => $routedTo,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status' => 'new',
        ]);

        try {
            Mail::to($routedTo)->send(new ContactMessageRoutedMail($message));
        } catch (\Throwable $e) {
            Log::warning('Contact mail failed', [
                'contact_id' => $message->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent securely.',
                'id' => $message->id,
                'routed_to' => $routedTo,
            ]);
        }

        return back()->with('success', 'Your message has been sent securely.');
    }
}
