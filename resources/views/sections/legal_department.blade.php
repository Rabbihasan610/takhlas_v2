@php
    $legal_departmentElements = getContent('legal_department.element', false, null, true);
@endphp

<section class="py-5">
    <div class="container">
        <div class="row">
             @foreach ($legal_departmentElements as $legal_departmentElement)
            <div class="col-12">
                <div class="legal">
                    <h2>{{ @$legal_departmentElement?->lang('title') }}</h2>
                    <p>{{ @$legal_departmentElement?->lang('description') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
