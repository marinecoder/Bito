@extends('errors::minimal')

@section('title', __('Method Not Allowed'))
@section('code', '405')
@section('message', __('This action isn\'t available from a direct link. Please use the form or button on the previous page, then try again.'))

@section('icon')
<i class="fa-solid fa-ban" style="color:#ff4560"></i>
@endsection
