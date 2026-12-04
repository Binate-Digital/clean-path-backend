@extends('admin.layouts.app')

@section('title', 'Applications — Clean Pathways Admin')
@section('nav', 'applications')
@section('heading', 'Applications')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.applications.index'),
      'searchPlaceholder' => 'Search name, email, phone…',
      'filters' => [
        ['name'=>'role','label'=>'Role','value'=>request('role','all'),'options'=>['all'=>'All roles','student'=>'Student','volunteer'=>'Volunteer','employee'=>'Employee','board'=>'Board']],
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>collect(['all'=>'All statuses'])->merge(collect($statuses)->mapWithKeys(fn($s)=>[$s=>ucfirst($s)]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'full_name'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Role','column'=>'role'])</th>
        <th>Email</th><th>Phone</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Submitted','column'=>'created_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($applications as $app)
        <tr>
          <td>{{ $app->id }}</td>
          <td>{{ $app->full_name }}</td>
          <td><span class="admin-badge">{{ $app->role }}</span></td>
          <td>{{ $app->email }}</td>
          <td>{{ $app->phone }}</td>
          <td><span class="admin-badge status-{{ $app->status }}">{{ $app->status }}</span></td>
          <td>{{ optional($app->created_at)->diffForHumans() }}</td>
          <td><a class="admin-link" href="{{ route('admin.applications.show', $app) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="admin-dt-empty">No applications found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$applications])
  </div>
@endsection
