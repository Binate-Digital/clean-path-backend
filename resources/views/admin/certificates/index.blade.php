@extends('admin.layouts.app')

@section('title', 'Certificates — Clean Pathways Admin')
@section('nav', 'certificates')
@section('heading', 'Completion Certificates')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.certificates.index'),
      'searchPlaceholder' => 'Search certificate #, program, recipient…',
      'filters' => [],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Certificate #</th><th>Recipient</th><th>Program</th>
        <th>@include('admin.partials.sort-link',['label'=>'Issued','column'=>'issued_on'])</th>
        <th>Status</th>
      </tr></thead>
      <tbody>
      @forelse($certificates as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->certificate_no }}</td>
          <td>{{ $c->recipient_name }}</td>
          <td>{{ $c->program_label }}</td>
          <td>{{ optional($c->issued_on)->toDateString() ?? '—' }}</td>
          <td>{{ $c->status }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No certificates found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$certificates])
  </div>
@endsection
