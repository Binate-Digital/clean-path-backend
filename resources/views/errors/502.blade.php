@extends('errors.theme')

@section('title', 'Updating — please wait — Clean Pathways')
@section('description', 'Clean Pathways is briefly updating. Please wait and refresh.')
@section('section_class', 'is-maintenance')
@section('badge', 'Maintenance activity')
@section('code', '502')
@section('code_class', 'is-info')
@section('heading', 'Please wait while we update')
@section('message', 'Clean Pathways is briefly unavailable while we deploy an update or restart services. This usually lasts only a minute or two.')
@section('hint', 'You do not need to clear your cache. Refresh this page shortly and you should be back online.')

@section('extra')
  <div class="cp-error-spinner" aria-hidden="true"></div>
@endsection

@section('actions')
  <button type="button" class="btn btn-accent" onclick="window.location.reload()">Refresh now</button>
  <a href="{{ url('/') }}" class="btn btn-outline-blue">Try homepage</a>
@endsection

@push('scripts')
<script>
  setTimeout(function () { window.location.reload(); }, 15000);
</script>
@endpush
