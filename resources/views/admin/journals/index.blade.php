@extends('admin.layouts.app')

@section('title', 'Journals — Clean Pathways Admin')
@section('nav', 'journals')
@section('heading', 'Journal Entries')

@section('content')
  <p style="color:var(--text-muted);margin-bottom:12px;">Encrypted bodies are not listed in bulk — metadata and harm flags only.</p>
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.journals.index'),
      'searchPlaceholder' => 'Search mode or course key…',
      'filters' => [
        ['name'=>'harm_flagged','label'=>'Flagged','value'=>request('harm_flagged','all'),'options'=>['all'=>'All','1'=>'Flagged','0'=>'Clean']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th><th>Mode</th><th>Course</th><th>Flagged</th><th>Keywords</th>
        <th>@include('admin.partials.sort-link',['label'=>'Created','column'=>'created_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($journals as $j)
        <tr>
          <td>{{ $j->id }}</td>
          <td>{{ $j->user?->full_name ?: $j->user?->email ?: '—' }}</td>
          <td>{{ $j->mode }}</td>
          <td>{{ $j->course_key ?: '—' }}</td>
          <td>{{ $j->harm_flagged ? 'Yes' : 'No' }}</td>
          <td>{{ is_array($j->matched_keywords) ? implode(', ', $j->matched_keywords) : '—' }}</td>
          <td>{{ optional($j->created_at)->diffForHumans() }}</td>
          <td><a class="admin-link" href="{{ route('admin.journals.show', $j) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="admin-dt-empty">No journal entries found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$journals])
  </div>
@endsection
