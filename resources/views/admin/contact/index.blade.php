@extends('admin.layouts.app', ['title' => 'Contact Us'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <x-data-table
                :datas="$contacts"
                :columns="['name', 'email', 'phone', 'country', 'status']"
                imageField= [];
                :actions="[
                    tableAction('View', fn($item) => route('admin.contacts.show', $item->id), 'bi-eye'),
                    tableAction('Delete', fn($item) => route('admin.contacts.destroy', $item->id), 'bi-trash'),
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
