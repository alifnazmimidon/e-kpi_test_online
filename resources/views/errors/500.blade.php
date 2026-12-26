@extends('errors.layout')

@section('code', '500')
@section('title', 'Something Went Wrong')
@section('message', 'An unexpected error occurred on our server. Please try again in a moment or contact support if the issue persists.')

@section('action')
    <a href="javascript:location.reload()" class="btn btn-secondary">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
@endsection