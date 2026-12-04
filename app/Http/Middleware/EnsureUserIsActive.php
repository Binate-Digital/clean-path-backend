<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && (! $user->is_active || $user->enrollment_status === 'anonymized')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $user->enrollment_status === 'anonymized'
                ? 'This account has been anonymized and can no longer sign in.'
                : 'This account has been deactivated.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 403);
            }

            return redirect()
                ->route('login')
                ->withErrors(['email' => $message]);
        }

        if ($user && (int) $request->session()->get('auth_token_version', $user->token_version) !== (int) $user->token_version) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your session was revoked. Please sign in again.',
                ], 401);
            }

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Your session was revoked. Please sign in again.']);
        }

        return $next($request);
    }
}
