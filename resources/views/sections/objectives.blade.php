@php
    $objectivesElements = getContent('objectives.element', false, null, true);
@endphp




<section class="py-5">
    <div class="container">
        <div class="row"> 
            <h2>@lang('Objectives') </h2>
            <hr>
            @foreach ($objectivesElements as $objectivesElement)
                <div class="col-12 col-md-3 mb-3">

                    <div class="card h-100">
                        <img class="card-img-top p-2"
                            src="{{ getImage('assets/images/frontend/objectives/' . @$objectivesElement?->data_values?->image, '272x216') }}"
                            class="img-fluid slick-img " alt="{{ @$objectivesElement?->lang('title') }}" alt="">
                        <div class="card-body d-flex flex-column">
                            <p class="text-justify">
                                {{-- {!! Str::limit(@$objectivesElement?->lang('description'), 200, '...') !!} --}}
                                {!! @$objectivesElement?->lang('description') !!}
                            </p>
                            {{-- <div class="mt-auto card_btn">
                                <a href="#"
                                    class="btn p-0"><i> @lang('Read More')</i></a>
                            </div> --}}
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</section>
