@extends('admin_layout.master')
@section('title','Orders')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Orders</li>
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
                                    <td><strong>Name</strong> : {{ $order->user->full_name }} </td>
                                    <td><strong>Email</strong> : {{ $order->user->email }}</td>
                                    <td><strong>Number</strong> : {{ $order->user->mobile_number }}</td>
                                    <td><strong>Adddress</strong> : {{ $order->user->address }}</td>
                                </tr>
{{--                                <tr>--}}
{{--                                    <td><strong>Address</strong> : {{ $order->address }} </td>--}}
{{--                                    <td><strong>Delivery Status</strong> : {{ $order->delivery_status }} </td>--}}
{{--                                    <td><strong>Payment method</strong> : {{ $order->payment_method }} </td>--}}
{{--                                    <td><strong>Payment Status</strong> : {{ $order->payment_status }} </td>--}}
{{--                                </tr>--}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order Details</h3>
                    <h6 class="card-title">OrderID : # 100{{ $order->id }} </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Name</strong> : {{ $order->name }} </td>
                                <td><strong>Email</strong> : {{ $order->email }}</td>
                                <td><strong>Number</strong> : {{ $order->number }}</td>
                                <td><strong>Personal Assistant</strong> : {{ $order->user->assistant_name }} ({{ $order->user->assistant_gender }})</td>
                            </tr>
                            <tr>
                                <td><strong>Address</strong> : {{ $order->address }} </td>
                                <td><strong>Delivery Status</strong> : {{ $order->delivery_status }} </td>
                                <td><strong>Payment method</strong> : {{ $order->payment_method }} </td>
                                <td><strong>Payment Status</strong> : {{ $order->payment_status }} </td>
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
                                    <td><strong>SL</strong> </td>
                                    <td><strong>Product Name</strong></td>
                                    <td><strong>Quantity</strong> </td>
                                    <td><strong>Price</strong> </td>
                                    <td><strong>Total Price</strong></td>
                                </tr>

                         @foreach($order->orderProduct as $orders)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $orders->product_name }}</td>
                                    <td>{{ $orders->quantity }}</td>
                                    <td>{{ $orders->price }} tk</td>
                                    <td>{{ $orders->total }} tk</td>
                                </tr>
                         @endforeach
                                <tr>
                                    <td colspan="2"></td>
                                    <td>{{ $order->totalQty }}</td>
                                    <td>{{ $order->subTotal }} tk</td>
                                    <td>{{ $order->grandTotal }} tk</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="text-right my-1">
                        {{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}
                        @if($order->delivery_status == 'approved')
                            <span class="badge badge-success">Approved</span>
                            <a href="{{ route('sell.done',$order->id) }}" class="btn btn-info"><i class="fas fa-check"></i>Completed</a>
                            <a href="{{ route('quality.check',$order->id) }}" class="btn btn-warning"><i class="fas fa-check"></i>Quality Check</a>
                            <a href="{{ route('dispatch.order',$order->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Order Dispatch</a>
                            <a href="{{ route('sell.cancel',$order->id) }}" class="btn btn-danger"><i class="fas fa-check"></i>Cancel</a>
                            <a href="{{ route('order.rejected',$order->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @elseif($order->delivery_status == 'quality_check')
                                <span class="badge badge-success">Approved</span>
                                <a href="{{ route('sell.done',$order->id) }}" class="btn btn-info"><i class="fas fa-check"></i>Completed</a>
                                <a href="{{ route('dispatch.order',$order->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Order Dispatch</a>
                                <a href="{{ route('sell.cancel',$order->id) }}" class="btn btn-danger"><i class="fas fa-check"></i>Cancel</a>
                                <a href="{{ route('order.rejected',$order->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @elseif($order->delivery_status == 'dispatch')
                            <span class="badge badge-success">Approved</span>
                            <a href="{{ route('sell.done',$order->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Completed</a>
                            <a href="{{ route('sell.cancel',$order->id) }}" class="btn btn-danger"><i class="fas fa-check"></i>Cancel</a>
                            <a href="{{ route('order.rejected',$order->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @elseif($order->delivery_status == 'delivered')
                                                <a href="#" class="btn btn-success"><i class="fas fa-check-circle"></i> Sell Completed</a>
                        @else
                            <a href="{{ route('order.approved',$order->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                            <a href="{{ route('order.rejected',$order->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @endif
                    </div>
                </div>
        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection
