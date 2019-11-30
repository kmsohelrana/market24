@extends('admin_layout.master')
@section('title','About Us')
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
                            <li class="breadcrumb-item active">About Us</li>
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
                    <h3 class="card-title">About Us</h3>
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
                                <th>Title</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                                @foreach($aboutUs as $row)
                                <td>{{ $loop->iteration }}</td>
                                <td><b>{{ $row->first_title }}</b> {{ $row->last_title }}</td>
                                <td width="350">{!! $row->description !!}</td>
                                <td>
                                    <img width="120" src="{{ url('uploads/images/',$row->image_url) }}" alt="{{ $row->title }}">
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('about-us.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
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
