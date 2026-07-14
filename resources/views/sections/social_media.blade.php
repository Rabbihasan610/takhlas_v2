@php
    $locale = app()->getLocale() ?? 'en';

    $socialMedias = getContent('social_media.element', false, null, true);
    $contactInfo = getContent('contact_information.content', true);
@endphp
 

<section class="contuct-bg py-5">
    <div class="container">
        <div class="row pt-md-5">
            <div class="col-12 col-md-8 m-auto">
                <h2>@lang('Contact Us')</h2>
                <hr>
                <form action="{{ route('contact.submit') }}" method="post">
                    @csrf
                    <div class="row py-md-5">
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control" id="floatingInput"
                                    placeholder="@lang('Name')">
                                <label for="floatingInput">@lang('Name')</label>
                            </div>
                        </div>
                         
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="text" name="phone" class="form-control" id="floatingInput"
                                    placeholder="@lang('Mobile Number')">
                                <label for="floatingInput">@lang('Mobile Number')</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control" id="floatingInput"
                                    placeholder="@lang('Email')">
                                <label for="floatingInput">@lang('Email')</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="text" name="address" class="form-control" id="floatingInput"
                                    placeholder="@lang('Address')">
                                <label for="floatingInput">@lang('Address')</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="text" name="city" class="form-control" id="floatingInput"
                                    placeholder="@lang('City')">
                                <label for="floatingInput">@lang('City')</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-floating mb-3">
                                <input type="text" name="country" class="form-control" id="floatingInput"
                                    placeholder="@lang('Country')">
                                <label for="floatingInput">@lang('Country')</label>
                            </div>
                        </div>
                         
                        <div class="col-12 mb-3">
                            <textarea name="message" id="massage" class="form-control" rows="5" placeholder="@lang('Message')"></textarea>
                        </div>
                        <div class="col-12">
                            <a href="#"><button class="btn btn-primary px-3" type="submit">@lang('Submit')</button></a>
                        </div>
                    </div>
                     </form>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="text-center">
                    <img src="{{asset('assets/web/images/contuct1.png') }}" alt="" class="img-fluid">
                    <h6>{{ @$contactInfo?->data_values?->email }}</h6>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="text-center">
                    <img src="{{asset('assets/web/images/contuct2.png') }}" alt="" class="img-fluid">
                    <h6>{{ @$contactInfo?->data_values?->mobile }}</h6>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="text-center">
                    <img src="{{asset('assets/web/images/contuct-3.png') }}" alt="" class="img-fluid">
                    <h6> {{ @$contactInfo?->lang('address') }}</h6>
                </div>
            </div>

        </div>
    </div>
</section>
