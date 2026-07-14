@php
    $workshop_process_content = getContent('workshop_process.content', true);
@endphp

<section class="full_background py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <iframe width="900" height="315"
                            src="https://www.youtube.com/embed/{{ extractYouTubeID($workshop_process_content?->data_values?->video_url) }}"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <div class="youtube-sectin-img">
                    <img src="{{ getImage('assets/images/frontend/workshop_process/' . @$workshop_process_content?->data_values?->image) }}" alt="{{ @$workshop_process_content?->lang('title') }}" class="img-fluid">
                </div>
            </div>

        </div>
    </div>
</section>
