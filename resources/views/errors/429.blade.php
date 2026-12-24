@extends('errors.layout')

@section('code', '429')
@section('title', 'Too Many Requests')
@section('message', 'For security reasons, we have temporarily paused your access due to too many attempts. Please wait 1 minute before trying again.')

@section('action')
    <a href="{{ route('login') }}" class="btn btn-primary">Back to Login</a>
@endsection