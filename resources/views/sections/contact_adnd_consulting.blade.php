

@php
    $contactAndConsult = getContent('contact_and_consult.content', true);
    $contactAndConsultElements = getContent('contact_and_consult.element', false, null, true);
@endphp

<section class="clearfix py-5 consulting-section">
    <div class="container">
        <div class="pb-5 section-title no-after">
            <h4>
                {{ @$contactAndConsult?->lang('title') }}
            </h4>
        </div>
        <div class="row justify-content-center">
            @foreach ($contactAndConsultElements as $contactAndConsultElement)
                <div class="pb-4 col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="consulting-box">
                        <img src="{{ getImage('assets/images/frontend/contact_and_consult/' . @$contactAndConsultElement?->data_values?->image, '500X263') }}"
                            alt="Consulting">
                        <p>
                            {{ @$contactAndConsultElement?->lang('description') }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
