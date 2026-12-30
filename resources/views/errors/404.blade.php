@extends('errors::minimal')

@section('title', __('Not Found'))
@section('code', '404')
@section('message', __('The page you\'re looking for doesn\'t exist or has been moved. Check the URL or head back home.'))

@section('icon')
<i class="fa-solid fa-magnifying-glass" style="color:#f5c542"></i>
@endsection
