@extends('front.layouts.master')
@section('title','Products')
@section('sidebar')
@include('front.partials.sidebar')
@endsection
@section('content')
    <section class="col-lg-9">
        <!-- Toolbar-->
        <div class="d-flex justify-content-center justify-content-sm-between align-items-center pt-lg-2 pb-4 pb-sm-5 mt-n2 mt-lg-0">
            <div class="d-flex flex-wrap"></div>
            <div class="d-flex pb-3">
            </div>
        </div>
        <!-- Products grid-->
        <div class="row">
            <!-- Product-->
            @forelse($products as $product)
            <div class="col-md-4 col-sm-6 px-2 mb-4">
                <div class="card product-card">
                    @foreach($product->productImage as $image)
                        <a class="card-img-top d-block overflow-hidden" href="{{ route('details',['id'=>$product->id, 'slug'=>$product->slug]) }}">
                            <img class="product-img" src="{{ asset($image->image) }}" alt="{{ $product->name }}">
                        </a>
                    @endforeach
                    <div class="card-body py-2"><a class="product-meta d-block font-size-xs pb-1" href="{{ route('products.cat',['id'=>$product->category->id,'slug'=>$product->category->slug ]) }}">{{ $product->category->name }}</a>
                        <h3 class="product-title font-size-sm"><a href="{{ route('details',['id'=>$product->id, 'slug'=>$product->slug]) }}">{{ $product->name }}</a></h3>
                        @if($product->reward_points == null)
                            @else
                            <p>Reward Points : {{ $product->reward_points }}</p>
                            @endif
                    </div>
                    <div class="card-body card-body-hidden">
                        <p class="btn-holder"><a href="{{ url('add-to-cart/'.$product->id) }}" class="btn btn-primary btn-sm btn-block" role="button">Add to cart</a></p>
                    </div>
                </div>
            </div>
            @empty
                <div>
                    <h3>No product have found</h3>
                </div>

            @endforelse
        </div>
        {{ $products->links() }}
    </section>
@endsection
