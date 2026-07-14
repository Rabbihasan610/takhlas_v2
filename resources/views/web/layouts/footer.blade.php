@php
    $footerContents = getContent('contact_information.content', true);
    $socialMediaElements = getContent('social_media.element', null, false, true);
@endphp




    <footer class="footer_full_background py-5">
        <div class="container footer-backgorund">
            <div class="row">
                <div class="col-12 col-md-9">
                    <div class="footer-logo py-3">
                        <img src="{{ siteLogo() }}" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="footer-top-text py-3">
                        <p class="px-3"><span>{{ gs()->site_name }}</span> {{ __('specialized for addiction treatment') }}</p>
                    </div>
                </div>
                <div class="row py-3">
                    <div class="col-12 col-md-4">
                        <div class="footer-menu">
                            <h5>@lang('Contact with us!')</h5>
                            <p class="d-flex address"><span>@lang('Address') </span><span class="px-3"> {{ @$footerContents?->lang('address') }}</span></p>
                            <div class="call-icon d-flex">
                                <i class="fa-solid fa-phone-volume"></i>
                                <div class="emearjency-number pb-3">
                                    <h6>@lang('Emergency Call')</h6>
                                    <p>{{ @$footerContents?->lang('phone') }}</p>
                                </div>

                            </div>
                            <a href="#"><button class="btn ">@lang('Request for appointment')</button></a>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="footer-menu">
                            <h5>@lang('Menu Link')</h5>
                            <ul>
                                <li>
                                    <a href="{{ route('about') }}">@lang('About us')</a>
                                </li>
                                <li>
                                    <a href="{{ route('education.resources') }}">@lang('Resources')</a>
                                </li>
                                <li>
                                    <a href="{{ route('workshop') }}">@lang('Workshop')</a>

                                </li>
                                <li>
                                    <a href="{{ route('legal') }}">@lang('Legal Section')</a>
                                </li>
                                <li>
                                    <a href="{{ route('blogs') }}">@lang('Blogs')</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-md-5">
                        <div class="footer-menu">
                            <h5>@lang('Subscriber Newsletter')</h5>
                            <div class="subscribe-icon d-flex">
                                <span><i class="fa-solid fa-bell"></i></span>
                                <p>@lang('Please sign up to follow the latest news and vents from us, we promise not to spam your inbox')</p>
                            </div>

                            <div class="input-group subscribe mb-3">
                                <input type="text" class="form-control" placeholder="@lang('Enter your email address')">
                                <button class="btn btn-primary">@lang('Subscribe')</button>

                            </div>

                            <div class="sorcial-icon">
                                @foreach ($socialMediaElements as $element)
                                    <a href="{{ $element->data_values->link }}" target="_blank"><i style="color:black !important" class="{{ $element->data_values->icon }}"></i></a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </footer>


