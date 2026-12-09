@extends('errors.theme')

@section('title', 'Session expired — Clean Pathways')
@section('description', 'Your form session expired. Refresh and try again.')
@section('badge', 'Session')
@section('code', '419')
@section('code_class', 'is-warn')
@section('heading', 'Session expired')
@section('message', 'Your form session expired for security. Please refresh the page and try again.')
@section('hint', 'This usually happens if a page was left open for a long time before submitting.')

@section('actions')
  <button type="button" class="btn btn-accent" onclick="window.location.reload()">Refresh page</button>
  <a href="{{ url('/') }}" class="btn btn-outline-blue">Home</a>
@endsection
