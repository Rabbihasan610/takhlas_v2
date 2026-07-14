@php
    $sports_eventsContent = getContent('sports_events.content', true);
@endphp


<section class="py-5">
    <div class="container">
        <div class="row py-md-5">
            <div class="col-12 col-md-6">
                <div class="certificates-img">
                    <img src="{{ getImage('assets/images/frontend/sports_events/' . @$sports_eventsContent?->data_values?->image, '650x350') }}"
                        class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="certificates p-md-5 mt-md-5">
                    <h1>{{ @$sports_eventsContent?->lang('title') }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
