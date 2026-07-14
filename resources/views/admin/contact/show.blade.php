@extends('admin.layouts.app', ['title' => 'Contact Message'])

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <td>{{ $contactMessage->id }}</td>
                            </tr>
                            <tr>
                                <th>Title</th>
                                <td>{{ $contactMessage->title }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $contactMessage->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $contactMessage->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $contactMessage->phone }}</td>
                            </tr>
                            <tr>
                                <th>Job Title</th>
                                <td>{{ $contactMessage->jobtitle }}</td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td>{{ $contactMessage->message }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($contactMessage->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $contactMessage->created_at }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $contactMessage->updated_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
