@extends('admin_layout.master')
@section('title','Courier Request Details')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Courier Request Details</li>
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
                    <h3 class="card-title">Profile Details</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Name</strong> : {{ $courier->user->full_name }} </td>
                                <td><strong>Email</strong> : {{ $courier->user->email }}</td>
                                <td><strong>Number</strong> : {{ $courier->user->mobile_number }}</td>
                                <td><strong>Adddress</strong> : {{ $courier->user->address }}</td>
                            </tr>
                            {{--                                <tr>--}}
                            {{--                                    <td><strong>Address</strong> : {{ $courier->address }} </td>--}}
                            {{--                                    <td><strong>Delivery Status</strong> : {{ $courier->delivery_status }} </td>--}}
                            {{--                                    <td><strong>Payment method</strong> : {{ $courier->payment_method }} </td>--}}
                            {{--                                    <td><strong>Payment Status</strong> : {{ $courier->payment_status }} </td>--}}
                            {{--                                </tr>--}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Courier Details</h3>
                    <p>Personal Assistant : {{ $courier->user->assistant_name }} ({{ $courier->user->assistant_gender }})</p>
                    <h6 class="card-title">CourierID : # 220{{ $courier->id }} </h6>
                    <h6>{{ $courier->service_type }}</h6>
                </div>
                <div class="card-body">
                    <h1>Pick Up Address</h1>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>From Taken Person Name</strong> : {{ $courier->pick_name }} </td>
                                <td><strong>From Taken Person Email</strong> : {{ $courier->pick_email }}</td>
                                <td><strong>From Taken Person Address</strong> : {{ $courier->pick_address }}</td>
                                <td><strong>From Taken Person Number</strong> : {{ $courier->pick_contact }}</td>
                            </tr>
                            <tr>
                                <td><strong>From Taken Person Country</strong> : {{ $courier->pick_country }} </td>
                                <td><strong>From Taken Product Date</strong> : {{ $courier->pick_date }} </td>
                                <td><strong>Delivery Status</strong> : {{ $courier->delivery_status }} </td>
{{--                                <td><strong>Payment method</strong> : {{ $courier->payment_method }} </td>--}}
{{--                                <td><strong>Payment Status</strong> : {{ $courier->payment_status }} </td>--}}
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-body">
                    <h1>Product Drop Address</h1>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Product Drop Name</strong> : {{ $courier->drop_name }} </td>
                                <td><strong>Product Drop Email</strong> : {{ $courier->drop_email }}</td>
                                <td><strong>Product Drop Address</strong> : {{ $courier->drop_address }}</td>
                                <td><strong>Product Drop Number</strong> : {{ $courier->drop_contact }}</td>
                            </tr>
                            <tr>
                                <td><strong>Product Drop Country</strong> : {{ $courier->drop_country }} </td>
                                <td><strong>Product Drop Date</strong> : {{ $courier->drop_date }} </td>
                                <td><strong>Delivery Status</strong> : {{ $courier->delivery_status }} </td>
                                {{--                                <td><strong>Payment method</strong> : {{ $courier->payment_method }} </td>--}}
                                {{--                                <td><strong>Payment Status</strong> : {{ $courier->payment_status }} </td>--}}
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Details</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Product Name</strong></td>
                                <td><strong>details</strong> </td>
                                <td><strong>Product Image</strong> </td>
                                <td><strong>Additional Details</strong></td>
                            </tr>

                                <tr>
                                    <td>{{ $courier->product_name }}</td>
                                    <td>{{ $courier->product_details }}</td>
                                    <td><img src="{{ asset($courier->product_image)  }}" alt="{{  $courier->product_name }}"> </td>
                                    <td>{{ $courier->additional_details }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="text-right my-1">
                    {{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}

                    @if($courier->delivery_status == 'approved')
                        <span class="badge badge-success">Approved</span>
                        <a href="{{ route('courier.sell.done',$courier->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Completed</a>
                        <a href="{{ route('courier.sell.cancel',$courier->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Cancel</a>
                        <a href="{{ route('courier.rejected',$courier->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @elseif($courier->delivery_status == 'delivered')
                        <a href="#" class="btn btn-success"><i class="fas fa-check-circle"></i> Sell Completed</a>
                    @else
                        <a href="{{ route('courier.approved',$courier->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                        <a href="{{ route('courier.rejected',$courier->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @endif
                </div>
            </div>

        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection
