@php
    $blogContent = getContent('blog.content', true);
    $blogs = App\Models\Blog::where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
@endphp


<!----------- card section start ------------>

<section class="py-md-5">
    <div class="container">
        <div class="row py-5">
            @foreach ($blogs as $blog)
                <div class="col-12 col-md-4 mb-3">
                    <div class="card border-0">
                        <img src="{{ getImage(getFilePath('blog') . '/' . $blog->image, '500X263') }}" class="p-3 radius-2" alt="Blog">
                        <div class="card-body pt-0">
                            <small>@lang('By') <b> @lang('Admin')</b> | {{ $blog->blog_category->name }}</small>

                            <h6 class="border-bottom py-2">
                                @if ($locale == 'en')
                                    {{ $blog->title }}
                                @elseif($locale == 'ar')
                                    {{ $blog->title_ar }}
                                @endif
                            </h6>

                            <section>
                                @if ($locale == 'en')
                                    {!! Str::limit(strip_tags($blog->description), 100) !!}
                                @elseif($locale == 'ar')
                                    {!! Str::limit(strip_tags($blog->description_ar), 100) !!}
                                @endif
                            </section>

                            <a class="text-muted fs-6"  href="{{ route('blog.details', $blog->slug) }}"> @lang('Continue Reading') <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!----------- card section End --------------->



