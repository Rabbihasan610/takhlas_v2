@php
    $heroSectionContent = getContent('hero_section.content', true);
@endphp


<section class="hero"
    style="background: url('{{ getImage('assets/images/frontend/hero_section/' . @$heroSectionContent?->data_values?->image, '1920x700') }}') no-repeat center center/cover">

    <div class="container pb-md-5">
        <div class="row py-md-5">
            <div class="col-12 col-md-6 mb-4">
                <div class="hero-text py-md-5">
                    <h1> {{ @$heroSectionContent?->lang('title') }}</h1>
                    <p>{{ @$heroSectionContent?->lang('sub_title') }}</p>
                    <a href="{{ url(@$heroSectionContent?->data_values?->button_url ?? '/') }}"
                        class="primary-btn mb-3">
                        {{ @$heroSectionContent?->lang('button_text') }}
                    </a>
                   
                </div>

            </div>
        </div>
    </div>
</section>







@push('css')
    <style>
      
    </style>
@endpush
