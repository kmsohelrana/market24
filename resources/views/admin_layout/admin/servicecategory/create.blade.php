@extends('admin_layout.master')
@section('title','Service Category')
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
                            <li class="breadcrumb-item active">Add Service Category</li>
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
                    <h3 class="card-title">Add Service Category</h3>

                    <div class="card-tools">
                        <a href="{{ route('servicecategory.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <!-- /.card-header -->
                {{ BootForm::open(['model' => $model, 'store' => 'servicecategory.store', 'update' => 'servicecategory.update','autocomplete'=>'on','enctype'=>'multipart/form-data']) }}
                    <div class="card-body">
                        <!-- text input -->
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('name', null, null, ['class' => 'input-sm','placeholder'=>'Enter Name']) !!}
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::textarea('details', null, null, ['class' => 'input-sm','id'=>'editor','row'=>3,'placeholder'=>'Details']) !!}
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::submit('Submit',['class' => 'btn btn-primary']) !!}
                        </div>
                    </div>
               {{BootForm::close()}}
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
