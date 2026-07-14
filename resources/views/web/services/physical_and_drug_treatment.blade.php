@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))

@section('content')


    <!-----------service three Hero section Start ------------------>
    <x-service_header title="{{ __('Physical and drug treatment for drug abuse') }}" url="" />
  

    <!----------- service three Hero section end ------------------>


    @php
        $physicalTherapyTypeContent = getContent('physical_therapy_type.content', true);
        $physicalTherapyTypeElements = getContent('physical_therapy_type.element', false, null, true);
    @endphp

    <section class="physical_background py-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$physicalTherapyTypeContent?->lang('title') }}</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach ($physicalTherapyTypeElements as $element)
                    <div class="col-12 col-md-3 mb-3">
                        <div class="physical-service-card h-100">
                            {!! $element?->data_values?->icon !!}
                            <p>{{ $element?->lang('title') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <!----------- Physical Therapy section End --------------->

    <!----------- Physical Therapy  two section start ---------->

    @php
        $physicalTherapyBenefitsContent = getContent('pysical_therapy_benefits.content', true);
        $physicalTherapyBenefitsElements = getContent('pysical_therapy_benefits.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <div class="advantages">
                        <h3>{{ @$physicalTherapyBenefitsContent?->lang('title') }}</h3>
                        @foreach ($physicalTherapyBenefitsElements as $element)
                        <p class="d-flex"><span>{!! $element?->data_values?->icon !!}</span> <span>{{ $element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!----------- Physical Therapy   section End ---------->

    <!-----------Physical Therapy two section start ------------>

    @php
        $physicalTherapyServiceContent = getContent('pysical_therapy_service.content', true);
        $physicalTherapyServiceElements = getContent('pysical_therapy_service.element', false, null, true);
    @endphp

    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card-head">
                        <h2>{{ @$physicalTherapyServiceContent?->lang('title') }}</h2>
                    </div>

                </div>
                <div class="row">
                    @foreach ($physicalTherapyServiceElements as $element)
                    <div class="col-12 col-md-4">
                        <div class="mb-3">
                            <div class="service-card h-100">
                                {!! $element?->data_values?->icon !!}
                                <p>{{ $element?->lang('title') }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>



    <!----------- Physical Therapy two section End ------------>


    <!----------- Register form page three section start ------------>
    @include('web.services.partials.request_form')
    <!----------- Register form page three section End --------------->






    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection
