@extends('admin.layouts.app')

@section('title', 'Proposal — Clean Pathways Admin')
@section('nav', 'proposals')
@section('heading', 'Proposal Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.proposals.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $proposal->title }}</h2>
    <div class="admin-kv">
      <div><span>Amount</span><strong>${{ number_format(($proposal->amount_cents ?? 0)/100, 2) }}</strong></div>
      <div><span>Status</span><strong>{{ $proposal->status }}</strong></div>
      <div><span>Urgency</span><strong>{{ $proposal->urgency ?: '—' }}</strong></div>
      <div><span>Funding</span><strong>{{ $proposal->funding_source ?: '—' }}</strong></div>
      <div><span>Vendor</span><strong>{{ $proposal->vendor_name ?: ($proposal->vendor?->name ?: '—') }}</strong></div>
      <div><span>Submitted by</span><strong>{{ $proposal->submittedBy?->full_name ?: '—' }}</strong></div>
    </div>
    @if($proposal->justification)<p style="margin-top:16px;white-space:pre-wrap;">{{ $proposal->justification }}</p>@endif
  </div>
  <div class="admin-panel-card">
    <form method="POST" action="{{ route('admin.proposals.update', $proposal) }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group" style="min-width:200px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          @foreach (\App\Http\Controllers\Admin\AdminProposalController::STATUSES as $status)
            <option value="{{ $status }}" @selected($proposal->status===$status)>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-accent" type="submit">Update</button>
    </form>
  </div>
@endsection
