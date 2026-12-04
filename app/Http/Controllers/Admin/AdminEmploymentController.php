<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\EmploymentApplication;
use Illuminate\Http\Request;

class AdminEmploymentController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = EmploymentApplication::query()->with('user:id,name,full_name,email');
        $this->applySearch($query, $request, ['employer', 'role_title', 'status', 'contact_notes']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'applied_on', 'employer', 'created_at'], 'applied_on');

        $applications = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.employment.index', compact('applications'));
    }
}
