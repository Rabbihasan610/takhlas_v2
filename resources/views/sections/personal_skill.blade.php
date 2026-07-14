@php
    $personal_skills = \App\Models\PersonalSkill::where('status', 1)->take(4)->get();
@endphp

<section class="personal-section py-5">
    <div class="container">
        <div class="section-title pb-5">
            <h4>@lang('Personal skills')</h4>
        </div>
        <div class="row">
            @foreach ($personal_skills as $personal_skill)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 pb-4">
                <div class="personal-box h-100">
                    <span></span>
                    <p>
                        {{ $personal_skill?->lang('title') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
