@extends('admin_layout.master')
@section('title','Partner')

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
                            <li class="breadcrumb-item active">Partner</li>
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
                    <h3 class="card-title">Partner Add</h3>

                    <div class="card-tools">
                        <a href="{{ route('address.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <div class="card-body">

                    {{ BootForm::open(['model' => $model,'update' => 'address.update']) }}

                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::email('email', null,null,['class' => 'input-sm']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('cell', null,null,['class' => 'input-sm']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::textarea('address', null,null,['class' => 'input-sm','id'=>'editor','rows'=>'5']) !!}
                        </div>


                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::submit('Submit',['class' => 'btn btn-primary']) !!}
                        </div>
                    </div>

                    {{  BootForm::close() }}

                </div>
            </div>

        </section>

    </div>
@endsection

@section('script')

    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/ckeditor.js"></script>
    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/samples/js/sample.js"></script>

    <script>
        initSample();
    </script>
@endsection
