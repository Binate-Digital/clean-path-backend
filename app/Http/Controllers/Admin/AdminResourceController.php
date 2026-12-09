<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\ResourceItem;
use Illuminate\Http\Request;

class AdminResourceController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public function index(Request $request)
    {
        $query = ResourceItem::query();
        $this->applySearch($query, $request, ['name', 'description', 'category', 'category_label']);
        $this->applyExactFilter($query, $request, 'category');
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'name', 'sort_order', 'created_at'], 'sort_order', 'asc');

        $resources = $query->paginate($this->perPage($request))->withQueryString();
        $categories = ResourceItem::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.resources.index', compact('resources', 'categories'));
    }

    public function create()
    {
        return view('admin.resources.form', ['resource' => new ResourceItem(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $resource = ResourceItem::query()->create($this->validated($request));

        return $this->adminSuccess($request, 'Resource created.', route('admin.resources.index'));
    }

    public function edit(ResourceItem $resource)
    {
        return view('admin.resources.form', compact('resource'));
    }

    public function update(Request $request, ResourceItem $resource)
    {
        $resource->update($this->validated($request));

        return $this->adminSuccess($request, 'Resource updated.', route('admin.resources.index'));
    }

    public function destroy(Request $request, ResourceItem $resource)
    {
        $resource->delete();

        return $this->adminSuccess($request, 'Resource deleted.', route('admin.resources.index'));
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
