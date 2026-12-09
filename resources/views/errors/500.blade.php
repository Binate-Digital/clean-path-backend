@extends('errors.theme')

@section('title', 'Server error — Clean Pathways')
@section('description', 'An unexpected server error occurred on Clean Pathways.')
@section('badge', 'Unexpected error')
@section('code', '500')
@section('code_class', 'is-danger')
@section('heading', 'Something went wrong')
@section('message', 'We hit an unexpected server error. Please try again in a moment — if it continues, let us know.')
@section('hint', 'Email admin@cleanpathways.com with the page you were on and the approximate time.')

@section('actions')
  <button type="button" class="btn btn-accent" onclick="window.location.reload()">Try again</button>
  <a href="{{ url('/') }}" class="btn btn-outline-blue">Back to home</a>
@endsection
