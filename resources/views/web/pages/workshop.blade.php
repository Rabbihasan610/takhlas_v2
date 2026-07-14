@php
    $locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('About Us'))



@section('content')
    <x-service_header title="Workshops" url="" />


    @if ($workshops->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="row">
                    @foreach ($workshops as $key => $workshop)
                        <div class="col-12 col-md-4 mb-3">
                            <div class="workshop-card-section h-100">
                                <div class="card-section-body">
                                    <img src="{{ getImage(getFilePath('workshop') . '/' . @$workshop->image, '400x400') }}"
                                        class="card-img-top p-3" alt="...">
                                    <div class="card-workshop-body">
                                        <div class="card-workshop-btn d-grid gap-2">
                                            <a href="#"><button class="btn"><strong>@lang('Workshop')
                                                        #{{ $key + 1 }}</strong></button></a>
                                        </div>
                                        <h5 class="card-title">{{ @$workshop?->lang('title') }}</h5>
                                        @foreach ($workshop->items as $item)
                                            <p class="card-text d-flex pb-3"><i class="fa-solid fa-square-check"></i>
                                                <span>
                                                    {{ @$item?->lang('title') }}
                                                </span>
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @php
        $workshop_objectives_content = getContent('workshop_objectives.content', true);
        $workshop_objectives_elements = getContent('workshop_objectives.element', false, null, true);

        $workshop_requirements_content = getContent('workshop_requirements.content', true);
        $workshop_requirements_elements = getContent('workshop_requirements.element', false, null, true);

        $workshop_duration_schedule_content = getContent('workshop_duration_schedule.content', true);
        $workshop_duration_schedule_elements = getContent('workshop_duration_schedule.element', false, null, true);
    @endphp

    <section class="goals_background py-md-5">
        <div class="container mb-md-5">
            <div class="row py-md-5">
                <div class="col-12 col-md-4">
                    <div class="advantage-top">
                        <h2>{{ @$workshop_objectives_content?->lang('title') ?? __('Workshop Objectives') }}</h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($workshop_objectives_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ @$element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="advantage-top">
                        <h2>{{ @$workshop_requirements_content?->lang('title') ?? __('Workshop Requirements') }}</h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($workshop_requirements_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ @$element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="advantage-top">
                        <h2>{{ @$workshop_duration_schedule_content?->lang('title') ?? __('Workshop Duration Schedule') }}
                        </h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($workshop_duration_schedule_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ @$element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
    </section>


    <section class="register-form-bg py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 mx-auto">
                    <div class="register-form-head">
                        <h4>@lang('To register and know the location of the workshop and other details, please fill out the following form')</h4>
                        <hr>
                    </div>
                    <form action="" method="post">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Mobile Number')</label>
                                    <input type="text" class="form-control  py-3" placeholder="@lang('Mobile Number')">
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Email')</label>
                                    <input type="text" class="form-control  py-3" placeholder="@lang('Email')">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Address')</label>
                                    <input type="text" class="form-control py-3" id=""
                                        placeholder="@lang('Address')">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">@lang('Workshop Required')</label>
                                <select class="form-select form-control-lg py-3" aria-label="Default select example">
                                    <option selected>@lang('Workshop Required')</option>
                                    <option value="Regression Prevention">
                                        @lang('Regression Prevention')</option>
                                    <option value="Medical treatment">
                                        @lang('Medical treatment')</option>
                                    <option value="Psychotherapy">@lang('Psychotherapy')</option>
                                    <option value="Understanding Addiction">@lang('Understanding Addiction')
                                    </option>
                                </select>
                            </div>
                            <a href="#"><button class="btn primary-btn">@lang('Submit Request')</button></a>
                        </div>
                    </form>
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
