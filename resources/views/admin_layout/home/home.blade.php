@extends('admin_layout.master')
@section('title','Home')
@section('content')
    <div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
        <section class="content mt-5">
        <div class="row">
            <div class="col-md-3 col-sm-6 col-12">
                <div class="alert alert-danger" role="alert">
                    <a href="{{ route('check') }}">

                        {{ $order }} New Order</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-12">
                <div class="alert alert-danger" role="alert">
                    <a href="{{ route('product.check') }}">{{ $product }} New Product Request</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-12">
                <div class="alert alert-danger" role="alert">
                    <a href="{{ route('service.check') }}">{{ $service }} Service Request</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12">
                <div class="alert alert-danger" role="alert">
                    <a href="{{ route('courier.check') }}">{{ $courier }} Courier Request</a>
                </div>
            </div>
        </div>
        </section>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="alert alert-danger" role="alert">
                <a href="{{ route('nego.check') }}">{{ $nego }} Negotiation Request</a>
            </div>
        </div>

{{--        <section class="content mt-5">--}}
{{--            <div class="row">--}}
{{--                <div class="col-md-3 col-sm-6 col-12">--}}
{{--                    <div class="info-box bg-gradient-danger">--}}
{{--                        <span class="info-box-icon"><i class="far fa-thumbs-up"></i></span>--}}
{{--                        <div class="info-box-content">--}}
{{--                            <span class="info-box-text">--}}
{{--                                <a href="{{ route('check') }}">{{ $order }} New Order</a>--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                        <!-- /.info-box-content -->--}}
{{--                    </div>--}}
{{--                    <!-- /.info-box -->--}}
{{--                </div>--}}
{{--                --}}
{{--            </div>--}}
{{--        </section>--}}

    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection
