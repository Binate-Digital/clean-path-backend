@extends('layouts.master')

@section('title', 'Community & Recovery Events — Clean Pathways | Davis County & Utah Partners')
@section('description', 'Stay connected with upcoming recovery meetings, community service projects, and partner events across Davis County and Utah.')
@section('active', 'events')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-events">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Community & Faith Gatherings
            </span>
            <span class="hero-glass-pill">
              🏃 Addict II Athlete & Clean Pathways
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Recovery Events & Service Projects
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Community connection is vital for sustained recovery. Clean Pathways organizes weekly service projects, discipleship studies, and integrates feeds from top Utah recovery partners.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#eventsListSection" class="btn btn-accent">View Upcoming Calendar ↓</a>
            <a href="{{ route('applya02c') }}?intent=volunteer" class="btn btn-outline-accent" style="color: #fff; border-color: #fff;">Volunteer with Us</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Events Listing & Partner Feeds -->
    <section class="section" id="eventsListSection">
      <div class="container">
        <div class="events-layout-grid" style="display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 40px;">
          
          <!-- Upcoming Clean Pathways & Partner Events (Requirement 7) -->
          <div>
            <h2 style="margin-bottom: 24px;">Upcoming Events & Gatherings</h2>
            <div id="eventsApiList">
              <!-- Populated via events.js from /api/v1/public/events -->
            </div>
          </div>

          <!-- Partner Sources Sidebar (Requirement 9) -->
          <div>
            <div class="card" style="background: #f8fafc; margin-bottom: 24px;">
              <h3 style="font-size: 1.25rem; margin-bottom: 12px; color: var(--color-primary);">Official Partner Event Portals</h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 16px;">
                Clean Pathways pulls feeds and shares event calendars with these verified Utah and national organizations:
              </p>

              <ul style="list-style: none;">
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.usara.org/events" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>USARA Events</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.recoveryday.org/" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>Utah Recovery Day</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.celebraterecovery.com/groups" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>Celebrate Recovery Utah</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.daviscountyutah.gov/community" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>Davis County Community</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://slco.org/events" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>Salt Lake County Events</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.justserve.org/" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>JustServe Projects</span> <span>↗</span>
                  </a>
                </li>
                <li style="margin-bottom: 10px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                  <a href="https://www.va.gov/outreach-and-events" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>Veteran Outreach Events</span> <span>↗</span>
                  </a>
                </li>
                <li>
                  <a href="https://www.youversion.com/" target="_blank" rel="noopener noreferrer" style="font-weight: 600; display: flex; justify-content: space-between;">
                    <span>YouVersion Reading Plans</span> <span>↗</span>
                  </a>
                </li>
              </ul>
            </div>

            <!-- Student Dashboard Integration Callout (Requirement 7) -->
            <div class="card" style="background: var(--color-primary-subtle); border-color: rgba(20,30,130,0.15);">
              <h4 style="color: var(--color-primary); margin-bottom: 8px;">Student Dashboard Sync</h4>
              <p style="font-size: 0.875rem; color: var(--text-body); margin-bottom: 14px;">
                Mandatory service projects and recovery meetings automatically populate each student's personal calendar in the Clean Pathways Dashboard.
              </p>
              <a href="{{ route('portal-preview') }}" class="btn btn-sm btn-blue">View Portal Calendar Demo →</a>
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

@endsection

@push('scripts')
  <script src="{{ asset('assets/js/events.js') }}"></script>
@endpush
