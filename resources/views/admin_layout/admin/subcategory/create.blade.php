@extends('admin_layout.master')
@section('title','Add Category')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>General Form</h1>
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
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-md-6">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Add Category</h3>
                            </div>
                            <!-- /.card-header -->
                            <form action="{{ route('category.store') }}" method="post" role="form">
                                <div class="card-body">
                                    <!-- text input -->
                                    @csrf
                                    <div class="form-group">
                                        <label >Category Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Category Name ">
                                        <span class="text-danger">{{ $errors->has('name') ? $errors->first('name') : ''  }}</span>
                                    </div>

                                    <div class="form-group">
                                        <label >Short Code</label>
                                        <input type="text" name="short_code" class="form-control" placeholder="Enter Short Code ">
                                        <span class="text-danger">{{ $errors->has('short_code') ? $errors->first('short_code') : ''  }}</span>
                                    </div>
                                    <!-- textarea -->
                                    <div class="form-group">
                                        <label>Details</label>
                                        <textarea name="details" class="form-control" rows="3" placeholder="Enter ..."></textarea>
                                        <span class="text-danger">{{ $errors->has('details') ? $errors->first('details') : ''  }}</span>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-info">Submit</button>
                                    <button type="submit" class="btn btn-default float-right">Cancel</button>
                                </div>
                            </form>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!--/.col (right) -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection