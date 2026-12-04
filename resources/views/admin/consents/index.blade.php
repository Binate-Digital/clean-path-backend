@extends('admin.layouts.app')

@section('title', 'Consents — Clean Pathways Admin')
@section('nav', 'consents')
@section('heading', 'Mutual Consents')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.consents.index'),
      'searchPlaceholder' => 'Search resource type or notes…',
      'filters' => [['name'=>'resource_type','label'=>'Type','value'=>request('resource_type','all'),'options'=>['all'=>'All types','curriculum'=>'Curriculum','reflection'=>'Reflection','clinical'=>'Clinical']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Student</th><th>Viewer</th><th>Type</th><th>Student OK</th><th>CM OK</th><th>Revoked</th>
      </tr></thead>
      <tbody>
      @forelse($consents as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->student?->full_name ?: '—' }}</td>
          <td>{{ $c->viewer?->full_name ?: '—' }}</td>
          <td>{{ $c->resource_type }}</td>
          <td>{{ $c->student_approved_at ? 'Yes' : 'No' }}</td>
          <td>{{ $c->case_manager_approved_at ? 'Yes' : 'No' }}</td>
          <td>{{ $c->revoked_at ? 'Yes' : 'No' }}</td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No consents found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$consents])
  </div>
@endsection
