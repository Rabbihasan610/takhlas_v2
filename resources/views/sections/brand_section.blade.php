@php
    $brandContent = getContent('brand_section.content', true);
    $brandElemets = getContent('brand_section.element', false, null, true);
@endphp



<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="just-choose">
                    <h3>{{ @$brandContent?->lang('heading') }}</h3>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="just-choose-button float-end">
                    <a href="{{ url(@$brandContent?->data_values?->button_url ?? '/') }}"
                        class="primary-btn mb-3">
                        {{ @$brandContent?->lang('button_text') }}
                    </a>
                   
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-12 col-md-3 mb-3">
                    <div class="slick text-center h-100">
                        @foreach ($brandElemets as $brandElemet)
                            <i class="fa-solid fa-jet-fighter"></i>
                            <p>{{ @$brandElemet?->lang('description') }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
