@php
    $content = getContent('home_appointment.content', true);
    $items = getContent('home_appointment.element', false, null, true);
    $image = @$content?->data_values?->image
        ? getImage('assets/images/frontend/home_appointment/' . $content->data_values->image, '650x650')
        : asset('assets/web/images/home/consultation-handshake.png');
@endphp

<section class="home-section appointment-section">
    <div class="home-container appointment-grid">
        <div class="appointment-image">
            <img src="{{ $image }}" alt="{{ @$content?->lang('image_alt') ?: __('Consultation appointment') }}">
            <span>{{ @$content?->lang('label') ?: __('Appointment') }}</span>
        </div>
        <div class="appointment-panel">
            <h2>{!! nl2br(e(@$content?->lang('title') ?: __('I Need a Consultation'))) !!}</h2>
            <div class="accordion-list">
                @foreach ($items as $item)
                    <button type="button" class="accordion-row">
                        <span>{{ $item->lang('title') }}</span> <i class="fa-solid fa-chevron-down"></i>
                    </button>
                @endforeach
            </div>
            <a class="primary-action" href="{{ url(@$content?->data_values?->button_url ?: '/') }}">
                {{ @$content?->lang('button_text') ?: __('Get Appointment') }}
            </a>
        </div>
    </div>
</section>
