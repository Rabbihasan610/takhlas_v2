@php
    $content = getContent('home_how_it_works.content', true);
    $items = getContent('home_how_it_works.element', false, null, true);
@endphp

<section class="home-section works-section">
    <div class="home-container text-center">
        <h2>{{ @$content?->lang('title') ?: __('How Takhlas Works') }}</h2>
        <p class="section-subtitle">{{ @$content?->lang('sub_title') }}</p>
        <div class="works-grid">
            @foreach ($items as $item)
                <article>
                    <i class="{{ @$item->data_values?->icon }}"></i>
                    <h3>{{ $item->lang('title') }}</h3>
                    <p>{{ $item->lang('description') }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
