@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    <livewire:user.system-courses />

</div>

@endsection
