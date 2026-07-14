@php
    $aboutusContent = getContent('about_us.content', true);
    $aboutusElements = getContent('about_us.element', false, null, true);
@endphp

@push('css')
<style>
    .aboutus-icon{
        width: 40px;
        height: 40px;
        background: #D3D3D3;
        border-radius: 50%;
        background: #2490eb;
    }
    .aboutus-icon img{
        width: 30px;
        height: 30px;
        margin: 5px;
    }

    .respect p{
        font-weight: 400;
        font-size: 14px;
        line-height: 26px;
        color: #000000;
        margin-top: -10px;
    }
</style>
@endpush


<section class="py-md-5 aboutus-background">
    <div class="container">
        <div class="row py-5">
            <div class="col-12 col-md-5">
                <div class="aboutus-img">
                    <img src="{{ getImage('assets/images/frontend/about_us/' . @$aboutusContent?->data_values?->image, '500x500') }}" alt="{{ @$aboutusContent?->lang('heading') }}" class="img-fluid">
                </div>

            </div>
            <div class="col-12 col-md-7">
                <div class="aboutus-section">
                    <div class="aboutus-body">
                        <h2>{{ @$aboutusContent?->lang('heading') }}</h2>
                        <p>
                            {{ @$aboutusContent?->lang('description') }}
                        </p>

                    </div>
                    <div class="row">

                        @foreach ($aboutusElements->chunk(ceil($aboutusElements->count() / 2)) as $elements)
                        <div class="col-12 col-md-6">
                            @foreach ($elements as $element)
                            <div class="respect d-flex">
                                <div class="aboutus-icon">
                                    <img src="{{ getImage('assets/images/frontend/about_us/' . @$element?->data_values?->image, '50x50') }}" alt="{{ @$element?->lang('title') }}" class="img-fluid">
                                </div>
                                <p>{{ @$element?->lang('title') }}</p>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                        <div class="read-more-button">
                            <a href="{{ route('about') }}"><button class="btn primary-btn">@lang('Read More')</button></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
