<section class="home-section appointment-section">
    <div class="home-container appointment-grid">
        <div class="appointment-image">
            <img src="{{ asset('assets/images/frontend/meet_consulting/6805e216cfe371745216022.png') }}" alt="Consultation appointment">
            <span>Appointment</span>
        </div>
        <div class="appointment-panel">
            <h2>I Need a<br>Consultation</h2>
            <div class="accordion-list">
                @foreach (['Family Consultation', 'Marriage Consultation', 'Parenting Consultation', 'Career & Professional Consultation', 'Addiction-Related Legal Consultation', 'Rehabilitation Consultation'] as $key => $item)
                    <button type="button" class="accordion-row {{ $key == 1 ? 'active' : '' }}">
                        {{ $item }} <i class="fa-solid fa-chevron-down"></i>
                    </button>
                @endforeach
            </div>
            <a class="primary-action" href="{{ route('anyrequest') }}">Get Appointment</a>
        </div>
    </div>
</section>
</write_to_file>
</tool_call>