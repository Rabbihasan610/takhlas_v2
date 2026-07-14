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
                                <th>Name</th>
                                <td>{{ $contactMessage->name }}</td>
                            </tr>
                            <tr>
                                <th>Company Name</th>
                                <td>{{ $contactMessage->company_name }}</td>
                            </tr>
                            <tr>
                                <th>Company Scope of Work</th>
                                <td>{{ $contactMessage->scope_of_work }}</td>
                            </tr>
                            <tr>
                                <th>Company Headquarter Address</th>
                                <td>{{ $contactMessage->company_address }}</td>
                            </tr>
                            <tr>
                                <th>Mobile</th>
                                <td>{{ $contactMessage->mobile }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $contactMessage->email }}</td>
                            </tr>
                            <tr>
                                <th>Required Research, Development and Innovation Field</th>
                                <td>{{ $contactMessage->development->title }}</td>
                            </tr>
                        
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($contactMessage->status ==  "Pending")
                                        <span class="btn btn-warning">Pending</span>
                                    @else
                                        <span class="btn btn-danger">Inactive</span>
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
                            <tr>
                                <th>Action</th>
                                <td>
                                    <a href="{{ route('admin.submitrequest.index') }}" class="btn btn-primary">Back to List</a>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
