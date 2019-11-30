@extends('admin_layout.master')
@section('title','Contact Form Details')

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
                            <li class="breadcrumb-item active">Contact Form Details</li>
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
                    <h3 class="card-title">Contact Form Details</h3>

                    <div class="card-tools">
                        <a href="{{ route('contact-form.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <td><Strong>Name</Strong> : {{ $contact_forms->name }}</td>
                                <td><Strong>Email</Strong> : {{ $contact_forms->email }}</td>
                            </tr>

                            <tr>
                                <td colspan="2"><Strong>Subject</Strong> : {{ $contact_forms->subject }}</td>
                            </tr>

                            <tr>
                                <td colspan="2"><Strong>Message</Strong> : {{ $contact_forms->message }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection