@extends('admin_layout.master')
@section('title','Product Request')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Product Request</li>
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
                                <td><strong>Name</strong> : {{ $product->user->full_name }} </td>
                                <td><strong>Email</strong> : {{ $product->user->email }}</td>
                                <td><strong>Number</strong> : {{ $product->user->mobile_number }}</td>
                                <td><strong>Adddress</strong> : {{ $product->user->address }}</td>
                                <td><strong>Persoonal Assistant</strong> : {{ $product->user->assistant_name }} ( {{ $product->user->assistant_gender }} )</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Details</h3>
                    <h6 class="card-title">Product Order ID : # 800{{ $product->id }} : Personal Assistant : {{ $product->user->assistant_name }} ( {{ $product->user->assistant_gender }} ) </h6>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>SL</strong> </td>
                                <td><strong>Product Image</strong></td>
                                <td><strong>Product Name</strong></td>
                                <td><strong>Quantity</strong> </td>
                                <td><strong>Price</strong> </td>
                                <td><strong> Product Description </strong></td>
                            </tr>
                            <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="#"> <img src="{{ asset($product->product_image)  }}" alt="{{  $product->product_name }}"></a>   </td>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->product_quantity }}</td>
                                    <td>{{ $product->product_price }}</td>
                                    <td>{{ $product->description }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Delivery Details</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <td><strong>Contact No</strong></td>
                                    <td><strong>Address</strong></td>
                                    <td><strong>Delivery Status</strong></td>
                                    <td><strong>Payment Method</strong> </td>
                                    <td><strong>Payment Status</strong> </td>
                                    <td><strong>District</strong></td>
                                    <td><strong>Zip Code</strong></td>
                                </tr>
                                <tr>
                                    <td> {{ $product->contact_number }} </td>
                                    <td> {{ $product->address }} </td>
                                    <td>{{ $product->delivery_status }} </td>
                                    <td> {{ $product->payment_method }} </td>
                                    <td> {{ $product->payment_status }} </td>
                                    <td> {{ $product->district }} </td>
                                    <td> {{ $product->zip }} </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="text-right my-1">
                    {{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}
                    @if($product->delivery_status == 'approved')
                        <span class="badge badge-success">Approved</span>
                        <a href="{{ route('product.sell.done',$product->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Completed</a>
                        <a href="{{ route('product.sell.cancel',$product->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Cancel</a>
                        <a href="{{ route('product.rejected',$product->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @elseif($product->delivery_status == 'delivered')
                        <a href="#" class="btn btn-success"><i class="fas fa-check-circle"></i> Sell Completed</a>
                    @else
                        <a href="{{ route('product.approved',$product->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                        <a href="{{ route('product.rejected',$product->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @endif
                </div>
            </div>

        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection
