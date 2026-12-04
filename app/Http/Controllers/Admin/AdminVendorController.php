<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AdminVendorController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public function index(Request $request)
    {
        $query = Vendor::query()->with('createdBy:id,name,full_name,email');
        $this->applySearch($query, $request, ['name', 'category', 'ein', 'payment_terms', 'status']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'name', 'status', 'created_at'], 'id');

        $vendors = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function show(Vendor $vendor)
    {
        $vendor->load(['createdBy:id,name,full_name,email', 'proposals' => fn ($q) => $q->orderByDesc('id')->limit(20)]);

        return view('admin.vendors.show', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:60',
            'is_active' => 'required|boolean',
        ]);

        $vendor->update($validated);

        return $this->adminSuccess($request, 'Vendor updated.');
    }
}
