@php
    $sari_community_banner_content = getContent('sari_community_banner.content', true)
@endphp

<section class="community-about py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 col-lg-5 order-2 order-md-1">
                <div class="community-image">
                    <img src="{{ getImage('assets/images/frontend/sari_community_banner/' . @$sari_community_banner_content?->data_values?->image, '416x253') }}" alt="Community">
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-7 order-1 order-md-2 text-justify text-white mb-md-0 mb-3">
                {{ @$sari_community_banner_content?->lang('title') }}
            </div>
        </div>
    </div>
</section>
