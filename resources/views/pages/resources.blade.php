@extends('layouts.master')

@section('title', 'Recovery Resources Directory — Clean Pathways | Utah & National Treatment')
@section('description', 'Verified directory of Utah and National addiction treatment centers, sober living homes, veterans assistance, and crisis helplines compiled by Clean Pathways.')
@section('active', 'resources')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-resources">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Community Recovery Network
            </span>
            <span class="hero-glass-pill">
              📍 Utah & Nationwide Directory
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Comprehensive Recovery & Support Directory
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Clean Pathways is committed to helping every person break free from life-controlling circumstances. We have curated verified Utah and National programs to ensure you find the exact help you need.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#resourceDirectorySection" class="btn btn-accent">Browse Directory ↓</a>
            <button class="btn btn-outline-accent trigger-emergency-modal" style="color: #fff; border-color: #fff;">Need Emergency Help?</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Search & Filter Controls -->
    <section class="section" id="resourceDirectorySection" style="padding-top: 0;">
      <div class="container">
        
        <!-- Live Search Input -->
        <div class="resource-search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="resourceSearchInput" placeholder="Search treatment centers, sober living, veterans, or keywords..." aria-label="Search resources">
          </div>
        </div>

        <!-- Category Pills (Requirement 8 & Anthony Lopez Update) -->
        <div class="category-filter-pills">
          <button class="cat-pill active" data-category="all">All Resources</button>
          <button class="cat-pill" data-category="faith-churches">Churches & Faith Communities</button>
          <button class="cat-pill" data-category="treatment">Utah Recovery & Treatment Centers</button>
          <button class="cat-pill" data-category="sober-living">Sober Living Homes</button>
          <button class="cat-pill" data-category="veterans">Veterans Resources</button>
          <button class="cat-pill" data-category="lgbtq">LGBTQ+ Resources</button>
          <button class="cat-pill" data-category="national">National Recovery</button>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
          <div id="resourceCountDisplay" style="font-size: 0.9375rem; color: var(--text-muted); font-weight: 600;">
            Showing verified community resources
          </div>
          <div style="font-size: 0.8125rem; color: var(--text-light);">
            All links open in verified external portals
          </div>
        </div>

        <!-- Dynamic Resource Cards Grid (rendered via resources.js) -->
        <div class="grid-3" id="resourcesGrid">
          <!-- Populated dynamically via resources.js -->
        </div>

        <!-- Davis County Faith Communities & Live RSS/Sermon Feeds Section (Anthony Lopez Update) -->
        <div class="card" id="churchFeedsSection" style="margin-top: 48px; border: 2px solid var(--color-primary); background: #ffffff; padding: 32px; box-shadow: var(--shadow-md);">
          <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
            <div>
              <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px;">
                <span style="background: var(--color-accent-subtle); color: #166534; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                  FAITH & WORSHIP DIRECTORY
                </span>
                <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                  DAVIS COUNTY & VALLEY CAMP
                </span>
              </div>
              <h2 style="font-size: 1.5rem; color: var(--color-primary); margin: 0 0 4px;">
                ⛪ Local Church Feeds & Discipleship Audio Updates
              </h2>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0; max-width: 720px;">
                Stay spiritually grounded during residency. Browse weekly sermon audio, spiritual podcast feeds, and fellowship retreat schedules from partner churches across Davis County and Valley Camp.
              </p>
            </div>
            
            <!-- Church Switcher Dropdown -->
            <div style="min-width: 280px;">
              <label for="churchFeedSelector" style="display: block; font-size: 0.8125rem; font-weight: 700; color: var(--color-primary); margin-bottom: 6px;">
                Select Organization Feed:
              </label>
              <select id="churchFeedSelector" class="form-control" style="border: 2px solid var(--color-primary); font-weight: 600;">
                <option value="elevation">Elevation Church Utah (Clearfield)</option>
                <option value="alpine">Alpine Church (Layton Campus)</option>
                <option value="layton-hills">Layton Hills Baptist Church</option>
                <option value="clearfield">Clearfield Community Church</option>
                <option value="lds">The Church of Jesus Christ of Latter-day Saints</option>
                <option value="valley-camp">Valley Camp (Eden / Ogden Canyon)</option>
              </select>
            </div>
          </div>

          <!-- Active Church Header Card -->
          <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px 20px; margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 8px;">
              <h3 style="font-size: 1.25rem; color: var(--color-primary); margin: 0;" id="selectedChurchTitle">Elevation Church Utah</h3>
              <span class="status-badge-live badge-compliant" id="selectedChurchBadge">Clearfield • Sunday 10:00 AM</span>
            </div>
            <div style="font-size: 0.84rem; color: var(--text-muted); margin-bottom: 8px;" id="selectedChurchMeta">
              <strong>Feed Type:</strong> Podcast & Sermon Audio Feed • <strong>Location:</strong> Clearfield, UT
            </div>
            <div style="font-size: 0.8125rem; color: #4338ca; background: #eef2ff; padding: 6px 12px; border-radius: var(--radius-sm); margin-bottom: 12px;" id="selectedChurchAltNote">
              📡 <strong>Feed / Distribution Alternative:</strong> Apple Podcasts & YouTube Live Sermon Streams
            </div>
            <div>
              <a href="https://elevationchurchutah.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-blue" id="selectedChurchExternalLink">
                Visit Elevation Church Utah Official Website ↗
              </a>
            </div>
          </div>

          <!-- Dynamic Feed Items Display -->
          <div id="churchFeedItemsDisplay">
            <!-- Populated via resources.js -->
          </div>

          <!-- Technical Architecture / Client Note on RSS Feeds -->
          <div style="margin-top: 20px; padding: 12px 16px; background: #f1f5f9; border-radius: var(--radius-sm); font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px;">
            <span>ℹ️</span>
            <span>
              <strong>Technical RSS Note for Anthony Lopez:</strong> For churches that do not provide open XML/RSS syndication endpoints, automated audio streams, Apple Podcast feeds, and verified media library links are gracefully integrated as permanent working alternatives.
            </span>
          </div>
        </div>

        <!-- Helplines Callout Box -->
        <div class="card" style="margin-top: 60px; background: #fff1f2; border: 2px solid #fecdd3; text-align: center; padding: 36px;">
          <h3 style="color: #be123c; margin-bottom: 12px;">Need Immediate Crisis Intervention?</h3>
          <p style="color: #9f1239; max-width: 650px; margin: 0 auto 20px;">
            If you or a loved one is in imminent danger of relapse, self-harm, or severe medical withdrawal, please do not wait. Reach out immediately.
          </p>
          <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
            <a href="tel:988" class="btn btn-accent">Call 988 Lifeline</a>
            <a href="tel:18002738255" class="btn btn-blue">Call Utah CrisisLine</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-blue">Contact Clean Pathways Office</a>
          </div>
        </div>

      </div>
    </section>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/resources.js') }}"></script>
@endpush
