@extends('admin.layouts.app')

@section('title', 'Document — Clean Pathways Admin')
@section('nav', 'documents')
@section('heading', 'Document Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.documents.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $document->title }}</h2>
    <div class="admin-kv">
      <div><span>User</span><strong>{{ $document->user?->full_name ?: $document->user?->email }}</strong></div>
      <div><span>Category</span><strong>{{ $document->category }}</strong></div>
      <div><span>Status</span><strong>{{ $document->status }}</strong></div>
      <div><span>Filename</span><strong>{{ $document->original_filename ?: '—' }}</strong></div>
      <div><span>MIME</span><strong>{{ $document->mime ?: '—' }}</strong></div>
      <div><span>Reviewed</span><strong>{{ optional($document->reviewed_at)->toDayDateTimeString() ?? '—' }}</strong></div>
    </div>
  </div>
  <div class="admin-panel-card">
    <form method="POST" action="{{ route('admin.documents.update', $document) }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group" style="min-width:220px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          @foreach (\App\Http\Controllers\Admin\AdminDocumentController::STATUSES as $status)
            <option value="{{ $status }}" @selected($document->status===$status)>{{ str_replace('_',' ',$status) }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-accent" type="submit">Update status</button>
    </form>
  </div>
@endsection
