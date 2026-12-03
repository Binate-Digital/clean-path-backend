<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationSubmittedMail;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|string|in:student,volunteer,employee,board',
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'housing_situation' => 'nullable|string|max:100',
            'sobriety_status' => 'nullable|string|max:255',
            'has_ged' => 'nullable|string|in:yes,no',
            'employment_status' => 'nullable|string|max:100',
            'motivation' => 'nullable|string|max:5000',
            'volunteer_types' => 'nullable|array',
            'availability' => 'nullable|string|max:255',
            'volunteer_background' => 'nullable|string|max:5000',
            'position_interest' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:5000',
            'professional_background' => 'nullable|string|max:255',
            'expertise' => 'nullable|string|max:100',
            'board_experience' => 'nullable|string|max:5000',
            'board_motivation' => 'nullable|string|max:5000',
            'privacy_consent' => 'accepted',
            'truthfulness_consent' => 'accepted',
        ]);

        unset($validated['privacy_consent'], $validated['truthfulness_consent']);

        $application = Application::create([
            ...$validated,
            'volunteer_types' => $validated['volunteer_types'] ?? [],
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status' => 'pending',
        ]);

        $admissionsInbox = config('services.cleanpathways.emails.admissions', 'admissions@cleanpathways.com');

        try {
            Mail::to($admissionsInbox)->send(new ApplicationSubmittedMail($application));
        } catch (\Throwable $e) {
            Log::warning('Application mail failed', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully.',
                'id' => $application->id,
            ]);
        }

        return back()->with('success', 'Application submitted successfully.');
    }
}
