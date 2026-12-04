@extends('admin.layouts.app')
@section('title', ($resource->exists ? 'Edit Resource' : 'Create Resource').' — Clean Pathways Admin')
@section('nav', 'resources')
@section('heading', $resource->exists ? 'Edit Resource' : 'Create Resource')
@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.resources.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <form method="POST" action="{{ $resource- data-admin-ajax data-loading-text="Saving…">exists ? route('admin.resources.update', $resource) : route('admin.resources.store') }}" class="admin-form-grid">
      @csrf
      @if($resource->exists) @method('PUT') @endif
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$resource->name) }}" required></div>
      <div class="form-group"><label class="form-label">Category</label><input name="category" class="form-control" value="{{ old('category',$resource->category) }}"></div>
      <div class="form-group"><label class="form-label">Category label</label><input name="category_label" class="form-control" value="{{ old('category_label',$resource->category_label) }}"></div>
      <div class="form-group"><label class="form-label">Badge</label><input name="badge" class="form-control" value="{{ old('badge',$resource->badge) }}"></div>
      <div class="form-group"><label class="form-label">Sort order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order',$resource->sort_order ?? 0) }}"></div>
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">URL</label><input type="url" name="url" class="form-control" value="{{ old('url',$resource->url) }}"></div>
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">Description</label><textarea name="description" rows="4" class="form-control">{{ old('description',$resource->description) }}</textarea></div>
      <div class="form-group"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $resource->exists ? $resource->is_active : true))> Active</label></div>
      <div><button class="btn btn-accent" type="submit">Save</button></div>
    </form>
  </div>
@endsection