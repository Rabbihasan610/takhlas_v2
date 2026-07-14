@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('Ligal Document'))



@section('content')
    <x-service_header title="Ligal Document" url="" />


    @php
      $legal_departmentElements = getContent('legal_department.element', false, null, true);
    @endphp



      @if($legal_departmentElements->count() == 0)
          <div class="container">
              <div class="row my-2">
                  <div class="col-12">
                      <div class="alert alert-warning mt-3">
                          {{ __('No legal documents available at the moment.') }}
                      </div>
                  </div>
              </div>
          </div>
      @else

      <section class="py-5">
            <div class="container">
                  <div class="row">
                        @foreach ($legal_departmentElements as $legal_departmentElement)
                        <div class="col-12">
                              <div class="legal">
                                    <h2>{{ @$legal_departmentElement?->lang('title') }}</h2>
                                    <p>{!! @$legal_departmentElement?->lang('description') !!}</p>
                              </div>
                        </div>
                        @endforeach
                  </div>

            </div>
      </section>
      @endif


    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif
@endsection
