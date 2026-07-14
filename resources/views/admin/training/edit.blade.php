@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.training.update', @$training->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Category') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="category_id">
                            <option value="0">@lang('Select one')</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', @$training->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ __($category->title) }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title" class="form-control" required
                            value="{{ old('title', @$training->title) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title_ar" class="form-control" required
                            value="{{ old('title_ar', @$training->title_ar) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Status') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="status">
                            <option value="0">@lang('Select')</option>
                            <option value="Active" {{ old('status', @$training->type) == 'Active' ? 'selected' : '' }}>
                                @lang('Active')</option>
                            <option value="Inactive" {{ old('status', @$training->type) == 'Inactive' ? 'selected' : '' }}>
                                @lang('Inactive')</option>
                        </select>
                    </div>


                    <div class="mb-3 form-group w-25">
                        <label class="form-label">@lang('Image') <span class="text-danger fs-6">*</span></label>
                        <x-image-uploader image="{{ @$training->image }}" name="image" class="w-100" type="training" />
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
    <a href="{{ route('admin.training.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush
