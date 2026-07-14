@php
    $professional_skills = \App\Models\ProfessionalSkill::where('status', 1)->take(2)->get();
@endphp


<section class="professional-section py-5">
    <div class="container">
        <div class="section-title pb-5">
            <h4>@lang('Professional Skills')</h4>
        </div>
        @foreach ($professional_skills as $professional_skill)

        <div class="row pb-4">
            <div class="col-12 col-sm-5 col-md-4">
                <div class="pro-left d-sm-flex justify-content-end h-100">
                    <h6>{{ Carbon\Carbon::parse($professional_skill->start_date)->format('Y-m-d') }}
                        @if ($professional_skill->end_date == null)
                            - {{ __("UNTIL NOW") }}

                        @else
                            - {{ Carbon\Carbon::parse($professional_skill->end_date)->format('Y-m-d') }}
                        @endif
                    </h6>
                    <div class="vr h-100 d-none d-sm-block"></div>
                </div>
            </div>
            <div class="col-12 col-sm-7 col-md-8">
                <div class="pro-right h-100">
                   <img src="{{ getImage(getFilePath('professionalSkill') . '/' . $professional_skill->image) }}" alt="Professional">
                    <h6>
                        {{ $professional_skill->lang('title') }}
                    </h6>
                    <p>
                        {{ $professional_skill->lang('description') }}
                    </p>


                    @if ($professional_skill->roles->count() > 0)
                        @foreach ($professional_skill->roles as $item)
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-info-circle text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="mb-0">{{ $item->lang('title') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        @endforeach

        <!--<div class="pt-5 text-center">-->
        <!--    <a href="{{ route('professionalSkills') }}" class="view-more">@lang('More Skills')</a>-->
        <!--</div>-->
    </div>
</section>
