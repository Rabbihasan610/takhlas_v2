@php
    $content = getContent('home_recovery_programs.content', true);
    $items = getContent('home_recovery_programs.element', false, null, true);
@endphp

<section class="home-section recovery-programs-section">
    <div class="home-container">
        <h2>{{ @$content?->lang('title') ?: __('Recovery Programs') }}</h2>
        <div class="program-timeline">
            @foreach ($items as $item)
                <article>
                    <span>{{ @$item->data_values?->number }}</span>
                    <h3>{{ $item->lang('title') }}</h3>
                    <p>{{ $item->lang('description') }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
