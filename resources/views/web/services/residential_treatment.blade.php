@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))
@push('css')
    <style>
        .residential-card-body p{
            margin: 0 !important;
            padding: 3px 25px  3px 7px!important;
        }
    </style>
@endpush
@section('content')


    <!-----------service four Hero section Start ------------------>
    <x-service_header title="{{ __('Residential and Outpatient Treatment Programs') }}" url="" />


    <!----------- service four Hero section end ------------------>

    @php
        $residential_service_banner = getContent('residential_service_banner', true);
    @endphp

    <section class="">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="residential-text">
                        <h2>{{ @$residential_service_banner?->lang('title') ?? __('Residential and Outpatient Treatment Programs') }}
                        </h2>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="provide_img">
                        <img src="{{ getImage('assets/images/frontend/residential_service/' . @$residential_service_banner?->data_values?->image, '500x500') }}"
                            alt="{{ @$residential_service_banner?->lang('title') }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!----------- offer residential section End ----------->

    <!----------- Treatment Programs section start --------------->

    @php
        $residential_treatment_programs_content = getContent('residential_treatment_programs.content', true);
        $residential_treatment_programs_elements = getContent(
            'residential_treatment_programs.element',
            false,
            null,
            true,
        );

        $outpatient_additional_services_content = getContent('outpatient_treatment_programs.content', true);
        $outpatient_additional_services_elements = getContent(
            'outpatient_treatment_programs.element',
            false,
            null,
            true,
        );

    @endphp

    <section class="Programs_background my-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$residential_treatment_programs_content?->lang('title') ?? __('Residentail Treatment Programs') }}
                        </h2>
                    </div>
                </div>
                <div class="row py-3">
                    @foreach ($residential_treatment_programs_elements as $element)
                        <div class="col-12 col-md-3 mb-3">
                            <div class="card-section h-100">
                                <div class="card-section-body">
                                    <img src="{{ getImage('assets/images/frontend/residential_treatment_programs/' . @$element->data_values->image) }}"
                                        class="card-img-top p-3" alt="{{ $element?->data_values?->title }}">
                                    <div class="card-body residential-card-body">
                                        <h5 class="card-title text-center">{{ @$element?->lang('title') }}</h5>
                                        {!! @$element?->lang('description') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="row py-5">
                <div class="col-12">
                    <div class="card-head py-2">
                        <h2>{{ @$outpatient_additional_services_content?->lang('title') ?? __('Outpatient Additional Services') }}
                        </h2>
                    </div>
                </div>
                <div class="row">
                    @foreach ($outpatient_additional_services_elements as $element)
                        <div class="col-12 col-md-3 mb-3">
                            <div class="card-section h-100">
                                <div class="card-section-body">
                                    <img src="{{ getImage('assets/images/frontend/outpatient_treatment_programs/' . @$element->data_values->image) }}"
                                        class="card-img-top p-3 img-fluid" alt="...">
                                    <div class="card-body residential-card-body">
                                        <h5 class="card-title text-center">{{ @$element?->lang('title') }}</h5>

                                        {!! @$element?->lang('description') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!----------- Treatment Programs one & two section End ---------->

    <!----------- Additional services & Register section start ------------>


    @php
        $additional_services_content = getContent('residential_additional_services.content', true);
        $additional_services_elements = getContent('residential_additional_services.element', false, null, true);
    @endphp


    <section class="additional_background py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="additional-top text-center py-5">
                        <h2>{{ @$additional_services_content?->lang('title') ?? __('Additional services') }}</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-5">
                        <div class="additional-body">
                            <h5>{{ @$additional_services_content?->lang('title') ?? __('Additional services') }}</h5>
                            <div class="mt-4">
                                @foreach ($additional_services_elements as $element)
                                    <p>{!! $element?->data_values?->icon ?? '<i class="fa-solid fa-phone-volume"></i>' !!}
                                        <span>{{ @$element?->lang('title') }}</span>
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-5">
                        <div class="position-relative">
                            <img src="{{ getImage('assets/images/frontend/residential_additional_services/' . @$additional_services_content->data_values->image_top) }}"
                                alt="">
                            <div class="additional-img position-absolute top-100 start-100 translate-middle">
                                <img src="{{ getImage('assets/images/frontend/residential_additional_services/' . @$additional_services_content->data_values->image_bottom) }}"
                                    alt="">
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            @php
                $residential_how_to_register_content = getContent('residential_how_to_register.content', true);
                $residential_how_to_register_elements = getContent(
                    'residential_how_to_register.element',
                    false,
                    null,
                    true,
                );
            @endphp

            <div class="row py-5">
                <div class="col-12">
                    <div class="register-form-head text-center">
                        <h2>{{ @$residential_how_to_register_content?->lang('title') ?? __('How to register') }}</h2>

                    </div>
                </div>
                <div class="row">
                    @foreach ($residential_how_to_register_elements as $element)
                        <div class="col-12 col-md-3 mb-3">
                            <div class="register-service-card h-100">
                                {!! $element?->data_values?->icon ?? '<i class="fa-solid fa-phone-volume"></i>' !!}
                                <p>{{ @$element?->lang('title') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!----------- Additional services & Register section End --------------->

    <!----------- Register form section End --------------->
  
    <!----------- Register form section End --------------->


    @include('web.services.partials.request_form')



    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection
