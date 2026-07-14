@extends('admin.layouts.app', ['title' => __('Edit Service')])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.services.update', $service->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-8">

                        <x-forms.textarea label="Title" name="title" :value="$service->title" />

                        <x-forms.textarea label="Title (Arabic)" name="title_ar" :value="$service->title_ar" />

                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Slug')</label>
                            <input type="text" name="slug" class="form-control" value="{{ $service->slug }}">
                        </div>


                        <div class="mb-3 form-group ">
                            <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group w-50">
                            <label class="form-label">@lang('Icon')</label>
                            <x-image-uploader image="{{ $service->icon }}" name="icon" class="w-100" type="service" />
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.services.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush


@push('script')
    <script>
        $("textarea[name=title]").on('keyup', function() {
            let name = $(this).val();
            var slug = slugify(name);
            $("input[name=slug]").val(slug)
        })

        function slugify(text) {
            return text.toString().toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');
        }
    </script>
@endpush
