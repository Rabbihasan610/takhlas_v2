@props([
    "title" => "",
    "url" => ""
])

<section class="service-five-background" style="background-image: url('{{ asset('assets/web/images/banner.png') }}');">
    <div class="container">
        <div class="row py-5">
            <div class="col-12 col-md-10">
                <div class="service-hero">
                    <h1>
                        @if (!empty($title))
                            {{ __($title) }}
                        @endif
                    </h1>
                </div>
            </div>
            @if (!empty($url))
            <div class="col-12 col-md-2">
                <div class="service-hero-button">
                    <a href="{{ $url }}"><button class="btn parimary-btn">{{ __('Get Appointment') }}</button></a>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
