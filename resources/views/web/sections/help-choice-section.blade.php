<section class="home-section help-choice-section">
    <div class="home-container">
        <div class="section-head with-ruler">
            <div>
                <span class="vertical-label">Services</span>
                <h2>What Would You Like<br>Help With?</h2>
            </div>
            <div class="section-arrows" aria-hidden="true">
                <span>Prev</span>
                <button type="button"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>

        <div class="help-card-grid">
            @foreach ($helpCards as $card)
                <article class="help-card tone-{{ $card['tone'] }}">
                    <div class="help-icon"><i class="{{ $card['icon'] }}"></i></div>
                    <h3>{{ $card['title'] }}</h3>
                    <p>{{ $card['text'] }}</p>
                    <a href="{{ route('anyrequest') }}">Explore <i class="fa-solid fa-arrow-right"></i></a>
                </article>
            @endforeach
        </div>
    </div>
</section>
</write_to_file>
</tool_call>