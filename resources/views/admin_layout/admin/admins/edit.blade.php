@extends('admin_layout.master')
@section('title','Edit Admin')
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
                            <li class="breadcrumb-item active">Edit Admin</li>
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
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
    @endif
    <!-- Main content -->
        <section class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Admin</h3>
                    <div class="card-tools">
                        <a href="{{ route('admins.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <!-- /.card-header -->
                {!! Form::model($admin, ['method' => 'PATCH','route' => ['admins.update', $admin->id]]) !!}
                <div class="card-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Name:</strong>
                                {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Email:</strong>
                                {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Password:</strong>
                                {!! Form::password('password', array('placeholder' => 'Password','class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Confirm Password:</strong>
                                {!! Form::password('confirm-password', array('placeholder' => 'Confirm Password','class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Role:</strong>
                                {!! Form::select('roles[]', $roles,$adminRole, array('class' => 'form-control','multiple')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
                {{Form::close()}}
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
