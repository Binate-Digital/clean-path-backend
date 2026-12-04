<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\ChurchFeedItem;
use App\Models\ChurchFeedSource;
use Illuminate\Http\Request;

class AdminChurchFeedController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $sourcesQuery = ChurchFeedSource::query()->withCount('items');
        $this->applySearch($sourcesQuery, $request, ['slug', 'name', 'location', 'feed_type']);
        $this->applySort($sourcesQuery, $request, ['slug', 'name'], 'name', 'asc');
        $sources = $sourcesQuery->paginate($this->perPage($request, 15), ['*'], 'sources_page')->withQueryString();

        $itemsQuery = ChurchFeedItem::query()->with('source');
        $this->applySearch($itemsQuery, $request, ['title', 'speaker', 'series', 'summary']);
        $this->applyExactFilter($itemsQuery, $request, 'church_slug');
        $this->applySort($itemsQuery, $request, ['id', 'published_at', 'title'], 'published_at');
        $items = $itemsQuery->paginate($this->perPage($request), ['*'], 'items_page')->withQueryString();

        $churchSlugs = ChurchFeedSource::query()->orderBy('name')->get(['slug', 'name']);

        return view('admin.church-feeds.index', compact('sources', 'items', 'churchSlugs'));
    }
}
