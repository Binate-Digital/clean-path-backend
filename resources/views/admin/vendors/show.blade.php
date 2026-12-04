@extends('admin.layouts.app')

@section('title', 'Vendor — Clean Pathways Admin')
@section('nav', 'vendors')
@section('heading', 'Vendor Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.vendors.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $vendor->name }}</h2>
    <div class="admin-kv">
      <div><span>Category</span><strong>{{ $vendor->category ?: '—' }}</strong></div>
      <div><span>EIN</span><strong>{{ $vendor->ein ?: '—' }}</strong></div>
      <div><span>Payment terms</span><strong>{{ $vendor->payment_terms ?: '—' }}</strong></div>
      <div><span>Monthly spend</span><strong>{{ $vendor->monthly_spend_label ?: '—' }}</strong></div>
      <div><span>Status</span><strong>{{ $vendor->status }}</strong></div>
      <div><span>Active</span><strong>{{ $vendor->is_active ? 'Yes' : 'No' }}</strong></div>
    </div>
  </div>
  <div class="admin-panel-card">
    <form method="POST" action="{{ route('admin.vendors.update', $vendor) }}" class="admin-form-grid" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Status</label><input name="status" class="form-control" value="{{ old('status',$vendor->status) }}" required></div>
      <div class="form-group"><label class="form-label">Active</label>
        <select name="is_active" class="form-control"><option value="1" @selected($vendor->is_active)>Active</option><option value="0" @selected(!$vendor->is_active)>Inactive</option></select>
      </div>
      <div><button class="btn btn-accent" type="submit">Save</button></div>
    </form>
  </div>
@endsection
