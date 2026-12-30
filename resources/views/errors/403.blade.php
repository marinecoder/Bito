@extends('errors::minimal')

@section('title', __('Forbidden'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'You don\'t have permission to access this page. Contact support if you believe this is an error.'))

@section('icon')
<i class="fa-solid fa-ban" style="color:#ff4560"></i>
@endsection
