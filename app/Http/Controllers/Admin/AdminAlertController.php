<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\PortalAlert;
use Illuminate\Http\Request;

class AdminAlertController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = PortalAlert::query()->with(['student:id,name,full_name,email', 'triggeredBy:id,name,full_name,email']);
        $this->applySearch($query, $request, ['alert_type', 'severity', 'message', 'delivery_status']);
        $this->applyExactFilter($query, $request, 'alert_type');
        $this->applyExactFilter($query, $request, 'severity');
        $this->applyExactFilter($query, $request, 'delivery_status');
        $this->applySort($query, $request, ['id', 'dispatched_at', 'created_at', 'severity'], 'id');

        $alerts = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.alerts.index', compact('alerts'));
    }

    public function show(PortalAlert $alert)
    {
        $alert->load(['student:id,name,full_name,email', 'triggeredBy:id,name,full_name,email']);

        return view('admin.alerts.show', compact('alert'));
    }
}
