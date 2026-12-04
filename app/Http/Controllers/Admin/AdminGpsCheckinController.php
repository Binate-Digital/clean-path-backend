<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\GpsCheckin;
use Illuminate\Http\Request;

class AdminGpsCheckinController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = GpsCheckin::query()->with('user:id,name,full_name,email');
        $this->applySearch($query, $request, ['source', 'note']);
        $this->applyBoolFilter($query, $request, 'curfew_compliant');
        $this->applySort($query, $request, ['id', 'checked_in_at', 'created_at'], 'checked_in_at');

        $checkins = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.gps-checkins.index', compact('checkins'));
    }
}
