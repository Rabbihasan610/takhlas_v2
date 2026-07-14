@extends('admin.layouts.app', ['title' => 'Event List'])
@section('panel')
    <div class="card">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Title</th>
                            <th>Title Ar</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img class="w-25" src="{{ getImage(getFilePath('event') . '/' . $item->image) }}"
                                        alt="">
                                </td>
                                <td>{{ $item->category?->title ?? 'N/A' }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->title_ar }} </td>
                                <td>{{ $item->status }}</td>
                                <td class="d-flex gap-3">
                                    <a href="{{ route('admin.event.edit', $item->id) }}" class="btn btn-primary">Edit</a>
                                    <a href="javascript:void(0)" data-question="Are you sure to delete this?"
                                        data-action="{{ route('admin.event.status', $item->id) }}"
                                        class="btn btn-success confirmationBtn">Status</a>
                                    <a href="javascript:void(0)" data-question="Are you sure to delete this?"
                                        data-action="{{ route('admin.event.destroy', $item->id) }}"
                                        class="btn btn-danger confirmationBtn">Delete</a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <div class="flex-wrap gap-3 d-flex">
        <x-search-form placeholder="Search" />
        <a href="{{ route('admin.event.create') }}" class="btn btn-primary"> <i
                class="bi bi-plus-lg pe-2"></i>@lang('Add New')</a>
    </div>
@endpush
