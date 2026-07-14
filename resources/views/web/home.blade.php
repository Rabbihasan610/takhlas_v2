@extends('web.layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/web/css/home.css') }}">
@endpush

@section('content')

    @php
        $homeSections = @$sections?->secs
            ? json_decode($sections->secs)
            : [
                'home_hero',
                'home_help_choice',
                'home_conditions',
                'home_need_help',
                'home_consultations',
                'home_appointment',
                'home_recovery_programs',
                'home_how_it_works',
                'home_why_choose',
                'home_recovery_cta',
            ];
    @endphp

    @foreach ($homeSections as $section)
        @include('sections.' . $section)
    @endforeach
    
@endsection
