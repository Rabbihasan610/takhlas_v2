@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.doctor.store', @$doctor->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Category') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="category_id">
                            <option value="0">@lang('Select one')</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', @$doctor->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ __($category->title) }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Name') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            value="{{ old('name', @$doctor->name) }}">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Name Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="name_ar" class="form-control" required
                            value="{{ old('name_ar', @$doctor->name_ar) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Designation') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="designation" class="form-control" required
                            value="{{ old('designation', @$doctor->designation) }}">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Designation Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="designation_ar" class="form-control" required
                            value="{{ old('designation_ar', @$doctor->designation_ar) }}">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Education') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="education" class="form-control" required
                            value="{{ old('education', @$doctor->education) }}">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Education Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="education_ar" class="form-control" required
                            value="{{ old('education_ar', @$doctor->education_ar) }}">
                    </div>
                    <div class="mb-3 form-group w-25">
                        <label class="form-label">@lang('Image') <span class="text-danger fs-6">*</span></label>
                        <x-image-uploader image="{{ @$doctor->image }}" name="image" class="w-100" type="doctor" />
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Status') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="status">
                            <option value="0">@lang('Select')</option>
                            <option value="Active" {{ old('status', @$doctor->type) == 'Active' ? 'selected' : '' }}>
                                @lang('Active')</option>
                            <option value="Inactive" {{ old('status', @$doctor->type) == 'Inactive' ? 'selected' : '' }}>
                                @lang('Inactive')</option>
                        </select>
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
    <a href="{{ route('admin.doctor.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush
