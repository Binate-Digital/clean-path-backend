<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ChurchFeedSource;
use App\Models\EventItem;
use App\Models\EventRsvp;
use App\Models\ResourceItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    public function resources(): JsonResponse
    {
        $items = ResourceItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (ResourceItem $item) => [
                'name' => $item->name,
                'category' => $item->category,
                'categoryLabel' => $item->category_label,
                'desc' => $item->description,
                'url' => $item->url,
                'badge' => $item->badge,
            ]);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function churchFeeds(): JsonResponse
    {
        $sources = ChurchFeedSource::query()
            ->with(['items' => fn ($q) => $q->orderByDesc('published_at')->orderBy('id')])
            ->orderBy('name')
            ->get();

        $payload = [];
        foreach ($sources as $source) {
            $payload[$source->slug] = [
                'name' => $source->name,
                'location' => $source->location,
                'feedType' => $source->feed_type,
                'feedUrl' => $source->feed_url,
                'alternativeNote' => $source->alternative_note,
                'website' => $source->website_url,
                'badge' => $source->badge,
                'items' => $source->items->map(fn ($item) => [
                    'title' => $item->title,
                    'series' => $item->series,
                    'speaker' => $item->speaker,
                    'date' => $item->published_label,
                    'summary' => $item->summary,
                    'duration' => $item->duration,
                    'mediaUrl' => $item->audio_or_media_url,
                ])->values(),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $payload,
        ]);
    }

    public function events(): JsonResponse
    {
        $events = EventItem::query()
            ->where('is_active', true)
            ->where('event_date', '>=', now()->subDay())
            ->orderBy('event_date')
            ->get()
            ->map(fn (EventItem $event) => [
                'id' => $event->id,
                'title' => $event->title,
                'partnerSource' => $event->partner_source,
                'description' => $event->description,
                'eventDate' => $event->event_date->toIso8601String(),
                'month' => strtoupper($event->event_date->format('M')),
                'day' => $event->event_date->format('d'),
                'timeRange' => $event->time_range_label,
                'location' => $event->location_label,
                'isMandatoryForStudents' => $event->is_mandatory_for_students,
                'externalUrl' => $event->external_url,
            ]);

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    public function rsvp(Request $request, int $eventId): JsonResponse
    {
        $event = EventItem::query()
            ->where('is_active', true)
            ->findOrFail($eventId);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $rsvp = EventRsvp::create([
            ...$validated,
            'event_id' => $event->id,
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'RSVP recorded. Thank you for joining us.',
            'data' => [
                'id' => $rsvp->id,
                'eventId' => $event->id,
                'eventTitle' => $event->title,
            ],
        ], 201);
    }
}
