<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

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
            'motivation' => 'nullable|string',
            'volunteer_types' => 'nullable|array',
            'availability' => 'nullable|string|max:255',
            'volunteer_background' => 'nullable|string',
            'position_interest' => 'nullable|string|max:255',
            'experience' => 'nullable|string',
            'professional_background' => 'nullable|string|max:255',
            'expertise' => 'nullable|string|max:100',
            'board_experience' => 'nullable|string',
            'board_motivation' => 'nullable|string',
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
