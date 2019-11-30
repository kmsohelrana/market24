@extends('admin_layout.master')
@section('title',' Product List')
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
                            <li class="breadcrumb-item active">Product List</li>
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
                    <h3 class="card-title">Product List </h3>
                    <div class="card-tools">
                        <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dataTable">
                            <thead class="bg-gray-light">
                            <tr>
                                <th>Sl</th>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Brand</th>
                                <th>Stock Qty</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    @foreach($row->productImage as $image)
                                        <td><img src="{{ asset($image->image) }}" height="125" width="125" alt="{{ $product->name }}"></td>
                                    @endforeach
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->category->name }}</td>
                                    <td>{{ $row->subcategory->name }}</td>
                                    <td>{{ $row->brand->name }}</td>
                                    <td>{!! $row->stock_quantity !!}  </td>
                                    <td class="text-center">
                                        <form action="{{ route('product.destroy',$row) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <a href="{{ route('product.edit',$row) }}" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are You Sure Permanently Remove This Record?')"><i class="fa fa-trash"></i></button>
                                        </form>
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
