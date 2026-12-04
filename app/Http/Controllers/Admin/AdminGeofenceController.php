<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\GeofenceDestination;
use Illuminate\Http\Request;

class AdminGeofenceController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = GeofenceDestination::query()->with('user:id,name,full_name,email');
        $this->applySearch($query, $request, ['name', 'category', 'schedule_notes']);
        $this->applyBoolFilter($query, $request, 'is_authorized');
        $this->applyExactFilter($query, $request, 'category');
        $this->applySort($query, $request, ['id', 'name', 'created_at'], 'id');

        $geofences = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.geofences.index', compact('geofences'));
    }
}
