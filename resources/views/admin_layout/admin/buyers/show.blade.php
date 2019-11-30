@extends('admin_layout.master')
@section('title','Buyers')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Buyers</li>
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
                    <h3 class="card-title">Buyer Details</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                            <i class="fas fa-minus"></i></button>
                        <button type="button" class="btn btn-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
                            <i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td><strong>Name</strong> : {{ $buyer->first_name }} {{ $buyer->last_name }}</td>
                                <td><strong>Email</strong> : {{ $buyer->email }}</td>
                                <td rowspan="2" width="150"><img width="150" src="{{ url('uploads/images/',$buyer->image) }}" alt="{{ $buyer->first_name }} {{ $buyer->last_name }}"></td>
                            </tr>
                            <tr>
                                <td><strong>Cell Number</strong> : {{ $buyer->cell_number }}</td>
                                <td><strong>occupation</strong> : {{ $buyer->occupation }}</td>
                            </tr>
                            <tr>
                                <td><strong>Country</strong> : {{ $buyer->country }}</td>
                                <td colspan="2"><strong>address</strong> : {{ $buyer->user_address }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="text-right my-1">
{{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}

                   @if($buyer->status == 'approved')
                        <span class="badge badge-success">Approved</span>
                    @else
                        <a href="{{ route('buyer.approved',$buyer->id) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                        <a href="{{ route('buyer.rejected',$buyer->id) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @endif

                </div>
            </div>
        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection