@extends('admin.layouts.app', ['title' => 'Request Submit'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$requestsubmits"
                :columns="['name','company_name','scope_of_work','company_address', 'mobile', 'email','status']"
                imageField= [];
                :actions="[
                    tableAction('Show', fn($item) => route('admin.submitrequest.show', $item->id), 'bi-eye'),
                    tableAction('Delete', fn($item) => route('admin.submitrequest.destroy', $item->id), 'bi-trash'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
    </div>
@endpush
