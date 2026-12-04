@extends('admin.layouts.app')

@section('title', 'Application — Clean Pathways Admin')
@section('nav', 'applications')
@section('heading', 'Application Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.applications.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $application->full_name }} <span class="admin-badge">{{ $application->role }}</span></h2>
    <div class="admin-kv">
      <div><span>Email</span><strong>{{ $application->email }}</strong></div>
      <div><span>Phone</span><strong>{{ $application->phone }}</strong></div>
      <div><span>DOB</span><strong>{{ optional($application->date_of_birth)->toDateString() ?? '—' }}</strong></div>
      <div><span>Status</span><strong>{{ $application->status }}</strong></div>
      <div><span>Housing</span><strong>{{ $application->housing_situation ?: '—' }}</strong></div>
      <div><span>Sobriety</span><strong>{{ $application->sobriety_status ?: '—' }}</strong></div>
      <div><span>Employment</span><strong>{{ $application->employment_status ?: '—' }}</strong></div>
      <div><span>Submitted</span><strong>{{ optional($application->created_at)->toDayDateTimeString() }}</strong></div>
    </div>
    @if($application->motivation)<p style="margin-top:16px;"><strong>Motivation</strong><br>{{ $application->motivation }}</p>@endif
    @if($application->experience)<p style="margin-top:12px;"><strong>Experience</strong><br>{{ $application->experience }}</p>@endif
    @if($application->board_motivation)<p style="margin-top:12px;"><strong>Board motivation</strong><br>{{ $application->board_motivation }}</p>@endif
  </div>
  <div class="admin-panel-card">
    <h2>Update status</h2>
    <form method="POST" action="{{ route('admin.applications.update', $application) }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group" style="min-width:200px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          @foreach (\App\Http\Controllers\Admin\AdminApplicationController::STATUSES as $status)
            <option value="{{ $status }}" @selected($application->status===$status)>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-accent" type="submit">Save</button>
    </form>
  </div>
@endsection
