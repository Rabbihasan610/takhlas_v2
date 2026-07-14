@php
    $page_topContent = getContent('workshop_page_top.content', true);
@endphp

<section class="aboutus_background"
    style="background: url('{{ getImage('assets/images/frontend/workshop_page_top/' . @$page_topContent?->data_values?->image, '1920x300') }}') no-repeat center center/cover">
    <div class="container">
        <div class="row py-5">
            <div class="col-12 col-md-10">
                <div class="abou-hero">
                    <h1> {{ @$page_topContent?->lang('title') }}</h1>
                    <p> @lang('Home') / {{ @$page_topContent?->lang('title') }}</p>
                </div>
            </div>

        </div>
    </div>
</section>




