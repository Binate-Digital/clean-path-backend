@extends('admin.layouts.app')

@section('title', 'Board Resolutions — Clean Pathways Admin')
@section('nav', 'board-resolutions')
@section('heading', 'Board Resolutions')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.board-resolutions.index'),
      'searchPlaceholder' => 'Search code, title, summary…',
      'filters' => [
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Code','column'=>'code'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>Status</th><th>Votes</th><th>Active</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($resolutions as $r)
        <tr>
          <td>{{ $r->id }}</td>
          <td>{{ $r->code }}</td>
          <td>{{ $r->title }}</td>
          <td>{{ $r->status }}</td>
          <td>{{ $r->votes_count }}</td>
          <td>{{ $r->is_active ? 'Yes' : 'No' }}</td>
          <td><a class="admin-link" href="{{ route('admin.board-resolutions.show', $r) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No resolutions found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$resolutions])
  </div>
@endsection
