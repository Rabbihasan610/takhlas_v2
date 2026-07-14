
@php
    $certificateContent = getContent('certificate.content', true);
@endphp



<section class="certificates-bg py-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="aboutus-section">
                        <div class="certificates mt-md-5">
                            <h1>{{ @$certificateContent?->lang('title') }}</h1>
                            <p>{{ @$certificateContent?->lang('sub_title') }}
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="certificates-img float-end">
                        <img src="{{ getImage('assets/images/frontend/certificate/' . @$certificateContent?->data_values?->image, '425x300') }}"
                            class="img-fluid" alt="">
                    </div>

                </div>
            </div>
        </div>
    </section>