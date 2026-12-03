<?php

namespace Database\Seeders;

use App\Models\ChurchFeedItem;
use App\Models\ChurchFeedSource;
use App\Models\EventItem;
use App\Models\ResourceItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PublicContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedResources();
        $this->seedChurchFeeds();
        $this->seedEvents();
    }

    private function seedResources(): void
    {
        $path = database_path('data/resources.json');
        if (! is_file($path)) {
            return;
        }

        $items = json_decode((string) file_get_contents($path), true) ?: [];
        ResourceItem::query()->delete();

        foreach ($items as $index => $item) {
            ResourceItem::create([
                'name' => $item['name'],
                'category' => $item['category'],
                'category_label' => $item['categoryLabel'],
                'description' => $item['desc'],
                'url' => $item['url'],
                'badge' => $item['badge'] ?? null,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function seedChurchFeeds(): void
    {
        $path = database_path('data/church_feeds.json');
        if (! is_file($path)) {
            return;
        }

        $feeds = json_decode((string) file_get_contents($path), true) ?: [];
        ChurchFeedItem::query()->delete();
        ChurchFeedSource::query()->delete();

        foreach ($feeds as $slug => $feed) {
            ChurchFeedSource::create([
                'slug' => $slug,
                'name' => $feed['name'],
                'location' => $feed['location'],
                'feed_type' => $feed['feedType'],
                'feed_url' => $feed['feedUrl'] ?? null,
                'alternative_note' => $feed['alternativeNote'] ?? null,
                'website_url' => $feed['website'],
                'badge' => $feed['badge'] ?? null,
            ]);

            foreach ($feed['items'] ?? [] as $item) {
                ChurchFeedItem::create([
                    'church_slug' => $slug,
                    'title' => $item['title'],
                    'series' => $item['series'] ?? null,
                    'speaker' => $item['speaker'] ?? null,
                    'published_label' => $item['date'] ?? null,
                    'published_at' => null,
                    'summary' => $item['summary'] ?? null,
                    'duration' => $item['duration'] ?? null,
                    'audio_or_media_url' => null,
                ]);
            }
        }
    }

    private function seedEvents(): void
    {
        EventItem::query()->delete();

        $events = [
            [
                'title' => 'Davis County Community Cleanup & Park Restoration',
                'partner_source' => 'Clean Pathways House Event',
                'description' => 'Join Clean Pathways students and local volunteers for a morning of service, fellowship, and landscaping at Kaysville Community Park.',
                'event_date' => Carbon::now()->next('Saturday')->setTime(9, 0),
                'time_range_label' => '9:00 AM – 1:00 PM MDT',
                'location_label' => 'Kaysville, UT',
                'is_mandatory_for_students' => true,
                'external_url' => null,
            ],
            [
                'title' => 'USARA Utah Statewide Recovery Community Gathering',
                'partner_source' => 'USARA Recovery Partner',
                'description' => 'Celebrating freedom from addiction with live speakers, peer recovery coaches, and family support workshops.',
                'event_date' => Carbon::now()->addWeeks(2)->setTime(18, 30),
                'time_range_label' => '6:30 PM MDT',
                'location_label' => 'Salt Lake City & Online Stream',
                'is_mandatory_for_students' => false,
                'external_url' => 'https://myusara.com',
            ],
            [
                'title' => 'Addict II Athlete Saturday Morning Run',
                'partner_source' => 'Addict II Athlete Partner',
                'description' => 'Group fitness and recovery fellowship run. All fitness levels welcome; shoes and water bottle recommended.',
                'event_date' => Carbon::now()->next('Saturday')->addWeek()->setTime(7, 0),
                'time_range_label' => '7:00 AM – 8:30 AM MDT',
                'location_label' => 'Layton Trailhead',
                'is_mandatory_for_students' => false,
                'external_url' => null,
            ],
            [
                'title' => 'Men\'s Discipleship Study Night',
                'partner_source' => 'Clean Pathways House Event',
                'description' => 'Weekly biblical study and peer accountability for residents and community volunteers.',
                'event_date' => Carbon::now()->next('Wednesday')->setTime(19, 0),
                'time_range_label' => '7:00 PM – 8:30 PM MDT',
                'location_label' => 'Clean Pathways Residence',
                'is_mandatory_for_students' => true,
                'external_url' => null,
            ],
        ];

        foreach ($events as $event) {
            EventItem::create([
                ...$event,
                'is_active' => true,
            ]);
        }
    }
}
