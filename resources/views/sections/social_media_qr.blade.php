@php
    $social_media_qr_content = getContent('social_media_qr.content', true);
    $media_coverage_elements = getContent('media_coverage.element', false, null, true);
@endphp


<section>
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                <h3 class="text-white">{{ @$social_media_qr_content?->lang('title') }}</h3>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 pb-2">
                <div class="social-scaner-box d-flex">
                    @foreach ($media_coverage_elements as $social)
                        @php
                            $link = $social->data_values->link ?? '#';
                            if (!Str::startsWith($link, ['http://', 'https://'])) {
                                $link = 'https://' . ltrim($link, '/');
                            }
                        @endphp
                        <div class="social-scane-box-layer">
                            <a href="{{ $link }}" target="_blank">
                                <img src="{{ getImage('assets/images/frontend/media_coverage/' . $social?->data_values?->image_qr) }}"
                                    alt="">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


@push('css')
    <style>
        .yt-video-box-layer {
            width: 100%;
            height: 200px;
        }

        .yt-video-box-layer iframe {
            width: 100%;
            height: 100% !important;
            border-radius: 10px;
        }

        .social-scaner-box {
            width: 100%;
            height: 100%;
        }

        .social-scane-box-layer {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 120px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #adb4b4;
            padding: 5px;
            margin-right: 15px;
        }

        .social-scane-box-layer img {
            width: 100%;
            height: 100%;
            border-radius: 10px;
        }

        @media only screen and (max-width: 767px) {
            .social-scaner-box {
                display: block;
            }

            .social-scane-box-layer {
                width: 40px;
                height: 40px;
            }

            .social-scane-box-layer img {
                width: 100%;
                height: 100%;
                border-radius: 10px;
            }

            .social-scane-box-layer a {
                width: 100%;
                height: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .social-scane-box-layer img {
                width: 100%;
                height: 100%;
                border-radius: 10px;
            }


        }
    </style>
@endpush


@push('js')
    <script>
        $(document).ready(function() {

        });
    </script>
@endpush
