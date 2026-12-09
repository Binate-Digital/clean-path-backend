@extends('admin.layouts.app')

@section('title', 'Site Settings — Clean Pathways Admin')
@section('nav', 'settings')
@section('heading', 'Site Settings')

@section('content')
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>Public site controls</h2>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="admin-form-grid" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Board recruiting</label>
        <select name="board_recruiting" class="form-control">
          <option value="open" @selected(old('board_recruiting', $board['status'] ?? '') === 'open')>Open</option>
          <option value="closed" @selected(old('board_recruiting', $board['status'] ?? '') === 'closed')>Closed</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Hiring status</label>
        <select name="hiring_status" class="form-control">
          <option value="actively_hiring" @selected(old('hiring_status', $hiring['status'] ?? '') === 'actively_hiring')>Actively hiring</option>
          <option value="not_hiring" @selected(old('hiring_status', $hiring['status'] ?? '') === 'not_hiring')>Not hiring</option>
        </select>
      </div>

      <div class="form-group" style="grid-column:1/-1; margin-top:4px;">
        <h2 style="margin:0;">Public stats</h2>
        <p style="color:var(--text-muted);margin:6px 0 0;font-size:0.875rem;">Shown on the public website homepage / stats API.</p>
      </div>

      <div class="form-group">
        <label class="form-label">Legacy students</label>
        <input type="number" min="0" name="legacy_students" class="form-control" value="{{ old('legacy_students', $stats['legacyStudents'] ?? 0) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Drug-free %</label>
        <input type="number" min="0" max="100" name="drug_free_pct" class="form-control" value="{{ old('drug_free_pct', $stats['drugFreePct'] ?? 0) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Established year</label>
        <input type="number" min="1900" max="2100" name="est_year" class="form-control" value="{{ old('est_year', $stats['estYear'] ?? date('Y')) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Support hours</label>
        <input type="text" name="support_hours" class="form-control" value="{{ old('support_hours', $stats['supportHours'] ?? '24/7') }}" required>
      </div>

      <div class="form-actions">
        <button class="btn btn-accent" type="submit">Save settings</button>
      </div>
    </form>
  </div>

  <div class="admin-panel-card admin-dt">
    <h2>Current settings</h2>
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr><th>Setting</th><th>Value</th><th>Updated</th></tr></thead>
      <tbody>
      @forelse($settings as $setting)
        <tr>
          <td>{{ $setting->label() }}</td>
          <td>{{ $setting->displayValue() }}</td>
          <td>{{ optional($setting->updated_at)->diffForHumans() ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="3" class="admin-dt-empty">No settings.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>
@endsection
