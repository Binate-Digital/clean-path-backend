<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public function index(Request $request)
    {
        $query = User::query();

        $this->applySearch($query, $request, ['name', 'full_name', 'email', 'username', 'phone']);
        $this->applyExactFilter($query, $request, 'role');
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applyExactFilter($query, $request, 'enrollment_status');
        $this->applyExactFilter($query, $request, 'safety_phase');
        $this->applySort($query, $request, ['id', 'full_name', 'email', 'role', 'last_login_at', 'created_at'], 'id');

        $users = $query
            ->select([
                'id',
                'name',
                'full_name',
                'email',
                'role',
                'is_active',
                'safety_phase',
                'last_login_at',
            ])
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email',
            'username' => 'required|string|max:60|alpha_dash|unique:users,username',
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::in(User::ROLES)],
            'phone' => 'nullable|string|max:40',
            'access_scope_label' => 'nullable|string|max:160',
            'is_active' => 'nullable|boolean',
        ]);

        $phase = $validated['role'] === User::ROLE_STUDENT ? 1 : 2;

        $user = User::query()->create([
            'name' => $validated['name'],
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'access_scope_label' => $validated['access_scope_label'] ?: $this->defaultScope($validated['role']),
            'is_active' => $request->boolean('is_active', true),
            'enrollment_status' => 'active',
            'safety_phase' => $phase,
            'curfew_time' => User::curfewForPhase($phase),
            'token_version' => 1,
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        return $this->adminSuccess($request, 'Portal user created.', route('admin.users.show', $user));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
            'is_active' => 'required|boolean',
            'enrollment_status' => 'nullable|string|max:40',
            'safety_phase' => 'nullable|integer|min:1|max:5',
            'access_scope_label' => 'nullable|string|max:160',
            'phone' => 'nullable|string|max:40',
        ]);

        if (isset($validated['safety_phase'])) {
            $validated['curfew_time'] = User::curfewForPhase((int) $validated['safety_phase']);
        }

        $user->fill($validated)->save();

        return $this->adminSuccess($request, 'Portal user updated.');
    }

    private function defaultScope(string $role): string
    {
        return match ($role) {
            User::ROLE_DIRECTOR => 'Full administrative access',
            User::ROLE_STAFF => 'Case management & mutual consent',
            User::ROLE_BOARD => 'Governance only — no clinical records',
            User::ROLE_MENTOR => 'Consent-gated curriculum/reflections',
            User::ROLE_PARTNER => 'Two-way clinical document exchange',
            User::ROLE_PROBATION => 'Clinical oversight access',
            default => 'Own records & coursework',
        };
    }
}
