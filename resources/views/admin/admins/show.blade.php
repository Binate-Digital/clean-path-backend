@extends('admin.layouts.app')

@section('title', 'Admin — Clean Pathways Admin')
@section('nav', 'admins')
@section('heading', 'Admin Account')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.admins.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <h2>{{ $admin->name }}</h2>
    <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="admin-form-grid" data-admin-ajax data-loading-text="Saving…">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$admin->name) }}" required></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$admin->email) }}" required></div>
      <div class="form-group"><label class="form-label">Active</label>
        <select name="is_active" class="form-control"><option value="1" @selected($admin->is_active)>Active</option><option value="0" @selected(!$admin->is_active)>Inactive</option></select>
      </div>
      <div class="form-group"><label class="form-label">New password (optional)</label><input type="password" name="password" class="form-control"></div>
      <div><button class="btn btn-accent" type="submit">Save</button></div>
    </form>
  </div>
@endsection
