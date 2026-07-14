@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
           
             <form action="{{ route('admin.training_category.update', ['id' => $training_category->id]) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title" class="form-control" required
                            value="{{ old('title', @$training_category->title) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Title Ar') <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="title_ar" class="form-control" required
                            value="{{ old('title_ar', @$training_category->title_ar) }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label">@lang('Status') <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="status">
                            <option value="0">@lang('Select')</option>
                            <option value="Active"
                                {{ old('status', @$training_category->type) == 'Active' ? 'selected' : '' }}>@lang('Active')
                            </option>
                            <option value="Inactive"
                                {{ old('status', @$training_category->type) == 'Inactive' ? 'selected' : '' }}>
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
    <a href="{{ route('admin.training_category.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush
