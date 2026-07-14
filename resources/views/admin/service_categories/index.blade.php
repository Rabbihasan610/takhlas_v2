@extends('admin.layouts.app', ['title' => 'Services Categories'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$service_categories"
                :columns="['title', 'status']"
                emptyMessage="No Recode Found"
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.service_categories.edit', $item->id), 'bi-pencil'),
                    tableAction('Delete', fn($item) => route('admin.service_categories.destroy', $item->id), 'bi-trash'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.service_categories.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
