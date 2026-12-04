<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\EventItem;
use App\Models\EventRsvp;
use Illuminate\Http\Request;

class AdminEventRsvpController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = EventRsvp::query()->with('event:id,title');
        $this->applySearch($query, $request, ['full_name', 'email', 'phone', 'notes']);
        $this->applyExactFilter($query, $request, 'event_id');
        $this->applySort($query, $request, ['id', 'full_name', 'created_at'], 'created_at');

        $rsvps = $query->paginate($this->perPage($request))->withQueryString();
        $events = EventItem::query()->orderBy('title')->get(['id', 'title']);

        return view('admin.event-rsvps.index', compact('rsvps', 'events'));
    }
}
