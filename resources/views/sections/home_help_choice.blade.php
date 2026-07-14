@php
    $content = getContent('home_help_choice.content', true);
    $items = getContent('home_help_choice.element', false, null, true);
@endphp

<section class="home-section help-choice-section">
    <div class="home-container">
        <div class="section-head with-ruler">
            <div>
                <span class="vertical-label">{{ @$content?->lang('label') ?: __('Services') }}</span>
                <h2>{!! nl2br(e(@$content?->lang('title') ?: __('What Would You Like Help With?'))) !!}</h2>
            </div>
        </div>
        <div class="help-card-grid">
            @foreach ($items as $item)
                <article class="help-card tone-{{ @$item->data_values?->tone ?: 'purple' }}">
                    <div class="help-icon"><i class="{{ @$item->data_values?->icon }}"></i></div>
                    <h3>{{ $item->lang('title') }}</h3>
                    <p>{{ $item->lang('description') }}</p>
                    <a href="{{ url(@$item->data_values?->url ?: '/') }}">
                        {{ @$content?->lang('button_text') ?: __('Explore') }} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
