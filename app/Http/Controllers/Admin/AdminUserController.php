<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

        $users = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => User::ROLES,
        ]);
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
}
