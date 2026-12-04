@extends('admin.layouts.app')

@section('title', 'Proposals — Clean Pathways Admin')
@section('nav', 'proposals')
@section('heading', 'Purchase Proposals')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.proposals.index'),
      'searchPlaceholder' => 'Search title, vendor, funding…',
      'filters' => [
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>collect(['all'=>'All statuses'])->merge(collect($statuses)->mapWithKeys(fn($s)=>[$s=>ucfirst($s)]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Amount','column'=>'amount_cents'])</th>
        <th>Vendor</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
        <th>Submitted by</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($proposals as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td>{{ $p->title }}</td>
          <td>${{ number_format(($p->amount_cents ?? 0)/100, 2) }}</td>
          <td>{{ $p->vendor_name ?: ($p->vendor?->name ?: '—') }}</td>
          <td><span class="admin-badge">{{ $p->status }}</span></td>
          <td>{{ $p->submittedBy?->full_name ?: $p->submittedBy?->name ?: '—' }}</td>
          <td><a class="admin-link" href="{{ route('admin.proposals.show', $p) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No proposals found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$proposals])
  </div>
@endsection
