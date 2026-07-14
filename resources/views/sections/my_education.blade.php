@php
    $my_education = getContent('my_education.content', true);
    $my_education_elements = getContent('my_education.element', false, null, true);
@endphp


<section class="education-section">
    <div class="container">
        <div class="section-title pb-5 mt-4">
            <h4>{{ @$my_education?->lang('title') }}</h4>
        </div>
        <div class="row">
            @foreach ($my_education_elements as $my_education_element)
            <div class="col-12 col-md-6 pb-4">
                <div class="education-box h-100">
                    <img src="{{ getImage('assets/images/frontend/my_education/' . @$my_education_element?->data_values?->image, '22x22') }}" alt="{{ @$my_education_element?->lang('title') }}">
                    <h4> {{ @$my_education_element?->lang('title') }} </h4>
                    <p>{{ @$my_education_element?->lang('university') }}</p>
                    <h6>{{ @$my_education_element?->lang('subject') }}</h6>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
