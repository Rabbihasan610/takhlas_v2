@extends('admin.layouts.app', ['title' => 'Training Categories'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$training_categories"
                :columns="['title', 'title_ar', 'status']"
                emptyMessage="No Recode Found"
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.training_category.edit', $item->id), 'bi-pencil'),
                    tableAction('Status', fn($item) => route('admin.training_category.status', $item->id), 'bi-toggle-on', 'button'),
                    tableAction('Delete', fn($item) => route('admin.training_category.destroy', $item->id), 'bi-trash', 'button'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal/>
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.training_category.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush

