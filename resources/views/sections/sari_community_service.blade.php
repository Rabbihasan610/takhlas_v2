
@php
    $sari_community_service_content = getContent('sari_community_service.content', true);
    $sari_community_services = \App\Models\SariCommunity::where('status', 1)->latest()->get();
@endphp

<!--    COMMUNITY-SECTION-->
<section class="community-section py-5">
    <div class="container">
        <div class="row">
            @foreach ($sari_community_services as $sari_community_service)
            <div class="col-12 col-sm-6 col-lg-4 pb-4">
                <div class="community-box">
                    <div>
                        <img src="{{ getImage(getFilePath('sariCommunityServices') . '/' . $sari_community_service->image) }}" alt="Community">

                        <h4>{{ $sari_community_service->lang('title') }}</h4>
                        <p>
                            {{ $sari_community_service->lang('description') }}
                        </p>
                    </div>
                    <div >
                        <a href="{{ route('anyrequest', ['t' => $sari_community_service->lang('title')]) }}">@lang('Send Request')</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!--    COMMUNITY-SECTION END-->
