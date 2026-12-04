<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\ResourceItem;
use Illuminate\Http\Request;

class AdminResourceController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = ResourceItem::query();
        $this->applySearch($query, $request, ['name', 'description', 'category', 'category_label']);
        $this->applyExactFilter($query, $request, 'category');
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'name', 'sort_order', 'created_at'], 'sort_order', 'asc');

        $resources = $query->paginate($this->perPage($request))->withQueryString();
        $categories = ResourceItem::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.resources.index', compact('resources', 'categories'));
    }

    public function create()
    {
        return view('admin.resources.form', ['resource' => new ResourceItem(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $resource = ResourceItem::query()->create($this->validated($request));

        return redirect()->route('admin.resources.index')->with('status', 'Resource created.');
    }

    public function edit(ResourceItem $resource)
    {
        return view('admin.resources.form', compact('resource'));
    }

    public function update(Request $request, ResourceItem $resource)
    {
        $resource->update($this->validated($request));

        return redirect()->route('admin.resources.index')->with('status', 'Resource updated.');
    }

    public function destroy(ResourceItem $resource)
    {
        $resource->delete();

        return redirect()->route('admin.resources.index')->with('status', 'Resource deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'category' => 'nullable|string|max:80',
            'category_label' => 'nullable|string|max:120',
            'description' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'badge' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
