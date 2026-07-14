@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Research & Development'))



@section('content')
    <x-service_header title="Research & Development" url="" />


    @if($development_categories->count() > 0)
        @foreach ($development_categories as $category)
              <section class="py-md-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="educational-video">
                                <h1>{{ $category?->lang('title') }}</h1>
                                <hr>
                            </div>
                        </div>
                        <div class="row py-md-3">

                            @foreach ($category->developments as $development)

                            <div class="col-12 col-md-3 mb-3">
                                <div class="card-section Research-bg h-100">
                                    <div class="card-section-body">
                                        <img src="{{ getImage(getFilePath('development') . '/' . $development->image) }}" class="card-img-top p-2" alt="...">
                                        <div class="card-body Research">
                                            <h5 class="card-title">{{ $development?->lang('title') }}</h5>
                                            <hr>
                                            @foreach($development->items as $key => $item)
                                                <div class="pb-2">
                                                    <i class="fa-solid fa-square-check"></i>
                                                    <span>{{ $item?->lang('title') }}</span>
                                                </div>
                                            @endforeach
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
