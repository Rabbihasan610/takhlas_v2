<!--    INITIATIVES SECTION-->


@php
    $project_initiative = getContent('project_initiative.content', true);
    $project_initiative_elements = getContent('project_initiative.element', false, null, true);
@endphp

<section class="py-5 initiative-section">
    <div class="container">
        <div class="pb-3 section-title no-after pb-md-5">
            <h4>
                {{ @$project_initiative?->lang('title') }}
            </h4>
        </div>

        @if (!empty($project_initiative_elements))

        @if($project_initiative_elements->count() > 6 && $is_show == true)
        <div class="pb-4 view-all-row">
            <a href="{{ url('/project-initiatives') }}">@lang('View All')</a>
        </div>
        @endif

        <div class="row">
            @foreach ($project_initiative_elements as $project_initiative_element)
            <div class="pb-4 col-12 col-sm-6 col-lg-4">
                <div class="flex-wrap community-box d-flex align-content-between">
                    <div class="w-100">
                        <img src="{{ getImage('assets/images/frontend/project_initiative/' . @$project_initiative_element?->data_values?->image, '416x253') }}"
                            alt=" {{ @$project_initiative_element?->lang('title') }}">
                        <h4>
                            {{ @$project_initiative_element?->lang('title') }}
                        </h4>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

