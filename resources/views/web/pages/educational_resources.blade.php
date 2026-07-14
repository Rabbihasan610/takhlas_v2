@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Educational Resources'))



@push('css')
<style>
    .education-img{
        width: 100%;
        height: 350px !important;
        border-radius: 15px !important;
    }
</style>
@endpush

@section('content')

    <x-service_header title="Educational Resources" url="" />


         <!----------- Educational video section start --------------->

      @if($basic_categories->count() > 0)
      @foreach ($basic_categories as $category)

      <section class="py-5">
            <div class="container">
                  <div class="row">
                        <div class="col-12 col-md-6">
                              <div class="educational-video">
                                    <h1>{{ $category?->lang('title') }}</h1>
                              </div>
                        </div>
                        <hr>
                  </div>
                  <div class="row row-cols-1 row-cols-md-3">
                        @foreach ($category->educations as $education)

                        <div class="col mb-3">
                              <div class="card text-center h-100">
                                    <img src="{{ getImage(getFilePath('education') . '/' . $education->image) }}" class="card-vidio-top education-img p-3" alt="{{ $education?->lang('title') }}">
                                    <div class="card-video-body text-center">
                                          <h5 class="card-title p-2">{{ $education?->lang('title') }}</h5>
                                          <p class="card-title mb-5 px-3">
                                                {{ $education?->lang('description') }}
                                          </p>
                                    </div>
                              </div>
                        </div>

                        @endforeach
                  </div>
            </div>
      </section>

      @endforeach
      @endif

      <!----------- Educational video section End --------------->

      <!----------- Periods and Magazines section End ------------>

      <!----------- Online Course section start ------------>
      <section class="online_class_bg py-5">
            <div class="container">
                  <div class="row py-md-5">
                        <div class="col-12">
                              <div class="online_class_text text-center">
                                    <h1>@lang('Online Course')</h1>
                              </div>
                        </div>

                  </div>


            </div>
      </section>

      <!----------- Online Course section start ------------>

      <!----------- Educational platforms section start ------------>

      @if($online_categories->count() > 0)
      @foreach ($online_categories as $category)
      <section class="py-5">
            <div class="container">
                  <div class="row py-md-5">
                        <div class="col-12">
                              <div class="educational-video">
                                    <h1>{{ $category?->lang('title') }}</h1>
                              </div>
                        </div>
                        <hr>
                  </div>
                  <div class="row">
                    @foreach ($category->educations as $education)
                        <div class="col-12 col-md-4 mb-3">
                              <div class="card text-center h-100">
                                    <img src="{{ getImage(getFilePath('education') . '/' . $education->image) }}" class="card-vidio-top p-3 education-img" alt="{{ $education?->lang('title') }}">
                                    <div class="card-video-body text-center">
                                        @if($education->type == 'youtube' || $education->type == 'website')
                                            <p class="text-center px-3">{{ $education?->lang('title') }}</p>
                                            <a href="{{ $education->link }}">@lang('Click Here')</a>
                                        @elseif($education->type == 'file')
                                            <p class="text-center px-3">{{ $education?->lang('title') }}</p>
                                            <a href="{{ getFile(getFilePath('education') . '/' . $education->file) }}" download>@lang('Download')</a>

                                        @else
                                            <h5 class="card-title p-2">{{ $education?->lang('title') }}</h5>
                                           <p class="card-title mb-5 px-5">{{ $education?->lang('description') }}</p>
                                        @endif
                                    </div>
                              </div>
                        </div>
                    @endforeach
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
