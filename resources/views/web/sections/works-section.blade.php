<section class="home-section works-section">
    <div class="home-container text-center">
        <h2>How Takhlas Works</h2>
        <p class="section-subtitle">Our streamlined process ensures you get the support you need, when you need it.</p>
        <div class="works-grid">
            @foreach ($steps as $step)
                <article>
                    <i class="{{ $step['icon'] }}"></i>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>