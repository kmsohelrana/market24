@extends('admin_layout.master')
@section('title','Add Category')
@section('style')
{{--    <link rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/samples/css/samples.css">--}}
{{--    <link rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css">--}}
@endsection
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
                            <li class="breadcrumb-item active">Add Category</li>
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

    <!-- Main content -->
        <section class="content">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add Category</h3>

                    <div class="card-tools">
                        <a href="{{ route('category.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <form action="{{ route('category.store') }}" method="post" role="form">
                    <div class="card-body">
                        <!-- text input -->
                        @csrf
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <div class="form-group">
                                <label >Category Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter Category Name ">
                                <span class="text-danger">{{ $errors->has('name') ? $errors->first('name') : ''  }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <div class="form-group">
                                <label >Short Code</label>
                                <input type="text" name="short_code" class="form-control" placeholder="Enter Short Code ">
                                <span class="text-danger">{{ $errors->has('short_code') ? $errors->first('short_code') : ''  }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <div class="form-group">
                                <label for="editor">Details</label>
                                <textarea name="details" id="editor" class="form-control" rows="3" placeholder="Enter ..."></textarea>
                                <span class="text-danger">{{ $errors->has('details') ? $errors->first('details') : ''  }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection

@section('script')

    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/ckeditor.js"></script>
    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/samples/js/sample.js"></script>

    <script>
        initSample();
    </script>
@endsection