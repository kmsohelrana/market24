@extends('admin_layout.master')
@section('title','Service Details')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Service Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main content -->
        <section class="content">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('alert'))
                <div class="alert alert-alert" role="alert">
                    {{ session('alert') }}
                </div>
            @endif
        <!-- Default box -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">User Details</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Name</strong> : {{ $services->user->full_name }} </td>
                                <td><strong>Number</strong> : {{ $services->user->mobile_number }}</td>
                                <td><strong>Email</strong> : {{ $services->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Address</strong> : {{ $services->user->address }} </td>
                                <td><strong>Assitant</strong> : {{ $services->user->assistant_name }} ( {{ $services->user->assistant_gender }} ) </td>
                                <td><strong>Delivery Status</strong> : {{ $services->delivery_status }} </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Service Details</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Service Name</strong></td>
                                <td><strong>Service Mobile</strong> </td>
                                <td><strong>Service Category</strong></td>
                                <td><strong>Budget</strong> </td>
                                <td><strong>Address</strong></td>
                                <td><strong>Date</strong></td>
                            </tr>
                            <tr>
                                <td>{{ $services->service->name }}</td>
                                <td>{{ $services->mobile_number }}</td>
                                <td>{{ $services->serviceCategory->name }}</td>
                                <td>{{ $services->budget }}</td>
                                <td>{{ $services->address }}</td>
                                <td>{!! $services->date !!} </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="text-right my-1">
                        {{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}

                        @if($services->delivery_status == 'approved')
                            <span class="badge badge-success">Approved</span>
                            <a href="{{ route('service.sell.done',$services->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Completed</a>
                            <a href="{{ route('service.sell.cancel',$services->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Cancel</a>
                            <a href="{{ route('service.rejected',$services->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @elseif($services->delivery_status == 'delivered')
                            <a href="#" class="btn btn-success"><i class="fas fa-check-circle"></i> Sell Completed</a>
                        @else
                            <a href="{{ route('service.approved',$services->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                            <a href="{{ route('service.rejected',$services->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @endif
                    </div>
                </div>

        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection
