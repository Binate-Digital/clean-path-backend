<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\EventItem;
use Illuminate\Http\Request;

class AdminEventController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = EventItem::query()->withCount('rsvps');
        $this->applySearch($query, $request, ['title', 'location_label', 'partner_source', 'description']);
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applyBoolFilter($query, $request, 'is_mandatory_for_students');
        $this->applySort($query, $request, ['id', 'title', 'event_date', 'created_at'], 'event_date', 'desc');

        $events = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new EventItem]);
    }

    public function store(Request $request)
    {
        $event = EventItem::query()->create($this->validated($request));

        return redirect()->route('admin.events.show', $event)->with('status', 'Event created.');
    }

    public function show(EventItem $event)
    {
        $event->loadCount('rsvps');

        return view('admin.events.show', compact('event'));
    }

    public function edit(EventItem $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, EventItem $event)
    {
        $event->update($this->validated($request));

        return redirect()->route('admin.events.show', $event)->with('status', 'Event updated.');
    }

    public function destroy(EventItem $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'partner_source' => 'nullable|string|max:120',
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
            'time_range_label' => 'nullable|string|max:120',
            'location_label' => 'nullable|string|max:200',
            'external_url' => 'nullable|url|max:500',
        ]);

        $data['is_mandatory_for_students'] = $request->boolean('is_mandatory_for_students');
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
