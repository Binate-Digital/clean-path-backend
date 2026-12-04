@php
  $navActive = $navActive ?? '';
  $groups = [
    'Overview' => [
      ['dashboard', 'Dashboard', route('admin.dashboard')],
      ['ops', 'Ops status', route('admin.ops.index')],
      ['settings', 'Site settings', route('admin.settings.index')],
    ],
    'Public site' => [
      ['applications', 'Applications', route('admin.applications.index')],
      ['contacts', 'Contacts', route('admin.contacts.index')],
      ['donations', 'Donations', route('admin.donations.index')],
      ['events', 'Events', route('admin.events.index')],
      ['event-rsvps', 'Event RSVPs', route('admin.event-rsvps.index')],
      ['resources', 'Resources', route('admin.resources.index')],
      ['church-feeds', 'Church feeds', route('admin.church-feeds.index')],
    ],
    'People' => [
      ['users', 'Portal users', route('admin.users.index')],
      ['family-support', 'Family support', route('admin.family-support.index')],
    ],
    'Portal ops' => [
      ['documents', 'Documents', route('admin.documents.index')],
      ['journals', 'Journals', route('admin.journals.index')],
      ['harm-keywords', 'Harm keywords', route('admin.harm-keywords.index')],
      ['alerts', 'Alerts', route('admin.alerts.index')],
      ['coursework', 'Coursework', route('admin.coursework.index')],
      ['consents', 'Consents', route('admin.consents.index')],
      ['employment', 'Employment', route('admin.employment.index')],
      ['certificates', 'Certificates', route('admin.certificates.index')],
      ['partner-documents', 'Partner docs', route('admin.partner-documents.index')],
      ['badges', 'Badges', route('admin.badges.index')],
    ],
    'Safety & finance' => [
      ['gps-checkins', 'GPS check-ins', route('admin.gps-checkins.index')],
      ['geofences', 'Geofences', route('admin.geofences.index')],
      ['vendors', 'Vendors', route('admin.vendors.index')],
      ['proposals', 'Proposals', route('admin.proposals.index')],
    ],
    'Board' => [
      ['board-meetings', 'Meetings', route('admin.board-meetings.index')],
      ['board-resolutions', 'Resolutions', route('admin.board-resolutions.index')],
    ],
    'Compliance' => [
      ['audit-logs', 'Audit logs', route('admin.audit-logs.index')],
    ],
  ];
@endphp

<nav class="admin-nav">
  @foreach ($groups as $label => $items)
    <div class="admin-nav-group">
      <div class="admin-nav-label">{{ $label }}</div>
      @foreach ($items as [$key, $text, $url])
        <a href="{{ $url }}" class="{{ $navActive === $key ? 'is-active' : '' }}">{{ $text }}</a>
      @endforeach
    </div>
  @endforeach
</nav>
