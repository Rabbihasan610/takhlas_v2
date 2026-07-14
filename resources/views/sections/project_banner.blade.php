@php
    $project_banner_content = getContent('project_banner.content', true)
@endphp

 <!--   PROJECT ABOUT-->
 <section class="project-about py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="project-image">
                    <img src="{{ getImage('assets/images/frontend/project_banner/' . @$project_banner_content?->data_values?->image, '363x333') }}" alt="Project About">
                </div>
            </div>
            <div class="col-12 col-md-7 col-lg-8 pt-4 mt-md-0">
                <div class="project-text">
                    <span>{{ @$project_banner_content?->lang('sub_text') }}</span>
                    <h4>{{ @$project_banner_content?->lang('title') }}</h4>
                    <p>
                        {{ @$project_banner_content?->lang('message') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--   PROJECT ABOUT END-->
