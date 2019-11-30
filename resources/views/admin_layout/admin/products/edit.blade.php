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
    <!-- Main content -->
        <section class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add Product</h3>
                    <div class="card-tools">
                        <a href="{{ route('product.index') }}" class="btn btn-info btn-sm"><i class="fa fa-list-ul"></i> See List</a>
                    </div>
                </div>
                <form action="{{ route('product.update',$products->id) }}" method="post" enctype="multipart/form-data">
                    @csrf

                    @method('PUT')
                    <div class="card-body">
                        <!-- text input -->
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            <label for="name">Product Name</label>
                            <input type="text" name="name" id="name" value="{{ $products->name }}" class="input-sm form-control" placeholder="Product Name">
                            <span class="text-danger">{{ $errors->has('name') ? $errors->first('name') : ''  }}</span>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::select('category_id', 'Category Name',$categories, null, ['class' => 'input-sm','placeholder'=>'Select Category Name','required']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {{--                            {!! BootForm::select('subcategory_id', 'Sub Category Name',$categories, null, ['class' => 'input-sm','placeholder'=>'Select Category Name','required']) !!}--}}
                            <label for="subcategory_id">Sub Category Name</label>
                            <select name="subcategory_id" id="subcategory_id" class="input-sm form-control" required></select>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::select('brand_id', 'Brand Name',$brands, null, ['class' => 'input-sm','placeholder'=>'Select Brand Name','required']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('price', null, $products->price, ['class' => 'input-sm','placeholder'=>'Enter Price']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('discount_price', null, $products->discount_price, ['class' => 'input-sm','placeholder'=>'Enter Name']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('stock_quantity', null, $products->stock_quantity, ['class' => 'input-sm','placeholder'=>'Enter Name']) !!}
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::textarea('description', null, $products->description, ['class' => 'input-sm','id'=>'editor','row'=>3,'placeholder'=>'Details']) !!}
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('product_sku', null, $products->product_sku, ['class' => 'input-sm','row'=>3,'placeholder'=>'Details']) !!}
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::text('reward_points', null, $products->reward_points, ['class' => 'input-sm','row'=>3,'placeholder'=>'Reward Points']) !!}
                        </div>



{{--                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3 input-group control-group increment" >--}}
{{--                            <input type="file" name="image[]" class="form-control">--}}
{{--                            <div class="input-group-btn">--}}
{{--                                <button class="btn btn-success" type="button"><i class="fas fa-plus"></i></button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="clone hide">--}}
{{--                            <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3 control-group input-group" style="margin-top:10px">--}}
{{--                                <input type="file" name="image[]" class="form-control">--}}
{{--                                <div class="input-group-btn">--}}
{{--                                    <button class="btn btn-danger" type="button"><i class="fa fa-remove">X</i></button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                            {!! BootForm::submit('Submit',['class' => 'btn btn-primary']) !!}
                        </div>

                    </div>
                </form>

                <div class="col-lg-6 col-md-6 col-sm-12 offset-lg-3 offset-md-3">
                    @foreach($products->productImage as $image)
                        <a class="card-img-top d-block overflow-hidden" href="{{ route('image.edit',$image->id) }}">
                            <img class="product-img" width="75 px" height="75 px" src="{{ asset($image->image) }}" alt="{{ $product->name }}">
                            Edit
                        </a>
                    @endforeach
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
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".btn-success").click(function(){
                var html = $(".clone").html();
                $(".increment").after(html);
            });
            $("body").on("click",".btn-danger",function(){
                $(this).parents(".control-group").remove();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#category_id').change(function () {
                var id = $('#category_id').val();
                $.ajax({
                    url: '{{url('/super-admin/subcategory')}}',
                    type: 'get',
                    data: {id: id},
                    dataType: 'json',
                    success: function (data) {
                        //console.log(data);
                        $('#subcategory_id').html(data);
                    }
                });
            });
        });
    </script>
@endsection
