@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Training'))



@section('content')
    <x-service_header title="Training" url="" />

    @if ($training_categories->count() > 0)
    @foreach ($training_categories as $category)
        <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="educational-video">
                            <h1>{{ $category?->lang('title') }}</h1>

                        </div>
                    </div>
                    <hr>
                </div>

                <div class="row">
                    @if($category->trainings->count() > 0)
                    @foreach ($category->trainings as $training)
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card text-center h-100">
                            <img src="{{ getImage(getFilePath('training') . '/' . $training->image) }}" class="card-vidio-top p-3 img-fluid" alt="">
                            <div class="card-video-body text-center">
                                <h5 class="card-title p-2">{{ $training?->lang('title') }}</h5>
                                <div class=" text-center vidio-button d-flex px-4 mb-3">
                                    <a href="#"><button class="btn btn-outline-secondary ">@lang('Enroll Now')</button></a>
                                    <p class="pt-2"> <strong>@lang('Duration')</strong> 2hr 52 @lang('min')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="col-12">
                        <div class="alert alert-info">
                            @lang('No trainings available in this category at the moment.')
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @endforeach
    @endif


    <!----------- Professional certificates section start --------------->

    @php
         $professional_certificates_content = getContent('professional_certificates.content', true);

         $practical_training_content = getContent('practical_training.content', true);

         $resources_content = getContent('resources.content', true);
         $resources_elements = getContent('resources.element', false, null, true);
    @endphp


    <section class="py-md-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="certificates p-4 mt-md-5">
                        <h1>{{  @$professional_certificates_content?->lang('title') ?? __('Professional Certificates') }}</h1>
                        <p>{{  @$professional_certificates_content?->lang('description') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="certificates-img">
                        <img src="{{ getImage('assets/images/frontend/professional_certificates/' . @$professional_certificates_content->data_values->image) }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-md-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="certificates-img">
                        <img src="{{ getImage('assets/images/frontend/practical_training/' . @$practical_training_content->data_values->image) }}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="certificates p-4 mt-md-5">
                        <h1>{{  @$practical_training_content?->lang('title') ?? __('Practical Training') }}</h1>
                        <p>{{  @$practical_training_content?->lang('description') }}</p>
                        <a href="#"><button class="btn parimary2-btn">@lang('Join with us')</button></a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="py-md-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="advantage-top">
                        <h2>{{ @$resources_content?->lang('title') ?? __('Resources') }}</h2>
                    </div>
                    <div class="advantage-body">
                        @foreach ($resources_elements as $element)
                            <p><i class="fa-solid fa-circle-check"></i><span>{{ $element?->lang('title') }}</span></p>
                        @endforeach
                    </div>
            </div>
        </div>
    </section>
    <!----------- Professional certificates section End --------------->


    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif
@endsection
