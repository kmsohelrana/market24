@extends('admin_layout.master')
@section('title','Address')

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
                            <li class="breadcrumb-item active">Address</li>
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
                    <h3 class="card-title">Address</h3>

                    {{--<div class="card-tools">
                        <a href="{{ route('about-us.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>--}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Sl</th>
                                <th>Address</th>
                                <th>Cell</th>
                                <th>Email</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($address as $row)
                                <td>{{ $loop->iteration }}</td>
                                <td>{!! $row->address  !!}</td>
                                <td>{{ $row->cell }}</td>
                                <td>{{ $row->email }}</td>

                                <td class="text-center">

                                    <a href="{{ route('address.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>

                                </td>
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