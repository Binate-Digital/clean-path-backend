<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\FamilySupportContact;
use Illuminate\Http\Request;

class AdminFamilySupportController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = FamilySupportContact::query()->with('resident:id,name,full_name,email');
        $this->applySearch($query, $request, ['first_name', 'last_name', 'role_label', 'phone', 'notes']);
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'last_name', 'next_appointment_at', 'created_at'], 'id');

        $contacts = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.family-support.index', compact('contacts'));
    }
}
