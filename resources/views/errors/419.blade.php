@extends('errors.layout')

@section('code', '419')
@section('title', 'Session Expired')
@section('message', 'Your session has expired due to inactivity. Please refresh the page and log in again to continue.')

@section('action')
    <a href="{{ url('/login') }}" class="btn btn-primary">Log In Again</a>
@endsection