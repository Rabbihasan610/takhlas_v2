@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))

@section('content')

    <!-----------service five Hero section Start ------------------>
    <x-service_header title="{{ __('Recovery and Rehabilitation Programs') }}" url="" />


    <!----------- service five Hero section end ------------------>


    <!----------- comprehensive section start ----------->

    @php
        $recovery_services_banner = getContent('recovery_services_banner.content', true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="provide_text">
                        <h3>{{ @$recovery_services_banner?->lang('title') ?? __('Recovery and Rehabilitation Programs') }}
                        </h3>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="provide_img">
                        <img src="{{ getImage('assets/images/frontend/recovery_services_banner/' . @$recovery_services_banner?->data_values?->image, '300x300') }}"
                            alt="{{ @$recovery_services_banner?->lang('title') }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-----------  comprehensive section End ----------->

    <!-----------  Programs section start --------------->

    @php
        $types_of_programs_content = getContent('types_of_programs.content', true);
        $types_of_programs_elements = getContent('types_of_programs.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="card-head">
                    <h2>{{ @$types_of_programs_content?->lang('title') ?? __('Types of programs') }}</h2>
                </div>
                <div class="row">
                    @foreach ($types_of_programs_elements as $element)
                        <div class="col-12 col-md-3 mb-3">
                            <div class="card-section h-100">
                                <div class="card-program-body">
                                    <img src="{{ getImage('assets/images/frontend/types_of_programs/' . $element->data_values->image) }}"
                                        class="card-img-top img-fluid p-3" alt="{{ $element?->data_values?->title }}">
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


    <!----------- Programs section End --------------->

    <!----------- Program stages  section start ---------->

    @php
        $program_stages_content = getContent('program_stages.content', true);
        $program_stages_elements = getContent('program_stages.element', false, null, true);
    @endphp

    <section class=" program_background py-md-5">
        <div class="container">
            <div class="row">
                <div class="card-head">
                    <h2>{{ @$program_stages_content?->lang('title') ?? __('Program stages') }}</h2>
                </div>
                <div class="row">
                    @foreach ($program_stages_elements as $element)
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
    <!----------- Program stages two section End ---------->

    <!----------- Advantages section start ------------>

    @php
        $program_advantages_content = getContent('program_advantages', true);
        $program_advantages_elements = getContent('program_advantages.element', false, null, true);

        $program_condition_content = getContent('program_condition.content', true);
        $program_condition_elements = getContent('program_condition.element', false, null, true);
    @endphp

    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="advantage-top">
                        <h2>{{ @$program_advantages_content?->lang('title') ?? __('Advantages') }}</h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($program_advantages_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ $element?->lang('title') }}</span></p>
                        @endforeach
                    </div>

                </div>
                <div class="col-12 col-md-6">
                    <div class="advantage-top">
                        <h2>{{ @$program_condition_content?->lang('title') ?? __('Conditions') }}</h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($program_condition_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ $element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!----------- Advantages section End ------------>


    <!----------- Register form section End --------------->
  @include('web.services.partials.request_form')
    <!----------- Register form section End --------------->








    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection
