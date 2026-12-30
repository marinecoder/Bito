@extends('errors::minimal')

@section('title', __('Page Expired'))
@section('code', '419')
@section('message', __('Your session has expired. Please refresh the page and try again.'))

@section('icon')
<i class="fa-regular fa-clock" style="color:#f5c542"></i>
@endsection
