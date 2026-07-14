@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.educations.' . (@$education->id ? 'update' : 'store'), @$education->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="row">

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Category') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="category_id">
                            <option value="0">@lang('Select one')</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', @$education->category_id) == $category->id ? 'selected' : '' }}>{{ __($category->title) }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title" class="form-control" required
                            value="{{ old('title', @$education->title) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title_ar" class="form-control" required
                            value="{{ old('title_ar', @$education->title_ar) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Type') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="type" id="type">
                            <option value="0">@lang('Select one')</option>
                            @foreach (\App\Constants\Page::getLinkType() as $key => $type)
                             <option value="{{ $key }}" {{ old('type', @$education->type) == $key ? 'selected' : '' }}>{{ __($type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Link') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="link" id="link" class="form-control"
                            value="{{ old('link', @$education->link) }}">
                    </div>


                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Description') <span class="text-danger fs-6">*</span></label>
                        <textarea class="form-control" name="description" rows="5" required>{{ old('description', @$education->description) }}</textarea>
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Description') Ar <span class="text-danger fs-6">*</span></label>
                        <textarea class="form-control" name="description_ar" rows="5" required>{{ old('description_ar', @$education->description_ar) }}</textarea>
                    </div>


                    <div class="mb-3 form-group w-25">
                        <label class="form-label">@lang('Image') <span class="text-danger fs-6">*</span></label>
                        <x-image-uploader image="{{ @$education->image }}" name="image" class="w-100" type="education"/>
                    </div>

                    <div class="mb-3 form-group">
                        <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.educations.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush



@push('script')
<script>
    $(document).ready(function() {
        $('#type').on('change', function() {
            if ($(this).val() == 'file') {
                $('#link').attr('type', 'file');
                $("#link").val('');
                $('#link').attr('accept', 'application/pdf');
            } else {
                $('#link').attr('type', 'text');
                $("#link").val('');
            }
        });
    });
</script>
@endpush
