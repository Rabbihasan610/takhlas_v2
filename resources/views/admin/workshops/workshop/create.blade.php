@extends('admin.layouts.app', ['title' => @$title])
@section('panel')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.workshops.' . (@$workshop->id ? 'update' : 'store'), @$workshop->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Title') <span class="text-danger fs-6">*</span></label>
                            <input type="text" name="title" class="form-control" required
                                value="{{ old('title', @$workshop->title) }}">
                        </div>

                        <div class="mb-3 form-group">
                            <label class="form-label">@lang('Title Ar') <span class="text-danger fs-6">*</span></label>
                            <input type="text" name="title_ar" class="form-control" required
                                value="{{ old('title_ar', @$workshop->title_ar) }}">
                        </div>

                        <div class="mb-3 form-group w-50">
                            <label class="form-label">@lang('Image') <span class="text-danger fs-6">*</span></label>
                            <x-image-uploader image="{{ @$workshop->image }}" name="image" class="w-100" type="workshop"/>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="mb-3 form-group">
                            <x-forms.item-inputs :items="@$workshop->items" name="items" />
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
    <a href="{{ route('admin.workshops.index') }}" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        @lang('Back')</a>
@endpush


