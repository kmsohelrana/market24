@extends('admin_layout.master')
@section('title','Service')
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
                            <li class="breadcrumb-item active">Service</li>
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
                    <h3 class="card-title">Service List</h3>

                    <div class="card-tools">
                        <a href="{{ route('service.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Sl</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img  src="{{asset($row->image_url) }}" width="125" height="125" alt="{{ $row->name }}">
                                        </td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->serviceCategory->name }}</td>
                                        <td>
                                            @if($row->active == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else($row->active == 0)
                                                <span class="badge badge-warning">In Active</span>
                                            @endif
                                        </td>
                                        <td class="text-center">

                                            <form action="{{ route('service.destroy',$row) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                @if($row->active == 1)
                                                    <a href="{{ route('service.in_active',$row) }}" class="btn btn-success btn-sm" title="in active"><i class="fas fa-thumbs-down"></i></a>
                                                @else
                                                    <a href="{{ route('service.active',$row) }}" class="btn btn-primary btn-sm" title="active"><i class="fas fa-thumbs-up"></i></a>
                                                @endif

                                                <a href="{{ route('service.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>

                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are You Sure Permanently Remove This Record?')"><i class="fa fa-trash"></i></button>
                                            </form>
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
