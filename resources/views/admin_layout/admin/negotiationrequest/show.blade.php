@extends('admin_layout.master')
@section('title','Negotiation Details')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Negotiation Details</li>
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
                                <td><strong>Name</strong> : {{ $negotiations->user->full_name }} </td>
                                <td><strong>Number</strong> : {{ $negotiations->user->mobile_number }}</td>
                                <td><strong>Email</strong> : {{ $negotiations->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Address</strong> : {{ $negotiations->user->address }} </td>
                                <td><strong>Delivery Status</strong> : {{ $negotiations->delivery_status }} </td>
                                <td><strong>Personal  Assistant</strong> : {{ $negotiations->user->assistant_name }} ( {{ $negotiations->user->assistant_gender }} ) </td>
{{--                                <td><strong>Payment Status</strong> : {{ $negotiations->payment_status }} </td>--}}
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Negotiation Details  ({{ $negotiations->created_at }})  </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Negotiation Topices</strong></td>
                                <td>{{ $negotiations->negotiate_topices }}</td>
                            </tr>

                            <tr>
                                <td><strong>Negotiation Details</strong></td>
                                <td>{{ $negotiations->negotiate_details }}</td>

                            </tr>

                            <tr>
                                <td><strong>Negotiation Date</strong></td>
                                <td>{{ $negotiations->negotiate_date->format('d-m-Y') }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="text-right my-1">
                        {{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}

                        @if($negotiations->delivery_status == 'approved')
                            <span class="badge badge-success">Approved</span>
                            <a href="{{ route('nego.sell.done',$negotiations->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Completed</a>
                            <a href="{{ route('nego.sell.cancel',$negotiations->id) }}" class="btn btn-success"><i class="fas fa-check"></i>Cancel</a>
                            <a href="{{ route('nego.rejected',$negotiations->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @elseif($negotiations->delivery_status == 'delivered')
                            <a href="#" class="btn btn-success"><i class="fas fa-check-circle"></i>Sell Completed</a>
                        @else
                            <a href="{{ route('nego.approved',$negotiations->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                            <a href="{{ route('nego.rejected',$negotiations->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                        @endif
                    </div>
                </div>

        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection
