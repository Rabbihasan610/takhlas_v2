@extends('admin.layouts.app', ['title' => 'Workshops'])
@section('panel')
    <div class="row">
        <div class="col-lg-12">

           @php
                $imageFields = [
                    [
                        'path' => 'workshop',
                        'field' => 'image',
                    ],
                ];
           @endphp

            <x-data-table
                :datas="$workshops"
                :columns="['title', 'status']"
                emptyMessage="No Recode Found"
                :imageFields='$imageFields'
                :actions="[
                    tableAction('Edit', fn($item) => route('admin.workshops.edit', $item->id), 'bi-pencil'),
                    tableAction(
                        'Status',
                        fn($item) => route('admin.workshops.status', $item->id),
                        'bi-toggle-on',
                        'button'
                    ),
                    tableAction('Delete', fn($item) => route('admin.workshops.destroy', $item->id), 'bi-trash', 'button'),
                ]"
            />
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.workshops.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
