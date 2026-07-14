@php
    $our_goals_content = getContent('our_goal.content', true);
    $our_goals_elements = getContent('our_goal.element', false, null, true);
@endphp

<section class="goals_background py-md-5">
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                <div class="goals-card-head">
                    <h1>{{ @$our_goals_content?->lang('title') }}</h1>
                    <hr>
                </div>
            </div>
            <div class="row">
                @foreach ($our_goals_elements as $key => $our_goals_element)
                <div class="col-12 col-md-3 mb-3">
                    <div class="service-goals-card h-100">
                        <h1>{{ $key + 1 }}</h1>
                        <p>{{ @$our_goals_element?->lang('title') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
