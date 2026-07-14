@php
    $locale = app()->getLocale() ?? 'en';
@endphp

@extends('web.layouts.app')
@section('title', __('Home'))

@section('content')

     <x-service_header title="{{_('Lists of treatment and consultation centers')}}" url="" />

      <!----------- google map Hero section end ------------------>


      <!----------- provide section start ----------->

      <section class="py-5 job-deatls-search">
            <div class="container">
                  <div class="row">
                        <div class="col-md-4">
                              <select class="form-select" aria-label="Default select example">
                                    <option selected>Hotels specialized in treatment</option>
                                    <option value="1">one</option>
                                    <option value="2">two</option>
                                    <option value="3">three</option>
                              </select>
                        </div>
                        <div class="col">
                              <select class="form-select" aria-label="Default select example">
                                    <option selected>City</option>
                                    <option value="1">one</option>
                                    <option value="2">two</option>
                                    <option value="3">three</option>
                              </select>
                        </div>
                        <div class="col">
                              <select class="form-select" aria-label="Default select example">
                                    <option selected>Select Location</option>
                                    <option value="1">one</option>
                                    <option value="2">two</option>
                                    <option value="3">three</option>
                              </select>
                        </div>
                        <div class="col">
                              <select class="form-select" aria-label="Default select example">
                                    <option selected>Near by</option>
                                    <option value="1">one</option>
                                    <option value="2">two</option>
                                    <option value="3">three</option>
                              </select>
                        </div>
                        <div class="col">
                              <button class="btn btn-success px-5"> Book Now</button>
                        </div>
                        <div class="row py-5">
                              <div class="col-12">
                                    <div class="google-map">
                                          <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29207.94486554956!2d90.37976985!3d23.78325975!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7497c1fa0eb%3A0xaeb53db28713ca45!2sWard-16%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1741191239271!5m2!1sen!2sbd"
                                                width="100%" height="450" style="border:0;" allowfullscreen=""
                                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    </div>
                              </div>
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
