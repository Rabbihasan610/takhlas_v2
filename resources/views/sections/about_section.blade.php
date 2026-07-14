
@php
    $aboutSectionContent = getContent('about_section.content', true);
    $myGoals = getContent('my_goals.element', false, null, true);
    $myVision = getContent('my_vision.content', true);
    $myMessage = getContent('my_message.content', true);
@endphp

<section class="py-5 about-section">
    <div class="container">

        <div class="row">
            <div class="pb-4 col-12 col-md-6 col-lg-3 pb-lg-0">
                <div class="about-image">
                    <img src="{{ getImage('assets/images/frontend/about_section/' . @$aboutSectionContent?->data_values?->image, '271x336') }}" alt="{{ gs('site_name') }}">
                </div>
            </div>

            <div class="pb-4 col-12 col-md-6 col-lg-3 pb-lg-0">
                <div class="p-3 about-box">
                    <div class="about-text">
                        <h6>
                            {{ __('My Goals') }}
                        </h6>
                        <ul>
                            @if (!empty($myGoals))
                                @foreach ($myGoals as $goal)
                                    <li>
                                        <span></span>
                                        {{ @$goal?->lang('title') }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            @if (!empty($myVision))
            <div class="pb-4 col-12 col-md-6 col-lg-3 pb-lg-0">
                <div class="about-box">
                    <img src="{{ getImage('assets/images/frontend/my_vision/' . @$myVision?->data_values?->image, '306x136') }}" alt="{{ __('Image') }}">
                    <div class="p-3 about-text">
                        <h6>
                            <i class="fa-solid fa-check"></i>
                            {{ @$myVision?->lang('title') }}
                        </h6>
                        <p>
                            {{ @$myVision?->lang('vision') }}
                        </p>
                    </div>
                </div>
            </div>
            @endif

            @if (!empty($myMessage))
            <div class="pb-4 col-12 col-md-6 col-lg-3 pb-lg-0">
                <div class="about-box">
                    <div class="about-text">
                        <img src="{{ getImage('assets/images/frontend/my_message/' . @$myMessage?->data_values?->image, '306x136') }}" alt="{{ __('Image') }}">
                        <div class="p-3 about-text">
                            <h6>
                                <i class="fa-solid fa-check"></i>
                                {{ @$myMessage?->lang('title') }}
                            </h6>
                            <p>
                                {{ @$myMessage?->lang('message') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
