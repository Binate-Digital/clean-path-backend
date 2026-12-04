@extends('admin.layouts.app')

@section('title', 'Employment — Clean Pathways Admin')
@section('nav', 'employment')
@section('heading', 'Employment Applications')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.employment.index'),
      'searchPlaceholder' => 'Search employer, role, status…',
      'filters' => [],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th>
        <th>@include('admin.partials.sort-link',['label'=>'Employer','column'=>'employer'])</th>
        <th>Role</th>
        <th>@include('admin.partials.sort-link',['label'=>'Applied','column'=>'applied_on'])</th>
        <th>Status</th>
      </tr></thead>
      <tbody>
      @forelse($applications as $a)
        <tr>
          <td>{{ $a->id }}</td>
          <td>{{ $a->user?->full_name ?: '—' }}</td>
          <td>{{ $a->employer }}</td>
          <td>{{ $a->role_title }}</td>
          <td>{{ optional($a->applied_on)->toDateString() ?? '—' }}</td>
          <td>{{ $a->status }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No employment applications found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$applications])
  </div>
@endsection
