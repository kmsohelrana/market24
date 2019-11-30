@extends('admin_layout.master')
@section('title','Add Product')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Add Product</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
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
        <section class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add Product</h3>
                    <div class="card-tools">
                        <a href="{{ route('product.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <form action="{{ route('product.image',$productImage->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div>
                            <img height="200px" width="200px" src="{{ asset($productImage->image) }}">
                        </div>
{{--                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3 input-group control-group" >--}}
                            <input type="file" name="image" >

{{--                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">--}}
{{--                            {!! BootForm::submit('Submit',['class' => 'btn btn-primary']) !!}--}}
{{--                        </div>--}}
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <!-- /.content-wrapper -->
@endsection


