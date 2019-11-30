@extends('admin_layout.master')
@section('title','Testimonial')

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
                            <li class="breadcrumb-item active">Testimonial</li>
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
                    <h3 class="card-title">Testimonial List</h3>

                    <div class="card-tools">
                        <a href="{{ route('testimonial.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th class="text-center" style="width: 90px;min-width: 90px">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                                @foreach($testimonials as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>
                                            <img width="180" src="{{ url('uploads/images/',$row->image_url) }}" alt="{{ $row->title }}">
                                        </td>
                                        <td>{!! $row->message !!}</td>
                                        <td>
                                            @if($row->status == 'active')
                                                <span class="badge badge-success">{{ title_case($row->status) }}</span>
                                            @else($row->status == 'in active')
                                                <span class="badge badge-warning">{{ title_case($row->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">

                                            <form action="{{ route('testimonial.destroy',$row) }}" method="post">
                                                @method('DELETE')
                                                @csrf

                                                @if($row->status == 'active')
                                                    <a href="{{ route('testimonial.in_active',$row) }}" class="btn btn-success btn-sm" title="in active"><i class="fas fa-thumbs-down"></i></a>
                                                @else
                                                    <a href="{{ route('testimonial.active',$row) }}" class="btn btn-primary btn-sm" title="active"><i class="fas fa-thumbs-up"></i></a>
                                                @endif

                                                <a href="{{ route('testimonial.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>

                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are You Sure Permanently Remove This Record?')"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                </tbody>
                            @endforeach

                        </table>
                    </div>
                </div>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection