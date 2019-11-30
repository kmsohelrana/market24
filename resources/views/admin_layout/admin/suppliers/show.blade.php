@extends('admin_layout.master')
@section('title','Suppliers')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Suppliers</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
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
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Suppliers Details</h3>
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
                                <td><strong>Name</strong> : {{ $supplier->first_name }} {{ $supplier->last_name }}</td>
                                <td><strong>Email</strong> : {{ $supplier->email }}</td>
                                <td rowspan="2" class="text-center" width="150">
                                    <img width="150" src="{{ url('uploads/images/',$supplier->image) }}" alt="{{ $supplier->first_name }} {{ $supplier->last_name }}">
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Cell Number</strong> : {{ $supplier->cell_number }}</td>
                                <td><strong>occupation</strong> : {{ $supplier->occupation }}</td>
                            </tr>
                            <tr>
                                <td><strong>Country</strong> : {{ $supplier->country }}</td>
                                <td colspan="2"><strong>address</strong> : {{ $supplier->user_address }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-header bg-light"><strong>Company Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Company Name</strong> : {{ $supplier->company_name }}</td>
                                        <td><strong>Cell</strong> : {{ $supplier->cell }}</td>
{{--                                        <td><strong>Business Type</strong> : {{ $supplier->business_type }}</td>--}}
                                    </tr>
{{--                                    <tr>--}}
{{--                                        <td colspan="3"><strong>Commodity</strong> : {{ $supplier->commodity }}</td>--}}
{{--                                    </tr>--}}
                                    <tr>
                                        <td colspan="3"><strong>Address</strong> : {{ $supplier->company_address }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="text-right my-1">
{{--                    <a href="" class="btn btn-success"><i class="fas fa-check-circle"></i> Approved</a>--}}
{{--                    <a href="" class="btn btn-subccess"><i class="fas fa-check"></i> Approved</a>--}}
{{--                    <a href="" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>--}}

                    @if($supplier->status == 'approved')
                        <span class="badge badge-success">Approved</span>
                    @else
                        <a href="{{ route('buyer.approved',$supplier->sid) }}" class="btn btn-success"><i class="fas fa-check"></i> Approved</a>
                        <a href="{{ route('buyer.rejected',$supplier->sid) }}" class="btn btn-danger"><i class="fas fa-times"></i> Rejected</a>
                    @endif


                </div>
            </div>






        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection