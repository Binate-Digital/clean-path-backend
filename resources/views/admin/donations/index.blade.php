@extends('admin.layouts.app')

@section('title', 'Donations — Clean Pathways Admin')
@section('nav', 'donations')
@section('heading', 'Donations')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.donations.index'),
      'searchPlaceholder' => 'Search donor, email, receipt, txn…',
      'filters' => [
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>['all'=>'All statuses','pending'=>'Pending','redirected'=>'Redirected','completed'=>'Completed','failed'=>'Failed']],
        ['name'=>'is_recurring','label'=>'Recurring','value'=>request('is_recurring','all'),'options'=>['all'=>'All','1'=>'Recurring','0'=>'One-time']],
        ['name'=>'payment_gateway','label'=>'Gateway','value'=>request('payment_gateway','all'),'options'=>['all'=>'All gateways','paypal'=>'PayPal']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Donor','column'=>'full_name'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Amount','column'=>'amount'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
        <th>Receipt</th><th>Gateway</th><th>Recurring</th>
        <th>@include('admin.partials.sort-link',['label'=>'Date','column'=>'created_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($donations as $d)
        <tr>
          <td>{{ $d->id }}</td>
          <td>{{ $d->full_name }}<div style="color:var(--text-muted);font-size:.8rem;">{{ $d->email }}</div></td>
          <td>{{ number_format((float)$d->amount,2) }} {{ $d->currency }}</td>
          <td><span class="admin-badge">{{ $d->status }}</span></td>
          <td>{{ $d->receipt_number ?: '—' }}</td>
          <td>{{ $d->payment_gateway ?: '—' }}</td>
          <td>{{ $d->is_recurring ? 'Yes' : 'No' }}</td>
          <td>{{ optional($d->created_at)->diffForHumans() }}</td>
          <td><a class="admin-link" href="{{ route('admin.donations.show', $d) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="9" class="admin-dt-empty">No donations found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$donations])
  </div>
@endsection
