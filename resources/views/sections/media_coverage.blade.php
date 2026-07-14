@php
    $media_coverage_content = getContent('media_coverage.content', true);
    $media_coverage_elements = getContent('media_coverage.element', false, null, true);
@endphp

<section>
    <div class="container">
        {{-- <div class="row">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                <div class="media-coverage-right-box">
                   <div class="media-coverage-content">
                        <h3>{{ @$media_coverage_content?->lang('title') }}</h3>
                        <p>{{ @$media_coverage_content?->lang('details') }}</p>
                        <div class="pt-4 media-coverage-btn d-flex justify-content-start">
                            <a href="{{route('media')}}" class="learn-more">@lang('Learn More')</a>
                            <p><span><i class="fas fa-play"></i></span> @lang('Video Introduction')</p>
                        </div>
                   </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                <div class="media-coverage-left-box">
                    <div class="media-coverage-left-image">
                        <img src="{{ getImage('assets/images/frontend/media_coverage/' . @$media_coverage_content?->data_values?->image) }}" alt="{{ @$media_coverage_content?->lang('title') }}">

                        <div class="media-coverage-left-layer">
                            <h3>{{ @$media_coverage_content?->lang('message') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="row media-coverage-social-title">
            <div class="pb-4 col-12 col-md-12 col-lg-12">
                <h3>@lang('My Social Media Link')</h3>
                <hr>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                <div class="media-coverage-social-box">
                    @foreach ($media_coverage_elements as $media_coverage_element)
                        @php
                            $link = $media_coverage_element->data_values->link ?? '#';
                            if (!Str::startsWith($link, ['http://', 'https://'])) {
                                $link = 'https://' . ltrim($link, '/');
                            }
                        @endphp
                        <a href="{{ $link }}" target="_blank">
                            <img src="{{ getImage('assets/images/frontend/media_coverage/' . $media_coverage_element->data_values->image) }}" alt="">
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@push('css')
<style>
    .media-coverage-right-box {
        padding-left: 0px;
        position: relative;
    }
    .media-coverage-right-box::after {
        content: "";
        position: absolute;
        top: 30px;
        left: -350px;
        width: 700px;
        height: 700px;
        border-radius: 50%;
        background-color: rgba(238, 249, 250, 1);
        z-index: -1;
    }

    .media-coverage-content{
        padding: 100px 0px;
    }

    .media-coverage-content h3{
        font-weight: 700;
        font-size: 36px;
        line-height: 46px;
    }

    .media-coverage-content p{
        font-weight: 400;
        font-size: 16px;
        line-height: 26px;
    }

    .media-coverage-btn .learn-more{
        font-weight: 600;
        font-size: 16px;
        line-height: 26px;
        text-decoration: none;
        background: rgba(45, 0, 81, 1);
        border-radius: 5px;
        padding: 10px 20px;
        margin-right: 20px;
        color: #fff;
    }

    .media-coverage-btn p{
        font-weight: 400;
        font-size: 16px;
        line-height: 26px;
        color: #000;
        margin-top: 10px;
        cursor: pointer;
    }

    .media-coverage-btn p span{
        margin-right: 10px;
        font-size: 20px;
    }

    .media-coverage-left-box{
        padding-right: 0px;
    }

    .media-coverage-left-image{
        position: relative;
        padding: 0px 30px;
        margin-top: 70px;
    }

    .media-coverage-left-image::before{
        content: "";
        position: absolute;
        top: 20%;
        left: 25%;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: linear-gradient(119.72deg, rgba(201, 4, 219, 0.87) -6.12%, rgba(128, 39, 201, 0.88) 108.98%);
        z-index: -1;
    }

    .media-coverage-left-image img{
        width: 100%;
        height: 350px;
    }

    .media-coverage-left-layer{
        position: absolute;
        top: 92%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #fff;
        font-weight: 700;
        font-size: 24px;
        line-height: 34px;
        background:rgba(0, 180, 219, 1);
        width: 60%;
        height: 180px;
        border-radius: 10px;
        padding: 50px 30px;
        letter-spacing: 5px;
        z-index: 1;
    }

    .media-coverage-left-layer::after{
        content: "";
        position: absolute;
        top: 100%;
        left: 10%;
        border-left: 30px solid transparent;
        border-right: 30px solid transparent;
        border-top: 30px solid rgba(0, 180, 219, 0.8);
    }


    .media-coverage-social-title h3{
        font-weight: 700;
        font-size: 36px;
        line-height: 46px;
        color: #3270AA;
    }

    .media-coverage-social-box{
        margin-top: 20px;
        margin-bottom: 50px;
        text-align: center;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        background: linear-gradient(119.72deg, rgba(255, 225, 243, 1) -6.12%, rgba(230, 220, 255, 1) 108.98%);
        padding: 15px 20px;
        border-radius: 10px;
    }

    .media-coverage-social-box a{
        padding: 10px 45px;
        text-decoration: none;
        border-right: 1px solid rgba(226, 190, 221, 1);
    }

    .media-coverage-social-box a:first-child{
        padding-left: 20px !important;
    }

    .media-coverage-social-box a:last-child{
        border-right: none;
        padding-right: 20px !important;
    }

    .media-coverage-social-box a img{
        width: 50px;
        height: 50px;
    }


    @media only screen and (max-width: 767px) {
        .media-coverage-social-box {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .media-coverage-social-box a {
            padding: 10px 0;
            border-right: none;
            width: auto !important;
            margin: 0 5px;
            text-align: center;
        }

        .media-coverage-social-box a img{
            width: 40px;
            height: 40px;
        }
    }


</style>
@endpush
