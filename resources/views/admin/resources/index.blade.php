@extends('admin.layouts.app')

@section('title', 'Resources — Clean Pathways Admin')
@section('nav', 'resources')
@section('heading', 'Resources')

@section('content')
  <div style="margin-bottom:14px;"><a href="{{ route('admin.resources.create') }}" class="btn btn-accent">Add resource</a></div>
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.resources.index'),
      'searchPlaceholder' => 'Search name, description…',
      'filters' => [
        ['name'=>'category','label'=>'Category','value'=>request('category','all'),'options'=>collect(['all'=>'All categories'])->merge($categories->mapWithKeys(fn($c)=>[$c=>$c]))->all()],
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'name'])</th>
        <th>Category</th>
        <th>@include('admin.partials.sort-link',['label'=>'Sort','column'=>'sort_order'])</th>
        <th>Active</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($resources as $resource)
        <tr>
          <td>{{ $resource->id }}</td>
          <td>{{ $resource->name }}</td>
          <td>{{ $resource->category_label ?: $resource->category }}</td>
          <td>{{ $resource->sort_order }}</td>
          <td>{{ $resource->is_active ? 'Yes' : 'No' }}</td>
          <td style="white-space:nowrap;">
            <a class="admin-link" href="{{ route('admin.resources.edit', $resource) }}">Edit</a>
            <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" style="display:inline;" onsubmit="return confirm('Delete?')" data-admin-ajax data-loading-text="Saving…">@csrf @method('DELETE')<button type="submit" class="admin-link-btn">Delete</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No resources found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$resources])
  </div>
@endsection
