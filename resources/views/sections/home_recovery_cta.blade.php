@php $content = getContent('home_recovery_cta.content', true); @endphp

<section class="home-section recovery-cta-section">
    <div class="home-container">
        <div class="recovery-cta-box">
            <h2>{{ @$content?->lang('title') ?: __('Start Your Recovery Today') }}</h2>
            <p>{{ @$content?->lang('description') }}</p>
            <a href="{{ url(@$content?->data_values?->button_url ?: '/') }}">{{ @$content?->lang('button_text') ?: __('Start Now') }}</a>
        </div>
    </div>
</section>
