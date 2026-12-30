@extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', '500')
@section('message', __('Something went wrong on our end. Please try refreshing the page or contact support if the problem persists.'))

@section('icon')
<i class="fa-solid fa-triangle-exclamation" style="color:#ff4560"></i>
@endsection
