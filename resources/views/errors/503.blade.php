@extends('errors::minimal')

@section('title', __('Service Unavailable'))
@section('code', '503')
@section('message', __('We\'re currently performing maintenance. We\'ll be back shortly — thanks for your patience.'))

@section('icon')
<i class="fa-solid fa-screwdriver-wrench" style="color:#6e8efb"></i>
@endsection
