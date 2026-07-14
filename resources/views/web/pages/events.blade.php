@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Events'))



@section('content')
    <x-service_header title="Events" url="" />


     <!-----------Event section Start ------------------>


     @php
         $sports_events_and_participation_content = getContent('sports_events_and_participation.content', true);
     @endphp
    <section class="py-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="certificates-img">
                        <img src="{{ getImage('assets/images/frontend/sports_events_and_participation/' . @$sports_events_and_participation_content->data_values->image) }}" class="img-fluid" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="certificates p-md-5 mt-md-5">
                        <h1>{{  @$sports_events_and_participation_content?->lang('title') ?? __('Sports Events & Participation') }}</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!----------- Event section end ------------------>


    @if($event_categories->count() > 0)
     @foreach ($event_categories as $category)
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="educational-video">
                        <h1>{{ $category?->lang('title') }}</h1>
                        <hr>
                    </div>
                </div>
                <div class="row py-3">
                    @if ($category->events->count() == 0)
                        <div class="col-12">
                            <p class="text-center">@lang('No events available in this category.')</p>
                        </div>

                    @endif

                    @foreach ($category->events as $event)
                    <div class="col-12 col-md-3 mb-3">
                        <div class="card-section Research-bg h-100 ">
                            <div class="card-section-body pb-3">
                                <img src="{{ getImage(getFilePath('event') . '/' . $event->image) }}" class="card-im" class="card-img-top p-3" alt="...">
                                <div class="event-body text-center px-2">
                                    <h5 class="card-title">
                                        {{ $event?->lang('title') }}
                                    </h5>
                                    <hr>
                                    <a href="#">@lang('Book Event')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
        @endforeach
    @endif



    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif
@endsection
