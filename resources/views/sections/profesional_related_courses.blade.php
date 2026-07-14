@php
    $profesional_related_courses = getContent('profesional_related_courses.content', true);
    $profesional_related_courses_elements = getContent('profesional_related_courses.element', false, null, true);
    $chunks = $profesional_related_courses_elements->chunk(ceil($profesional_related_courses_elements->count() / 2));
@endphp


<section class="course-section py-5">
    <div class="container">
        <div class="course-title">
            <h5>{{ @$profesional_related_courses?->lang('title') }}</h5>
        </div>

        @if ($profesional_related_courses_elements->count() > 1)
        <div class="row">
            <div class="col-12 col-md-6">
                <ul>
                    @foreach ($chunks[0] as $element)
                        <li>
                            <span></span>
                            {{ $element?->lang('title') }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-12 col-md-6">
                <ul>
                    @foreach ($chunks[1] as $element)
                        <li>
                            <span></span>
                            {{ $element?->lang('title') }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    </div>
</section>
