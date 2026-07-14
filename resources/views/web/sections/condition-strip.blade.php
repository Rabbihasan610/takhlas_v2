<section class="home-section condition-strip">
    <div class="home-container text-center">
        <h2>Popular Condition</h2>
        <div class="condition-pills">
            @foreach ($conditions as $condition)
                <a href="#conditions">{{ $condition }}</a>
            @endforeach
        </div>
        <a class="see-all-link" href="#conditions">See All</a>
    </div>
</section>