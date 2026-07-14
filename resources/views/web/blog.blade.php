@php
    $locale = app()->getLocale();
@endphp
@extends('web.layouts.app')
@section('title', __('Blogs'))


@section('content')


    @php
        $blogContent = getContent('blog.content', true);
        $blogs = App\Models\Blog::where('status', 1)->orderBy('id', 'desc')->get();
    @endphp



    <!----------- card section start ------------>

    <section class="py-md-5">
        <div class="container">
            <div class="row py-5">
                @foreach ($blogs as $blog)
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card">
                            <img src="{{ getImage(getFilePath('blog') . '/' . $blog->image, '500X263') }}" class="p-3"
                                alt="Blog">
                            <div class="card-body pt-0">

                               <small>By <b> Admin</b> | {{ optional($blog->blog_category)->title }}</small>
                                <h5 class="border-bottom">
                                    @if ($locale == 'en')
                                        {{ $blog->title }}
                                    @elseif($locale == 'ar')
                                        {{ $blog->title_ar }}
                                    @endif
                                </h5>


                                <a href="{{ route('blog.details', $blog->slug) }}"><i class="fa-solid fa-arrow-right"></i>
                                    @lang('Read More') </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!----------- card section End --------------->

@endsection
