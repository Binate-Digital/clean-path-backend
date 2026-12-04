@extends('admin.layouts.app')

@section('title', 'Contacts — Clean Pathways Admin')
@section('nav', 'contacts')
@section('heading', 'Contact Messages')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.contacts.index'),
      'searchPlaceholder' => 'Search name, email, message…',
      'filters' => [
        ['name'=>'subject','label'=>'Subject','value'=>request('subject','all'),'options'=>['all'=>'All subjects','admissions'=>'Admissions','family'=>'Family','volunteer'=>'Volunteer','donation'=>'Donation','director'=>'Director']],
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>collect(['all'=>'All statuses'])->merge(collect($statuses)->mapWithKeys(fn($s)=>[$s=>ucfirst(str_replace('_',' ',$s))]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'name'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Subject','column'=>'subject'])</th>
        <th>Email</th><th>Routed to</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Received','column'=>'created_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($contacts as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->name }}</td>
          <td>{{ $c->subject }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->routed_to_email }}</td>
          <td><span class="admin-badge">{{ $c->status }}</span></td>
          <td>{{ optional($c->created_at)->diffForHumans() }}</td>
          <td><a class="admin-link" href="{{ route('admin.contacts.show', $c) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="admin-dt-empty">No contact messages found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$contacts])
  </div>
@endsection
