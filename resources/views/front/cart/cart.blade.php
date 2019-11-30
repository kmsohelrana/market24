@extends('front.layouts.master')
@section('title','Products Cart')
@section('content')
    <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
            <!-- List of items-->
            <section class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center pt-3 pb-2 pb-sm-5 mt-1">
                    <h2 class="h6 text-light mb-0">Products</h2><a class="btn btn-outline-primary btn-sm pl-2" href="{{ route('home') }}"><i class="czi-arrow-left mr-2"></i>Continue shopping</a>
                </div>
                <!-- Item-->
                @foreach(Cart::getContent() as $product)
                    <div class="d-sm-flex justify-content-between my-4 pb-3 border-bottom">
                    <div class="media d-block d-sm-flex text-center text-sm-left"><a class="d-inline-block mx-auto mr-sm-4" href="#" style="width: 10rem;">
                            <img class="cart-img" src="{{ asset($product->attributes->image) }}" alt="{{ $product->name }}">
                        </a>
                        <div class="media-body pt-2">
                            <h3 class="product-title font-size-base mb-2"><a href="#">{{ $product->name }}</a></h3>
{{--                            <div class="font-size-sm"><span class="text-muted mr-2">Size:</span>8.5</div>--}}
{{--                            <div class="font-size-sm"><span class="text-muted mr-2">Color:</span>White &amp; Blue</div>--}}
                            <div class="font-size-lg text-accent pt-2">tk {{ $product->price }}</div>
                        </div>
                    </div>
                    <div class="pt-2 pt-sm-0 pl-sm-3 mx-auto mx-sm-0 text-center text-sm-left" style="max-width: 9rem;">
                        <div class="form-group mb-0">
                            <label class="font-weight-medium" for="quantity1">Quantity</label>
                            <input class="form-control" type="number" id="quantity1" value="{{ $product->quantity }}">
                        </div>
                        <a class="btn btn-link px-0 text-danger" href="{{ route('remove',['id'=>$product->id]) }}"><i class="czi-close-circle mr-2"></i><span class="font-size-sm">Remove</span></a>

{{--                        <button class="btn btn-link px-0 text-danger" type="button"><i class="czi-close-circle mr-2"></i><span class="font-size-sm">Remove</span></button>--}}
                    </div>
                </div>

            @endforeach
                <!-- Item-->
                <a href="{{ route('checkout.index') }}" class="btn btn-success float-right">Proceed To Checkout</a>

{{--                <button class="btn btn-outline-accent btn-block" type="button"><i class="czi-loading font-size-base mr-2"></i>Update cart</button>--}}
            </section>
            <!-- Sidebar-->
            @include('front.partials.ordersummery')
        </div>
    </div>
@endsection
