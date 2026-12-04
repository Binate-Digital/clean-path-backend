@extends('admin.layouts.app')

@section('title', 'Contact — Clean Pathways Admin')
@section('nav', 'contacts')
@section('heading', 'Contact Message')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.contacts.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $contact->name }}</h2>
    <div class="admin-kv">
      <div><span>Email</span><strong>{{ $contact->email }}</strong></div>
      <div><span>Phone</span><strong>{{ $contact->phone ?: '—' }}</strong></div>
      <div><span>Subject</span><strong>{{ $contact->subject }}</strong></div>
      <div><span>Routed to</span><strong>{{ $contact->routed_to_email }}</strong></div>
      <div><span>Status</span><strong>{{ $contact->status }}</strong></div>
      <div><span>Received</span><strong>{{ optional($contact->created_at)->toDayDateTimeString() }}</strong></div>
    </div>
    <p style="margin-top:16px;white-space:pre-wrap;">{{ $contact->message }}</p>
  </div>
  <div class="admin-panel-card">
    <form method="POST" action="{{ route('admin.contacts.update', $contact) }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group" style="min-width:200px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          @foreach (\App\Http\Controllers\Admin\AdminContactController::STATUSES as $status)
            <option value="{{ $status }}" @selected($contact->status===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-accent" type="submit">Save</button>
    </form>
  </div>
@endsection
