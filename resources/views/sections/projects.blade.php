@php

    $project_content = getContent('projects.content', true);

    $projects = \App\Models\Project::where('status', 1)
        ->where('is_project', 1)
        ->orderBy('order_id', 'asc')
        ->latest()
        ->get();
@endphp

 <section class="project-section py-5">
    <div class="container">
        <div class="row">
            @foreach ($projects as $item)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 pb-4">
                <div class="project-box h-100">
                    <img src="{{getImage(getFilePath('projects') . '/'. getFileName($item->image))}}" alt="Project">
                    <p>
                        @if ($locale == 'en')
                            {{$item->title}}
                        @elseif($locale == 'ar')
                            {{$item->title_ar}}
                        @endif
                    </p>
                    <a href="{{ $item->link ?? '#' }}" target="_blank"> @lang('See Project')</a>
                </div>
            </div>
            @endforeach

        </div>
        
    {{--    <div class="d-flex justify-content-center">
            <a href="{{ route('our.contributions') }}" class="btn btn-primary">{{ __('Our Contributes') }}</a>
        </div>  --}}
    </div>
</section>
<!--    PROJECT SECTIONE END-->
