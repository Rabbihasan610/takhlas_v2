@php
    $content = getContent('home_why_choose.content', true);
    $items = getContent('home_why_choose.element', false, null, true);
    $image = @$content?->data_values?->image
        ? getImage('assets/images/frontend/home_why_choose/' . $content->data_values->image, '650x560')
        : asset('assets/web/images/home/why-choose-doctor.png');
@endphp

<section class="home-section why-choose-section">
    <div class="home-container why-choose-grid">
        <div class="why-choose-image"><img src="{{ $image }}" alt="{{ @$content?->lang('image_alt') ?: __('Why choose Takhlas') }}"></div>
        <div class="why-choose-content">
            <h2>{!! nl2br(e(@$content?->lang('title') ?: __('Why Choose Takhlas?'))) !!}</h2>
            <div class="why-choose-list">
                @foreach ($items as $item)
                    <div><i class="fa-solid fa-circle-check"></i><span>{{ $item->lang('title') }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>
