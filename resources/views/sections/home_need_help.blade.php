@php
    $content = getContent('home_need_help.content', true);
    $items = getContent('home_need_help.element', false, null, true);
@endphp

<section class="home-section need-help-section">
    <div class="home-container">
        <div class="need-help-heading">
            <h2>{{ @$content?->lang('title') ?: __('I need help with') }}</h2>
            @if (@$content?->data_values?->button_url)
                <a href="{{ url($content->data_values->button_url) }}">{{ @$content?->lang('button_text') ?: __('See All') }}</a>
            @endif
        </div>
        <div class="need-help-grid">
            @foreach ($items as $item)
                <article class="need-help-card">
                    <h3><i class="{{ @$item->data_values?->icon ?: 'fa-solid fa-file-medical' }}"></i> {{ $item->lang('title') }}</h3>
                    <ul>
                        @foreach (preg_split('/\r\n|\r|\n/', $item->lang('items') ?: '') as $line)
                            @if (trim($line)) <li>{{ trim($line) }}</li> @endif
                        @endforeach
                    </ul>
                    <a href="{{ url(@$item->data_values?->url ?: '/') }}">
                        {{ app()->getLocale() === 'ar' ? 'استكشف' : __('Explore') }} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
