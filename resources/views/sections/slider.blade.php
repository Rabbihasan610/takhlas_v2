@php
    $sliderElements = getContent('slider.element', false, null, true);
@endphp

<section class="home-section-slider">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($sliderElements as $key => $sliderElement)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    @if ($locale == 'en')
                        <a href="{{ @$sliderElement?->data_values?->link }}">
                            <img src="{{ getImage('assets/images/frontend/slider/' . @$sliderElement?->data_values?->image, '1368x350') }}"
                                class="d-block w-100 img-fluid slider-image" alt="{{ __('Image') }}">
                        </a>
                    @elseif($locale == 'ar')
                        <a href="{{ @$sliderElement?->data_values?->link }}">
                            <img src="{{ getImage('assets/images/frontend/slider/' . @$sliderElement?->data_values?->image_ar, '1368x350') }}"
                                class="d-block w-100 img-fluid slider-image" alt="{{ __('Image') }}">
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">{{ __('Previous') }}</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">{{ __('Next') }}</span>
        </button>
    </div>
</section>

@push('js')
    <style>
        #carouselExampleControls {
            height: 100% !important;
        }

        .slider-image {
            height: 100% !important;
            border-top: 1px solid #f8f2f2;
            border-bottom: 1px solid #f8f2f2;
        }

        /* Responsive adjustment */
        @media (max-width: 768px) {
            .slider-image {
                height: 100% !important;
            }

            #carouselExampleControls {
                height: 100% !important;
            }
        }

        @media (max-width: 576px) {
            .slider-image {
                height: 120px !important;
            }
        }
    </style>
@endpush
