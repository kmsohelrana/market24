@extends('admin_layout.master')
@section('title','Suppliers')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Suppliers</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Suppliers List</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                            <i class="fas fa-minus"></i></button>
                        <button type="button" class="btn btn-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
                            <i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Occupation</th>
                                <th>Country</th>
                                <th>Status</th>
                                <th class="text-center" style="width: 140px;min-width: 140px;">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($users as $row)
                                <tr>
                                    <td><img height="80 px" width="80 px" src="{{ url('uploads/images/',$row->image) }}" alt="{{ $row->first_name }} {{ $row->last_name }}"></td>
                                    <td>{{ $row->first_name }} {{ $row->last_name }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td>{{ $row->occupation }}</td>
                                    <td>{{ $row->country }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td class="text-center">
                                        @if($row->survey_status == 'completed')
                                            <a href="{{ route('survey.show',$row) }}" class="btn btn-primary btn-sm" title="Survey Report"><i class="fa fa-link"></i> Survey Report</a>
                                        @else
                                        @endif
                                        <a href="{{ route('suppliers.show',$row) }}" class="btn btn-info btn-sm" title="View"><i class="fa fa-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection