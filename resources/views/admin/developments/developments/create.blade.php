@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.developments.' . (@$development->id ? 'update' : 'store'), @$development->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">

                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Category') <span class="text-danger fs-6">*</span></label>
                            <select name="development_category_id" class="form-control form-select">
                                <option value="">@lang('Select One')</option>
                                @foreach ($categories as $category)
                                    <option {{ old('development_category_id', @$development->development_category_id) == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Title') <span class="text-danger fs-6">*</span></label>
                            <input type="text" name="title" class="form-control" required
                                value="{{ old('title', @$development->title) }}">
                        </div>

                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Title Ar') <span class="text-danger fs-6">*</span></label>
                            <input type="text" name="title_ar" class="form-control" required
                                value="{{ old('title_ar', @$development->title_ar) }}">
                        </div>

                        <div class="mb-3 form-group w-50">
                            <label class="form-label">@lang('Image') <span class="text-danger fs-6">*</span></label>
                            <x-image-uploader image="{{ @$development->image }}" name="image" class="w-100" type="development"/>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="mb-3 form-group">
                            <x-forms.item-inputs :items="@$development->items" name="items" />
                        </div>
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
    <a href="{{ route('admin.developments.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush


