@extends('admin_layout.master')
@section('title',' Order List')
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
                            <li class="breadcrumb-item active">Order List</li>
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
                    <h3 class="card-title">Order List</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>SL</th>
                                <th>OrderId</th>
                                <th>Order Date</th>
                                <th>Order Name</th>
                                <th>Mobile No</th>
                                <th>Order amount</th>
                                <th>Delivery Status</th>
                                <th>Payment Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->created_at->format('d-m-y') }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->number }}</td>
                                    <td>{{ $row->grandTotal }}</td>
                                    <td>{{ $row->delivery_status }}</td>
                                    <td>{{ $row->payment_status }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('orders.destroy',$row) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <a href="{{ route('orders.show',$row) }}" class="btn btn-success btn-sm" title="show"><i class="fa fa-eye"></i></a>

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
