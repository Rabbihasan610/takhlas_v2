@extends('admin.layouts.app', ['title' => 'Services Categories'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$categories"
                :columns="['title', 'status']"
                emptyMessage="No Recode Found"
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.development-categories.edit', $item->id), 'bi-pencil'),
                    tableAction('Delete', fn($item) => route('admin.development-categories.destroy', $item->id), 'bi-trash', 'button'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.development-categories.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
