@php
    $mediaContent = getContent('media.content', true);
    $mediaElements = getContent('media.element', false, null, true);
@endphp

<section>
    <div class="container">
        <div class="row">
            @foreach ($mediaElements as $item)
            <div class="py-3 col-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">
                <div class="yt-video-box">
                    <div class="yt-video-box-layer">
                        <iframe src="https://www.youtube.com/embed/{{ extractYouTubeID($item?->data_values?->url) }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            @endforeach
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
</style>
@endpush
