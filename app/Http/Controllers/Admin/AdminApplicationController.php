<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminApplicationController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public const STATUSES = ['pending', 'reviewed', 'accepted', 'rejected', 'waitlisted'];

    public function index(Request $request)
    {
        $query = Application::query();
        $this->applySearch($query, $request, ['full_name', 'email', 'phone']);
        $this->applyExactFilter($query, $request, 'role');
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'full_name', 'role', 'status', 'created_at'], 'created_at');

        $applications = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Application $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $application->update($validated);

        return $this->adminSuccess($request, 'Application status updated.');
    }
}
