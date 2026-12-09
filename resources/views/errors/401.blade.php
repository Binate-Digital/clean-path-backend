@extends('errors.theme')

@section('title', 'Unauthorized — Clean Pathways')
@section('description', 'Sign in required to continue on Clean Pathways.')
@section('badge', 'Access required')
@section('code', '401')
@section('code_class', 'is-warn')
@section('heading', 'Unauthorized')
@section('message', 'You need to sign in to view this page. Your session may have expired, or you do not have permission to continue.')
@section('hint', 'If you believe this is a mistake, sign in again or contact Clean Pathways support.')

@section('actions')
  <a href="{{ route('login') }}" class="btn btn-accent">Sign in to Portal</a>
  <a href="{{ url('/') }}" class="btn btn-outline-blue">Back to home</a>
@endsection
