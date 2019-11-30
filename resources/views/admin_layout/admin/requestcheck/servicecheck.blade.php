@extends('admin_layout.master')
@section('title','Product Check')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Pending Product List</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Pending Product List</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- /.col-md-6 -->
                    <div class="col-lg-10">
                        @forelse ($products as $order)
                            <div class="card">
                                <div class="card-header">
                                    <h6>Order Id : #11600{{ $order->id }}</h6>
                                    <h6>Personal Assistant : {{ $order->user->assistant_name }} : Gender : {{ $order->user->assistant_gender }}</h6>
                                    <h5 class="m-0"> {{ $order->product_name }} : Date : ( {{ $order->created_at->format('d-m-Y') }})</h5>
                                    <h5 class="m-0"> <img src="{{ asset($order->product_image) }}"></h5>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">Name :{{ $order->user->full_name }} Mobile:  {{ $order->contact_number }}</h6>
                                    <p class="card-text">Address:{{ $order->address }}</p>
                                    <a href="{{ route('product-request.show',$order) }}" class="btn btn-primary">View</a>
                                </div>
                            </div>
                        @empty

                            <div class="card">
                                <div class="card-header">
                                    <h3>No Product Have Found</h3>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <!-- /.col-md-6 -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content -->
    </div>
@endsection
