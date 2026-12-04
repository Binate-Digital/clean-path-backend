@extends('admin.layouts.app')

@section('title', 'Donation — Clean Pathways Admin')
@section('nav', 'donations')
@section('heading', 'Donation Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.donations.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <h2>{{ number_format((float)$donation->amount,2) }} {{ $donation->currency }}</h2>
    <div class="admin-kv">
      <div><span>Donor</span><strong>{{ $donation->full_name }}</strong></div>
      <div><span>Email</span><strong>{{ $donation->email }}</strong></div>
      <div><span>Status</span><strong>{{ $donation->status }}</strong></div>
      <div><span>Gateway</span><strong>{{ $donation->payment_gateway ?: '—' }}</strong></div>
      <div><span>Receipt</span><strong>{{ $donation->receipt_number ?: '—' }}</strong></div>
      <div><span>External txn</span><strong>{{ $donation->external_txn_id ?: '—' }}</strong></div>
      <div><span>Recurring</span><strong>{{ $donation->is_recurring ? 'Yes' : 'No' }}</strong></div>
      <div><span>Created</span><strong>{{ optional($donation->created_at)->toDayDateTimeString() }}</strong></div>
    </div>
  </div>
@endsection
