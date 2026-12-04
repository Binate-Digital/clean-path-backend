@extends('admin.layouts.app')

@section('title', 'Harm Keywords — Clean Pathways Admin')
@section('nav', 'harm-keywords')
@section('heading', 'Harm Keywords')

@section('content')
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>Add keyword</h2>
    <form method="POST" action="{{ route('admin.harm-keywords.store') }}" class="admin-form-grid" data-admin-ajax data-loading-text="Saving…">
      @csrf
      <div class="form-group"><label class="form-label">Term</label><input name="term" class="form-control" required></div>
      <div class="form-group" style="display:flex;align-items:end;"><button class="btn btn-accent" type="submit">Add</button></div>
    </form>
  </div>
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.harm-keywords.index'),
      'searchPlaceholder' => 'Search term…',
      'filters' => [
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Term','column'=>'term'])</th>
        <th>Active</th><th>Created by</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($keywords as $kw)
        <tr>
          <td>{{ $kw->id }}</td>
          <td>{{ $kw->term }}</td>
          <td>{{ $kw->is_active ? 'Yes' : 'No' }}</td>
          <td>{{ $kw->createdBy?->full_name ?: '—' }}</td>
          <td style="white-space:nowrap;">
            <form method="POST" action="{{ route('admin.harm-keywords.update', $kw) }}" style="display:inline;" data-admin-ajax data-loading-text="Saving…">@csrf @method('PUT')
              <input type="hidden" name="is_active" value="{{ $kw->is_active ? 0 : 1 }}">
              <button type="submit" class="admin-link-btn">{{ $kw->is_active ? 'Disable' : 'Enable' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.harm-keywords.destroy', $kw) }}" style="display:inline;" onsubmit="return confirm('Delete?')" data-admin-ajax data-loading-text="Saving…">@csrf @method('DELETE')
              <button type="submit" class="admin-link-btn">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="admin-dt-empty">No keywords found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$keywords])
  </div>
@endsection
