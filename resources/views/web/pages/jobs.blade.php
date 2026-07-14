@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Jobs'))



@section('content')
    <x-service_header title="Jobs" url="" />


    @php
        $job_content = getContent('jobs.content', true);
        $jobs_elements = getContent('jobs.elements', false, null, true);
    @endphp

    <section class="py-5">
        <div class="container">
            <div class="row">

                    
                <div class="row">

                    @foreach ($jobs_elements as $element)
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card text-center py-3 h-100">
                            <img src="{{ getImage('assets/images/frontend/jobs/' . $element->data_values->image, '377x250') }}" class="card-vidio-top p-3" alt="">
                            <div class="card-video-body vacancies text-center">
                                <h5 class="card-title p-2">{{ $element?->lang('title') }}</h5>
                                <a href="#"><button class="btn parimary2-btn">@lang('Apply Now')</button></a>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </div>
            </div>
        </div>
    </section>


    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif


@endsection
