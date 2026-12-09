@extends('errors.theme')

@section('title', 'Maintenance mode — Clean Pathways')
@section('description', 'Clean Pathways is undergoing scheduled maintenance.')
@section('section_class', 'is-maintenance')
@section('badge', 'Maintenance activity')
@section('code', '503')
@section('code_class', 'is-info')
@section('heading', 'We will be right back')
@section('message', 'Clean Pathways is undergoing scheduled maintenance. Thank you for your patience — we are working to restore full access as quickly as possible.')
@section('hint', 'If you need immediate crisis support, call or text 988. Utah CrisisLine: 1-800-273-8255.')

@section('extra')
  <div class="cp-error-spinner" aria-hidden="true"></div>
@endsection

@section('actions')
  <button type="button" class="btn btn-accent" onclick="window.location.reload()">Check again</button>
  <a href="mailto:admin@cleanpathways.com" class="btn btn-outline-blue">Email support</a>
@endsection

@push('scripts')
<script>
  setTimeout(function () { window.location.reload(); }, 20000);
</script>
@endpush
