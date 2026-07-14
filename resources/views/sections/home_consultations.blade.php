@php
    $content = getContent('home_consultations.content', true);
    $items = getContent('home_consultations.element', false, null, true);
@endphp

<section class="home-section consultation-cards-section">
    <div class="home-container">
        <div class="section-head stacked-head">
            <h2>{!! nl2br(e(@$content?->lang('title') ?: __('Professional Consultation'))) !!}</h2>
        </div>
        <div class="consultation-card-grid">
            @foreach ($items as $item)
                <article class="consultation-card">
                    <i class="{{ @$item->data_values?->icon }}"></i>
                    <h3>{{ $item->lang('title') }}</h3>
                    <p>{{ $item->lang('description') }}</p>
                    <a href="{{ url(@$item->data_values?->url ?: '/') }}">{{ @$content?->lang('button_text') ?: __('Book Now') }}</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
