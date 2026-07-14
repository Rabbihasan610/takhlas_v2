@extends('admin.layouts.app', ['title' => 'Education Categories'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$categories"
                :columns="['title', 'type', 'status']"
                emptyMessage="No Recode Found"
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.education-categories.edit', $item->id), 'bi-pencil'),
                    tableAction('Status', fn($item) => route('admin.education-categories.status', $item->id), 'bi-toggle-on', 'button'),
                    tableAction('Delete', fn($item) => route('admin.education-categories.destroy', $item->id), 'bi-trash', 'button'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.education-categories.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
