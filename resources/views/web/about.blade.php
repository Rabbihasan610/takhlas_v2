@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', __('About Us'))



@section('content')
    <x-service_header title="About Us" url="" />

    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif


    @php
        $doctorCategories = App\Models\DoctorCategory::where('status', "Active")
        ->whereHas('doctors', function ($query) {
            $query->where('status', 1);
        })
        ->get();
    @endphp


@foreach ($doctorCategories as $category)
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="dr-card-top">
                    <h4>{{ $category?->lang('title') }}</h4>
                    <hr>
                </div>
            </div>
            <div class="row ">
                @if($category->doctors->count() > 0)
                    @foreach ($category->doctors as $doctor)
                        <div class="col-12 col-md-3  mb-3">
                            <div class="dr-list">
                                <img src="{{ getImage(getFilePath('doctor') . '/' . $doctor->image) }}" class="img-fluid" alt="{{ $doctor?->lang('name') }}">
                                <div class="dr-boy">
                                    <h4 class="pt-3">{{ $doctor?->lang('name') }}</h4>
                                    <p>{{ $category?->lang('title') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>

@endforeach
@endsection
