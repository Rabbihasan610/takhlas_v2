@php
      $developmentService = getContent('reserarch_and_development.content', true);
      $developmentElements = \App\Models\Development::active()->get();

      $routeName = request()->route()->getName();
@endphp

<section class="research_bg py-2 py-md-5">
      <div class="container">
            @if($routeName == 'home')   
            <h1 class="text-center py-3 mb-2 py-md-5">{{ @$developmentService?->lang('title') }}</h1>
            @endif
            @if(!empty($developmentElements))
            @foreach($developmentElements as $key => $development)
            <div class="row py-3 py-md-5">
                  <div class="col-12 col-md-6 {{ $loop->odd ? 'order-2' : 'order-1' }}">
                        <h4>{{ @$development?->lang('title') }}</h4>
                        <hr>
                        <div class="row">

                              @php
                                    $services = $development->services;
                              @endphp

                              @if(!empty($services))
                              @foreach($services->chunk(1) as $developmentServices)
                                    <div class="col-12 col-md-6">
                                          @foreach($developmentServices as $researchElement)
                                          <div class="technology_content">
                                                <p class="d-flex"><span><i class="fa-solid fa-check"></i> </span></i>
                                                      <span>{{ @$researchElement?->lang('title') }}</span>
                                                </p>
                                          </div>  
                                          @endforeach
                                    </div>
                              @endforeach
                              @endif
                              <a href="{{ route('service-request', $development->id) }}"><button class="btn btn-request my-3">{{__('Service Request') }}</button></a>
                        </div>
                  </div>
                  <div class="col-12 col-md-6 {{ $loop->odd ? 'order-1' : 'order-2' }}">
                        <div class="research-img float-end py-2">
                              <img src="{{ getImage(getFilePath('development') .'/' . $development->image) }}" class="img-fluid" alt="{{ @$development?->lang('title') }}">
                        </div>
                  </div>
            </div>   
            @endforeach    
            @endif
      </div>
</section>