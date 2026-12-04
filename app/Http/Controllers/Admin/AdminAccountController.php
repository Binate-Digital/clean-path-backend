<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AdminAccountController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = Admin::query();
        $this->applySearch($query, $request, ['name', 'email']);
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'name', 'email', 'last_login_at', 'created_at'], 'id');

        $admins = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.admins.index', compact('admins'));
    }

    public function show(Admin $admin)
    {
        return view('admin.admins.show', compact('admin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:admins,email',
            'password' => ['required', Password::defaults()],
            'is_active' => 'nullable|boolean',
        ]);

        Admin::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => $validated['is_active'] ?? true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.admins.index')->with('status', 'Admin account created.');
    }

    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:admins,email,'.$admin->id,
            'is_active' => 'required|boolean',
            'password' => ['nullable', Password::defaults()],
        ]);

        if (Auth::guard('admin')->id() === $admin->id && ! $validated['is_active']) {
            return back()->withErrors(['is_active' => 'You cannot deactivate your own account.']);
        }

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->is_active = $validated['is_active'];
        if (! empty($validated['password'])) {
            $admin->password = $validated['password'];
        }
        $admin->save();

        return back()->with('status', 'Admin account updated.');
    }
}
