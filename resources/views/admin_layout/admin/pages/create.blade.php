@extends('admin_layout.master')
@section('title','Pages')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    {{--<div class="col-sm-6">
                        <h1>Fixed Layout</h1>
                    </div>--}}
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            {{--                            <li class="breadcrumb-item"><a href="#">Layout</a></li>--}}
                            <li class="breadcrumb-item active">Pages</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add Pages</h3>

                    <div class="card-tools">
                        <a href="{{ route('pages.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <div class="card-body">

                    {{ BootForm::open(['model' => $model,'store' => 'pages.store', 'update' => 'pages.update','enctype'=>'multipart/form-data']) }}


                    <div class="row">

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::text('page_title', null,null,['class' => 'input-sm']) !!}
                        </div>

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::text('title', null,null,['class' => 'input-sm']) !!}
                        </div>

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::textarea('short_description', null,null,['class' => 'input-sm','rows'=>'5']) !!}
                        </div>

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::textarea('long_description', null,null,['class' => 'input-sm','id'=>'editor','rows'=>'10']) !!}
                        </div>

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::textarea('conclusion', null,null,['class' => 'input-sm','rows'=>'5']) !!}
                        </div>

                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::file('image_url', 'Image',['class' => 'input-sm']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <div class="form-group">
                                <div class="col-sm-10 col-md-9">
                                    <img id="img" src="{{ asset($model->image_url) }}" alt="" height="150" width="150">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-10 col-md-10 col-sm-12">
                            {!! BootForm::submit('Submit',['class' => 'btn btn-success ']) !!}
                        </div>
                    </div>
                    {{  BootForm::close() }}
                </div>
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

        // image
        $('#image_url').on('change',function (img) {
            var fileInput=this;
            if (fileInput.files[0]) {
                var reader=new FileReader();
                reader.onload=function (img) {
                    $('#img').attr('src',img.target.result);
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        });
    </script>
@endsection

