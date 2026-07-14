@php
$locale = app()->getLocale();
@endphp

@extends('web.layouts.app')
@section('title', 'Blog Details')


 
@section('content')


    <!--    PAGE HEADER-->
    <section class="page-section about py-5">
        <div class="container py-0 py-md-5 text-center">
            <h2>@lang('Details')</h2>
        </div>
    </section>
    <!--    PAGE HEADER END-->

    <!--    BLOG PAGE-->
    <section class="blog-section py-5">
        <div class="container">
            <div class="blog-image">
                
                <img src="{{ getImage(getFilePath('blog') . '/' . $blog->image, '500X263') }}" alt="Blog">
            </div>
            <div class="blog-date py-5 text-center">
                <span>
                    @if ($locale == 'en')
                    {{ Carbon\Carbon::parse($blog->created_at)->format('d M Y') }}
                    @elseif( $locale == 'ar')
                        {{ Carbon\Carbon::parse($blog->created_at)->translatedFormat('d M Y') }}
                    @endif
                </span>
            </div>
            <div class="blog-page-title pb-5">
                <h2>
                    @if ($locale == 'en')
                    {{$blog->title}}
                    @elseif( $locale == 'ar')
                        {{$blog->title_ar}}
                    @endif
                </h2>
            </div>
            <div class="blog-details">
                @if ($locale == 'en')
                {!! $blog->description !!}
                @elseif( $locale == 'ar')
                    {!! $blog->description_ar !!}
                @endif
            </div>

        </div>
    </section>
    <!--    BLOG PAGE END-->




@endsection
