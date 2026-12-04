@extends('admin.layouts.app')

@section('title', 'Partner Documents — Clean Pathways Admin')
@section('nav', 'partner-documents')
@section('heading', 'Partner Documents')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.partner-documents.index'),
      'searchPlaceholder' => 'Search title, partner, status…',
      'filters' => [],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>Partner</th><th>Resident</th><th>Status</th>
        <th>@include('admin.partials.sort-link',['label'=>'Created','column'=>'created_at'])</th>
      </tr></thead>
      <tbody>
      @forelse($documents as $d)
        <tr>
          <td>{{ $d->id }}</td>
          <td>{{ $d->title }}</td>
          <td>{{ $d->partner_label }}</td>
          <td>{{ $d->resident?->full_name ?: '—' }}</td>
          <td>{{ $d->status }}</td>
          <td>{{ optional($d->created_at)->diffForHumans() }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No partner documents found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$documents])
  </div>
@endsection
