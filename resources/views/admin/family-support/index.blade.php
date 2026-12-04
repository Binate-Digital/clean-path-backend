@extends('admin.layouts.app')

@section('title', 'Family Support — Clean Pathways Admin')
@section('nav', 'family-support')
@section('heading', 'Family Support Contacts')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.family-support.index'),
      'searchPlaceholder' => 'Search name, phone, notes…',
      'filters' => [['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Resident</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'last_name'])</th>
        <th>Role</th><th>Phone</th><th>Next appt</th><th>Active</th>
      </tr></thead>
      <tbody>
      @forelse($contacts as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->resident?->full_name ?: '—' }}</td>
          <td>{{ $c->first_name }} {{ $c->last_name }}</td>
          <td>{{ $c->role_label ?: '—' }}</td>
          <td>{{ $c->phone ?: '—' }}</td>
          <td>{{ optional($c->next_appointment_at)->toDayDateTimeString() ?? '—' }}</td>
          <td>{{ $c->is_active ? 'Yes' : 'No' }}</td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No contacts found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$contacts])
  </div>
@endsection
