@extends('errors::minimal')

@section('title', __('Too Many Requests'))
@section('code', '429')
@section('message', __('You\'ve made too many requests. Please wait a moment and try again.'))

@section('icon')
<i class="fa-solid fa-hand" style="color:#f5c542"></i>
@endsection
