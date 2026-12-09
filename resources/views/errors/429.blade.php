@extends('errors.theme')

@section('title', 'Too many requests — Clean Pathways')
@section('description', 'Please wait a moment before trying again.')
@section('badge', 'Slow down')
@section('code', '429')
@section('code_class', 'is-warn')
@section('heading', 'Too many requests')
@section('message', 'You have made too many requests in a short time. Please wait a moment and try again.')
@section('hint', 'This protects the site from abuse and keeps Clean Pathways available for everyone.')

@section('actions')
  <button type="button" class="btn btn-accent" onclick="window.location.reload()">Try again</button>
  <a href="{{ url('/') }}" class="btn btn-outline-blue">Home</a>
@endsection
