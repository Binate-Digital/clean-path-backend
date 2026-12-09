@extends('errors.theme')

@section('title', 'Page not found — Clean Pathways')
@section('description', 'The page you requested could not be found on Clean Pathways.')
@section('badge', 'Not found')
@section('code', '404')
@section('heading', 'Page not found')
@section('message', 'The page you are looking for does not exist, was moved, or the link is incorrect.')
@section('hint', 'Check the URL, or use the links below to continue.')

@section('actions')
  <a href="{{ url('/') }}" class="btn btn-accent">Go to homepage</a>
  <a href="{{ route('contact') }}" class="btn btn-outline-blue">Contact us</a>
@endsection
