@extends('admin.layouts.app')

@section('title', 'Coursework — Clean Pathways Admin')
@section('nav', 'coursework')
@section('heading', 'Coursework Assignments')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.coursework.index'),
      'searchPlaceholder' => 'Search course title, key, status…',
      'filters' => [],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th><th>Course</th>
        <th>@include('admin.partials.sort-link',['label'=>'Due','column'=>'due_on'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Progress','column'=>'progress_pct'])</th>
        <th>Status</th>
      </tr></thead>
      <tbody>
      @forelse($assignments as $a)
        <tr>
          <td>{{ $a->id }}</td>
          <td>{{ $a->user?->full_name ?: $a->user?->email ?: '—' }}</td>
          <td>{{ $a->course_title }}</td>
          <td>{{ optional($a->due_on)->toDateString() ?? '—' }}</td>
          <td>{{ $a->progress_pct }}%</td>
          <td>{{ $a->status }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No coursework found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$assignments])
  </div>
@endsection
