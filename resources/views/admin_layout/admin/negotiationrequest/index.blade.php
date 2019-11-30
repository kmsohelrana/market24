@extends('admin_layout.master')
@section('title',' Negotiation Request List')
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
                            <li class="breadcrumb-item active">Negotiation Request List</li>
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
                    <h3 class="card-title">Negotiation Request List</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Mobile No</th>
                                <th>Negotiation Topics</th>
                                <th>Negotiation Details</th>
                                <th>Negotiation Date</th>
                                <th>date</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($negotiation as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->user->full_name }} ( {{ $row->user->assistant_name }} {{ $row->user->assistant_gender }} )</td>
                                    <td>{{ $row->user->mobile_number }}</td>
                                    <td>{{ $row->negotiate_topices }}</td>
                                    <td>{{ $row->negotiate_details }}</td>
                                    <td>{{ $row->negotiate_date }}</td>
                                    <td>{!! $row->created_at !!}  </td>
                                    <td class="text-center" style="width: 120px;">
{{--                                        <form action="{{ route('servicerequest.destroy',$row) }}" method="post">--}}
{{--                                            @method('DELETE')--}}
{{--                                            @csrf--}}
                                            <a href="{{ route('nego.show',$row) }}" class="btn btn-success btn-sm" title="show"><i class="fa fa-eye"></i></a>
{{--                                            <a href="{{ route('servicerequest.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>--}}
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are You Sure Permanently Remove This Record?')"><i class="fa fa-trash"></i></button>
{{--                                        </form>--}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection
