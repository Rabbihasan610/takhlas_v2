
@php
    $communityAbout = getContent('community_about.content', true);
@endphp

<section class="py-5 community-about">
    <div class="container">
        <div class="pb-5 section-title no-after">
            <h4>
                {{ @$communityAbout?->lang('title') }}
            </h4>
        </div>
        <div class="row align-items-center">
            <div class="col-12 col-md-6 col-lg-5">
                <div class="community-image">
                    <img src="{{ getImage('assets/images/frontend/community_about/' . @$communityAbout?->data_values?->image, '500X263') }}" alt="Community">
                </div>
            </div>
            <div class="mt-3 col-12 col-md-6 col-lg-7 mt-md-0">
                <p>
                   {{ @$communityAbout?->lang('description') }}
                </p>

                <div class="pt-4">
                    <a href="{{route('community')}}" class="read-more">{{__('Read More')}}</a>
                </div>
            </div>
        </div>
    </div>
</section>
