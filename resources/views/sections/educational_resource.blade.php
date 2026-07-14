@php
    $educational_content = getContent('educational_resource.content', true);
    $educational_resources = getContent('educational_resource.element', false, null, true);
@endphp


<!----------- Educational Resource  section start ---------->
<section class="educational-section py-md-5">
    <div class="container mb-md-5">
        <div class="row py-5">
            <div class="col-12 col-md-6">
                <div class="educational">
                    <div class="form-check py-md-3">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1"
                            value="option1" checked>
                        <label class="form-check-label education-text" for="exampleRadios1">
                            {{ @$educational_content?->lang('title_top') }}
                        </label>
                    </div>

                    <h2 class="py-2">{{ @$educational_content?->lang('title_first') }} <a href="#">{{ @$educational_content?->lang('title_middle') }}</a> {{ @$educational_content?->lang('title_last') }}</h2>
                    <div class="educational-button">
                        <a href="#"><button class="educational-btn" style="background-color:#DDEFFF ;">
                                {{ @$educational_content?->lang('button_text') }}
                            </button></a>
                        <a href="#"><button class="btn educational-btn2">
                                {{ @$educational_content?->lang('education_button_text') }}
                            </button></a>
                    </div>

                </div>
                <div class="row py-3">
                    @foreach ($educational_resources->chunk(ceil($educational_resources->count() / 2)) as $elements)
                    <div class="col-12 col-md-6">
                        @foreach ($elements as $key => $element)
                        <div class="check-box">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked value="{{ $key }}" id="flexCheckDefault-{{ $key }}">
                                <label class="form-check-label" for="flexCheckDefault-{{ $key }}">
                                    {{ $element?->lang('title') }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
                <div class="seeall-button">
                    <a href="#"><button class="btn primary-btn">@lang('See All Resource')</button></a>
                </div>

            </div>

            <div class="col-12 col-md-6 mb-3">
                <div class="educational-img py-3">
                    <img src="{{ getImage('assets/images/frontend/educational_resource/' . @$educational_content?->data_values?->image, '500x500') }}" alt="" class="img-fluid">
                </div>
                <div class="educatonal-vidio mb-3">
                    <a href="#">@lang('Educational video series on addiction treatment.')</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!----------- Educational Resource  section End ---------->

