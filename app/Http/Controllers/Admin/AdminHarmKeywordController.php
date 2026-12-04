<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\HarmKeyword;
use Illuminate\Http\Request;

class AdminHarmKeywordController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public function index(Request $request)
    {
        $query = HarmKeyword::query()->with('createdBy:id,name,full_name,email');
        $this->applySearch($query, $request, ['term']);
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'term', 'created_at'], 'term', 'asc');

        $keywords = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.harm-keywords.index', compact('keywords'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'term' => 'required|string|max:120|unique:harm_keywords,term',
            'is_active' => 'nullable|boolean',
        ]);

        HarmKeyword::query()->create([
            'term' => $validated['term'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return $this->adminSuccess($request, 'Keyword added.');
    }

    public function update(Request $request, HarmKeyword $harm_keyword)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $harm_keyword->update($validated);

        return $this->adminSuccess($request, 'Keyword updated.');
    }

    public function destroy(Request $request, HarmKeyword $harm_keyword)
    {
        $harm_keyword->delete();

        return $this->adminSuccess($request, 'Keyword deleted.');
    }
}
