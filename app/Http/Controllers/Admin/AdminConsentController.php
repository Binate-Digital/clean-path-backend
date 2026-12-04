<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\MutualConsent;
use Illuminate\Http\Request;

class AdminConsentController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = MutualConsent::query()->with([
            'student:id,name,full_name,email',
            'viewer:id,name,full_name,email',
            'caseManager:id,name,full_name,email',
        ]);
        $this->applySearch($query, $request, ['resource_type', 'notes']);
        $this->applyExactFilter($query, $request, 'resource_type');
        $this->applySort($query, $request, ['id', 'created_at', 'student_approved_at'], 'id');

        $consents = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.consents.index', compact('consents'));
    }
}
