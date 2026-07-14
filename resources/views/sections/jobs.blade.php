@php
    $jobsContent = getContent('jobs.content', true);
    $jobsElements = getContent('jobs.element', false, null, true);
@endphp

<section class="py-5">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-6">
                <div class="educational-video">
                    <h1>{{ @$jobsContent?->lang('title') }}</h1>
                    <p>@lang('79 Job Available')</p>

                </div>
            </div>
            <hr>

            <div class="row">
                @foreach ($jobsElements as $jobsElement)
                    <div class="col-12 col-md-4 mb-3">

                        <div class="card text-center pb-3 h-100">
                            <img src="{{ getImage('assets/images/frontend/jobs/' . @$jobsElement?->data_values?->image, '377x250') }}"
                                class="img-fluid" alt="">
                            <div class="card-video-body vacancies text-center">
                                <h5 class="card-title p-2">{{ @$jobsElement?->lang('title') }}</h5>
                                <a href="#"><button class="btn parimary2-btn">@lang('Apply Now')</button></a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
