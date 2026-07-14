@extends('admin.layouts.app', ['title' => 'Services Categories'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">

           @php
                $imageFields = [
                    [
                        'path' => 'development',
                        'field' => 'image',
                    ],
                ];
           @endphp

            <x-data-table
                :datas="$developments"
                :columns="['title', 'status']"
                emptyMessage="No Recode Found"
                :imageFields='$imageFields'
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.developments.edit', $item->id), 'bi-pencil'),
                    tableAction(
                        'Status',
                        fn($item) => route('admin.developments.status', $item->id),
                        'bi-toggle-on',
                        'button'
                    ),
                    tableAction('Delete', fn($item) => route('admin.developments.destroy', $item->id), 'bi-trash', 'button'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.developments.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
