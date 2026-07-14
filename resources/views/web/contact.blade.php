@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Contact'))



@section('content')
    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif
@endsection
