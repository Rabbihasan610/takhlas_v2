@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))

@section('content')

    <x-service_header title="{{ __('Psychological support via phone and email') }}" url="" />



    @php
        $psychological_support_via_phone_content = getContent('psychological_support_via_phone.content', true);
        $psychological_support_via_phone_elements = getContent('psychological_support_via_phone.element', false, null, true);

        $psychological_support_via_email_content = getContent('psychological_support_via_email.content', true);
        $psychological_support_via_email_elements = getContent('psychological_support_via_email.element', false, null, true);

        $psychological_support_via_messenger_content = getContent('psychological_support_via_messenger.content', true);
        $psychological_support_via_messenger_elements = getContent('psychological_support_via_messenger.element', false, null, true);
    @endphp

    <!----------- suport service section start ----------->

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ __('Psychological support services') }}</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card-section h-100">
                            <div class="card-suport-body">
                                <h5>{{ @$psychological_support_via_phone_content?->lang('title') ?? __('Psychological support via phone') }}</h5>
                                <hr>

                                @foreach ($psychological_support_via_phone_elements as $element)
                                <div class="suport-icon d-flex">
                                    {!! $element->icon ? $element->icon : '<i class="fa-solid fa-phone-volume"></i>' !!}
                                    <div class="emearjency-number">
                                        <p>{{ $element?->lang('title') }}:</p>
                                        <h5>{{ $element?->lang('value') }}</h5>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <div class="card-section h-100">
                            <div class="card-suport-body">
                               <h5>{{ @$psychological_support_via_email_content?->lang('title') ?? __('Psychological support via email') }}</h5>
                                <hr>

                                @foreach ($psychological_support_via_email_elements as $element)
                                <div class="suport-icon d-flex">
                                    {!! $element->icon ? $element->icon : '<i class="fa-solid fa-phone-volume"></i>' !!}
                                    <div class="emearjency-number">
                                        <p>{{ $element?->lang('title') }}:</p>
                                        <h5>{{ $element?->lang('value') }}</h5>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <div class="card-section h-100">
                            <div class="card-suport-body">
                                <h5>{{ @$psychological_support_via_messenger_content?->lang('title') ?? __('Psychological support via chat') }}</h5>
                                <hr>

                                @foreach ($psychological_support_via_messenger_elements as $element)
                                <div class="suport-icon d-flex">
                                    {!! $element->icon ? $element->icon : '<i class="fa-solid fa-phone-volume"></i>' !!}
                                    <div class="emearjency-number">
                                        <p>{{ $element?->lang('title') }}:</p>
                                        <h5>{{ $element?->lang('value') }}</h5>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-----------  suport service section End ----------->

    <!-----------  Type of suport section start --------------->

    @php
        $psychological_support_types_content = getContent('psychological_support_types.content', true);
        $psychological_support_types_elements = getContent('psychological_support_types.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$psychological_support_types_content?->lang('title') ??  __('Types of support') }}</h2>
                    </div>
                </div>

                <div class="row">
                    @foreach ($psychological_support_types_elements as $element)

                    <div class="col-12 col-md-3 mb-3">
                        <div class="card-section h-100">
                            <div class="card-program-body">
                                <img src="{{ getImage('assets/images/frontend/psychological_support_types/'.  @$element?->data_values?->image) }}" class="card-img-top p-3" alt="{{ $element?->lang('title') }}">
                                <div class="program-body">
                                    <p>{{ $element?->lang('title') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </div>
            </div>
    </section>


    <!----------- Type of suport section End --------------->

    <!----------- get suport  section start ---------->


    @php
        $psychological_support_how_to_get_content = getContent('psychological_how_to_get_support.content', true);
        $psychological_support_how_to_get_elements = getContent('psychological_how_to_get_support.element', false, null, true);
    @endphp

    <section class="program_background py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$psychological_support_how_to_get_content?->lang('title') ?? __('How to get support?') }}</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach ($psychological_support_how_to_get_elements as $element)

                    <div class="col-12 col-md-3 mb-3">
                        <div class="service-stages-card h-100">
                            {!! $element->icon ? $element->icon : '<i class="fa-solid fa-phone-volume"></i>' !!}
                            <p>{{ $element?->lang('title') }}</p>
                        </div>
                    </div>

                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!----------- get suport section End ---------->

    <!----------- Benefits section start ------------>


    @php
        $psychological_support_benefits_content = getContent('psychological_benefits.content', true);
        $psychological_support_benefits_elements = getContent('psychological_benefits.element', false, null, true);
    @endphp


    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="additional-top text-center py-5">
                        <h2>{{ @$psychological_support_benefits_content?->lang('title') ?? __('Benefits') }}</h2>
                    </div>

                </div>
                <div class="row">
                    <div class="col-12 col-md-5">
                        <div class="additional-body">
                            <h5>{{ @$psychological_support_benefits_content?->lang('title') ?? __('Benefits') }}</h5>

                            <div class="mt-4">
                                @foreach ($psychological_support_benefits_elements as $element)
                                    <p><i class="fa-regular fa-circle-check"></i><span>{{ $element?->lang('title') }}</span></p>
                                @endforeach

                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-5">
                        <div class=" position-relative">
                            <img src="{{ getImage('assets/images/frontend/psychological_benefits' .'/' . @$psychological_support_benefits_content->data_values->image_top) }}" alt="{{ @$psychological_support_benefits_content?->lang('title') }}" class="img-fluid">
                            <div class="additional-img position-absolute top-100 start-100 translate-middle">
                                <img src="{{ getImage('assets/images/frontend/psychological_benefits/' . @$psychological_support_benefits_content->data_values->image_bottom) }}" alt="" >
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <!----------- Benefits section End ------------>




   @include('web.services.partials.request_form')

    <!----------- Register form section End --------------->

    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection