@extends('admin_layout.master')
@section('title','Buyers')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    {{--<div class="col-sm-6">
                        <h1>Fixed Layout</h1>
                    </div>--}}
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            {{--                            <li class="breadcrumb-item"><a href="#">Layout</a></li>--}}
                            <li class="breadcrumb-item active">Buyers</li>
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
                    <h3 class="card-title">Buyers List</h3>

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
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                                @foreach($users as $row)
                                <tr>
                                    <td>
                                        <img height="80 px" width="80 px" src="{{ url('uploads/images/',$row->image) }}" alt="{{ $row->first_name }} {{ $row->last_name }}">
                                    </td>
                                    <td>{{ $row->first_name }} {{ $row->last_name }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td>{{ $row->occupation }}</td>
                                    <td>{{ $row->country }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('buyers.show',$row) }}" class="btn btn-info btn-sm" title="View"><i class="fa fa-eye"></i></a>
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