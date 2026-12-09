@extends('errors.theme')

@section('title', 'Access denied — Clean Pathways')
@section('description', 'You do not have permission to access this Clean Pathways page.')
@section('badge', 'Access denied')
@section('code', '403')
@section('code_class', 'is-warn')
@section('heading', 'Forbidden')
@section('message', $exception->getMessage() ?: 'You do not have permission to access this resource.')
@section('hint', 'If you need access, contact a Clean Pathways director or staff member.')

@section('actions')
  <a href="{{ url('/') }}" class="btn btn-accent">Go to homepage</a>
  <a href="{{ route('contact') }}" class="btn btn-outline-blue">Contact us</a>
@endsection
