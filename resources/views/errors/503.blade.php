@extends('errors.layout')

@section('code', '503')
@section('title', 'Under Maintenance')
@section('message', 'The E-KPI System is currently undergoing scheduled maintenance and improvements. Please check back shortly.')

@section('action')
    <a href="javascript:location.reload()" class="btn btn-primary">Refresh Page</a>
@endsection