@php
      $researchContent = getContent('research_section.content', true);
      $researchElements = getContent('research_section.element', false, null, true);

      $count = count($researchElements);

      $take = (int) ($count / 2) + 0; // 2.5 // 2

@endphp

<section class="research_bg py-2 py-md-5">
      <div class="container">
            <div class="row py-3 py-md-5">
                  <h1 class="text-center py-3 mb-2 py-md-5 ">{{ @$researchContent?->lang('heading') }}</h1>
                  <div class="col-12 col-md-6 order-2 order-md-1">
                        <h4>{{ @$researchContent?->lang('title') }}</h4>
                        <hr>
                        <div class="row">
                              <div class="col-12 col-md-6">
                                    @foreach($researchElements->take($take) as $researchElement)
                                    <div class="technology_content">
                                          <p class="d-flex"><span><i class="fa-solid fa-check"></i> </span></i>
                                                <span>{{ @$researchElement?->lang('title') }}</span>
                                          </p>
                                    </div>  
                                    @endforeach
                              </div>

                              <div class="col-12 col-md-6">
                                    @foreach($researchElements->skip($take) as $researchElement)
                                    <div class="technology_content">
                                          <p class="d-flex"><span><i class="fa-solid fa-check"></i> </span></i>
                                                <span>{{ @$researchElement?->lang('title') }}</span>
                                          </p>
                                    </div>  
                                    @endforeach
                              </div>
                              <a href="#"><button class="btn btn-request my-3"> @lang('Service Request') </button></a>
                        </div>
                  </div>
                  <div class="col-12 col-md-6 order-1 order-md-2">
                        <div class="research-img  py-2">
                              <img src="{{ getImage('assets/images/frontend/research_section/' . @$researchContent?->data_values?->image, '487x338') }}" class="img-fluid" alt="">
                        </div>
                  </div>
            </div>
      </div>
</section>