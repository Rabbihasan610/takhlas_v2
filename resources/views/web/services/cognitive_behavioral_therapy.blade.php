@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))

@section('content')


   <x-service_header title="{{ __('Cognitive behavioral therapy (CBT) and behavioral modification therapy (DBT)') }}" url="" />


   @php
        $priveteServiceCenter = getContent('cognitive_service_center.content', true);
    @endphp

    <section class="provide_background">
        <div class="container">
            <div class="row py-5">
                <div class="col-12 col-md-6">
                    <div class="provide_text">
                        <h1>
                            {{ @$priveteServiceCenter?->lang('content') }}
                        </h1>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="provide_img">
                        <img src="{{ getImage('assets/images/frontend/cognitive_service_center/' . @$priveteServiceCenter?->data_values?->image, '500x500') }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!----------- Slider section End ----------->

    <!----------- service card section start --------------->

    @php
        $consultationContent = getContent('cbt_section.content', true);
        $consultationElements = getContent('cbt_section.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$consultationContent?->lang('title') }}</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach ($consultationElements as $element)
                    <div class="col-12 col-md-3 mb-3">
                        <div class="service-card h-100">
                            {!! $element?->data_values?->icon !!}
                            <p>{{ $element?->lang('title') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <!----------- service card section End --------------->

    <!----------- Advantages Resource  section start ---------->

    @php
        $adconsultationContent = getContent('benefits_of_cbt.content', true);
        $adconsultationElements = getContent('benefits_of_cbt.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="advantages">
                        <h5>{{ @$adconsultationContent?->lang('title') }}</h5>
                        @foreach ($adconsultationElements as $element)
                            <p><span>{!! $element?->data_values?->icon !!}</span> {{ $element?->lang('title') }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

     @php
        $basic_steps_of_treatmentContent = getContent('basic_steps_of_treatment.content', true);
        $basic_steps_of_treatmentElements = getContent('basic_steps_of_treatment.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="advantages">
                        <h5>{{ @$basic_steps_of_treatmentContent?->lang('title') }}</h5>
                        @foreach ($basic_steps_of_treatmentElements as $element)
                            <p><span>{!! $element?->data_values?->icon !!}</span> {{ $element?->lang('title') }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!----------- Advantages Resource  section End ---------->

    <!----------- You tube section start ------------>


    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="dr-card-top">
                        <h4>{{ __('Choose from Doctors and Experts') }}</h4>
                    </div>

                </div>

                @php
                    $doctors = \App\Models\Doctor::with('category')->where('category_id', 8)->where('status', 'Active')->get();
                @endphp

                <div class="row">
                    @foreach ($doctors as $doctor)
                    <div class="col-12 col-md-3 mb-3">
                        <div class="dr-list mb-3">
                            <img src="{{ getImage(getFilePath('doctor') . '/' . $doctor->image) }}" alt="" class="img-fluid">
                            <div class="dr-boy">
                                <h4 class="pt-3">
                                    {{ $doctor?->name }}
                                </h4>
                                <p>
                                    {{ $doctor?->category?->title }}
                                </p>
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!----------- You tube section End ------------>


    <!----------- Register form section start ------------>

     @include('web.services.partials.request_form')
    <!----------- Register section End --------------->








    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection
