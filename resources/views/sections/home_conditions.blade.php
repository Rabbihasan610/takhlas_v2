@php
    $content = getContent('home_conditions.content', true);
    $items = getContent('home_conditions.element', false, null, true);
@endphp

<section class="home-section condition-strip" id="conditions">
    <div class="home-container text-center">
        <h2>{{ @$content?->lang('title') ?: __('Popular Condition') }}</h2>
        <div class="condition-pills">
            @foreach ($items as $item)
                <a href="{{ url(@$item->data_values?->url ?: '#conditions') }}">{{ $item->lang('title') }}</a>
            @endforeach
        </div>
        <a class="see-all-link" href="{{ url(@$content?->data_values?->button_url ?: '#conditions') }}">
            {{ @$content?->lang('button_text') ?: __('See All') }}
        </a>
    </div>
</section>
