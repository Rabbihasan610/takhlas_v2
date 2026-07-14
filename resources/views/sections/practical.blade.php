@php
    $practicalContent = getContent('practical.content', true);
@endphp

<section class="py-md-5">
    <div class="container">
        <div class="row py-md-5">
            <div class="col-12 col-md-6">
                <div class="certificates-img">
                    <img src="{{ getImage('assets/images/frontend/practical/' . @$practicalContent?->data_values?->image, '645x400') }}"
                        class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="certificates p-4 mt-md-5">
                    <h1>{{ @$practicalContent?->lang('title') }}</h1>
                    <p>{{ @$practicalContent?->lang('sub_title') }}</p>
                    <a href="#"><button class="btn parimary2-btn">@lang('Join with us')</button></a>
                </div>
            </div>

        </div>
    </div>
</section>




