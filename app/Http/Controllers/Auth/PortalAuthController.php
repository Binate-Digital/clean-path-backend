<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PortalAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('portal');
        }

        return view('pages.login');
    }

    public function showRegister(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('portal');
        }

        return view('pages.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email',
            'username' => 'required|string|max:60|alpha_dash|unique:users,username',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => User::ROLE_STUDENT,
            'access_scope_label' => 'Own records & coursework',
            'is_active' => true,
            'enrollment_status' => 'active',
            'safety_phase' => 1,
            'curfew_time' => User::curfewForPhase(1),
            'token_version' => 1,
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('auth_token_version', (int) $user->token_version);

        AuditLog::record('Auth', 'Portal self-registration', $request, $user, 'register', 'Success');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Account created successfully.',
                'data' => $user->toPortalArray(),
                'redirect' => route('portal'),
            ]);
        }

        return redirect()->route('portal');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
            'remember' => 'nullable|boolean',
        ]);

        $login = trim($credentials['email']);
        $password = $credentials['password'];
        $remember = (bool) ($credentials['remember'] ?? false);

        $user = User::query()
            ->where(function ($query) use ($login) {
                $query->where('email', $login)
                    ->orWhere('username', $login);
            })
            ->first();

        $passwordValid = $user && Hash::check($password, $user->getRawOriginal('password'));

        if (! $passwordValid) {
            AuditLog::record('Auth', 'Failed portal login attempt for '.$login, $request, null, 'login', 'Failure');

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        if (! $user->is_active || $user->enrollment_status === 'anonymized') {
            throw ValidationException::withMessages([
                'email' => $user->enrollment_status === 'anonymized'
                    ? 'This account has been anonymized and can no longer sign in.'
                    : 'This account has been deactivated.',
            ]);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('auth_token_version', (int) $user->token_version);

        $user->forceFill(['last_login_at' => now()])->save();

        AuditLog::record('Auth', 'Portal login successful', $request, $user, 'login', 'Success');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Signed in successfully.',
                'data' => $user->toPortalArray(),
                'redirect' => route('portal'),
            ]);
        }

        return redirect()->intended(route('portal'));
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            AuditLog::record('Auth', 'Portal logout', $request, $user, 'logout', 'Success');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Signed out successfully.',
                'redirect' => route('login'),
            ]);
        }

        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('pages.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        AuditLog::record(
            'Auth',
            'Password reset link requested for '.$request->input('email'),
            $request,
            $request->user(),
            'password_reset',
            $status === Password::RESET_LINK_SENT ? 'Success' : 'Failure'
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $status === Password::RESET_LINK_SENT,
                'message' => __($status),
            ], $status === Password::RESET_LINK_SENT ? 200 : 422);
        }

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('pages.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    'token_version' => ((int) $user->token_version) + 1,
                ])->save();
            }
        );

        AuditLog::record(
            'Auth',
            'Password reset attempt for '.$request->input('email'),
            $request,
            null,
            'password_reset',
            $status === Password::PASSWORD_RESET ? 'Success' : 'Failure'
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $status === Password::PASSWORD_RESET,
                'message' => __($status),
                'redirect' => route('login'),
            ], $status === Password::PASSWORD_RESET ? 200 : 422);
        }

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
