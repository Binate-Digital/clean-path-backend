@extends('admin.layouts.app')

@section('title', 'Vendors — Clean Pathways Admin')
@section('nav', 'vendors')
@section('heading', 'Vendors')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.vendors.index'),
      'searchPlaceholder' => 'Search name, category, EIN…',
      'filters' => [
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'name'])</th>
        <th>Category</th><th>Status</th><th>Active</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($vendors as $vendor)
        <tr>
          <td>{{ $vendor->id }}</td>
          <td>{{ $vendor->name }}</td>
          <td>{{ $vendor->category ?: '—' }}</td>
          <td>{{ $vendor->status }}</td>
          <td>{{ $vendor->is_active ? 'Yes' : 'No' }}</td>
          <td><a class="admin-link" href="{{ route('admin.vendors.show', $vendor) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No vendors found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$vendors])
  </div>
@endsection
