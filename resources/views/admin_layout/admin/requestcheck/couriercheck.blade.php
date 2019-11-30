@extends('admin_layout.master')
@section('title','Courier List')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Pending Courier List</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Pending Courier List</li>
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
                        @forelse ($courier as $order)
                            <div class="card">
                                <div class="card-header">
                                    <h6>Courier Id : #770{{ $order->id }}</h6>
                                    <h6>Personal Assistant : {{ $order->user->assistant_name }} : Gender : {{ $order->user->assistant_gender }}</h6>
                                    <h5 class="m-0">Service Type {{ $order->service_type }} : Date : ( {{ $order->created_at->format('d-m-Y') }})</h5>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">Name :{{ $order->user->name }} Mobile: ( {{ $order->user->mobile_number }})</h6>
                                    <p class="card-text">Address:{{$order->user->address }}</p>
                                    <a href="{{ route('orders.show',$order) }}" class="btn btn-primary">View</a>
                                </div>
                            </div>
                        @empty

                            <div class="card">
                                <div class="card-header">
                                    <h3>No Courier Request Have Found</h3>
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
