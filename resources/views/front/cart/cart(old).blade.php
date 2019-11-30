@extends('front.layouts.app(old)')
@section('title','Cart')
@section('content')
    <style>

        .cart-img {
            border-style: none;
            height: 90px !important;
            padding: 3px;
            margin: none !important;
            border: 1px solid #ccc;
        }
    </style>
    @include('front.partials.product_banner')
    <!-- Inne Page Banner Area End Here -->
    <!-- Shop Area Start Here -->
    <section class="inner-page-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-page-box-layout1">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="item-header">
                            <h3 class="item-title">Your Cart <span>{{ Cart::getTotalQuantity() }} Items</span></h3>
                        </div>
                        <div class="product-list" id="quantity-holder">
                            @foreach(Cart::getContent() as $product)
                                <div class="media media-none--xs">
                                    <div class="item-img-">
                                        <img src="{{ asset($product->attributes->image) }}" alt="{{ $product->name }}" class="media-img-auto cart-img">
                                    </div>
                                    <div class="media-body space-md">
                                        {{--                                    <div class="item-subtitle">Wrench</div>--}}
                                        <h4 class="item-title">{{ $product->name }}</h4>
                                        <div class="item-price">tk {{ $product->price }}</div>
                                        {{--                                    <div class="product-meta">--}}
                                        {{--                                        <ul>--}}
                                        {{--                                            <li>Size <span>: Small</span></li>--}}
                                        {{--                                            <li>Color <span>: Green</span></li>--}}
                                        {{--                                        </ul>--}}
                                        {{--                                    </div>--}}
                                        <div class="quantity-area">
                                            <div class="input-group quantity-holder">
                                                <div class="input-group-btn">
                                                    <button class="quantity-btn quantity-plus" type="button">
                                                        <i class="fas fa-angle-up" aria-hidden="true"></i>
                                                    </button>
                                                    <input type="text" name='quantity' class="form-control quantity-input" value="{{ $product->quantity }}" placeholder="{{ $product->quantity }}">
                                                    <button class="quantity-btn quantity-minus" type="button">
                                                        <i class="fas fa-angle-down" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="delete-btn">
{{--                                                <button class="btn btn-danger btn-sm remove-from-cart" data-id="{{ $product->id }}"><i class="fa fa-trash-o"></i></button>--}}

                                            <a href="{{ route('remove',['id'=>$product->id]) }}"><i class="fas fa-trash-alt"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <div class="col-lg-4 sidebar-break-md sidebar-widget-area">
                    <div class="widget widget-product-calculate">
                        <div class="heading-layout3">
                            <h3 class="item-title">Calculating</h3>
                        </div>
                        <div class="list-item">
                            <ul>
                                <li>{{ Cart::getTotalQuantity() }} items :<span>tk {{ Cart::getTotal() }}</span></li>
{{--                                <li class="mb-0">Shipping :<span>$00.00</span></li>--}}
{{--                                <li class="pb-0">Shipping :--}}
{{--                                    <span><input type="text" placeholder="Enter Your Code" class="form-control" name="name"></span>--}}
{{--                                </li>--}}
{{--                                <li>Tax :<span>$00.00</span></li>--}}
                                <li>Sub Total :<span>tk {{ Cart::getSubTotal() }}</span></li>
                                <li>Total Cost :<span>tk {{ Cart::getTotal() }}</span></li>
                            </ul>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="fw-btn-fill bg-accent text-textprimary letter-specing-0">Proceed To Checkout<i class="fas fa-long-arrow-alt-right"></i></a>
                    </div>
                    <div class="widget widget-product-policy">
                        <ul>
                            <li>
                                <div class="item-sl">1</div>
                                <div class="item-paragraph">Security policy (edit with
                                    Customer reassurance module)</div>
                            </li>
                            <li class="active">
                                <div class="item-sl">2</div>
                                <div class="item-paragraph">Delivery policy (edit with
                                    Customer reassurance module)</div>
                            </li>
                            <li>
                                <div class="item-sl">3</div>
                                <div class="item-paragraph">Return policy (edit with
                                    Customer reassurance module)</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')

{{--    <button class="btn btn-info btn-sm update-cart" data-id="{{ $id }}"><i class="fa fa-refresh"></i></button>--}}
{{--    <button class="btn btn-danger btn-sm remove-from-cart" data-id="{{ $id }}"><i class="fa fa-trash-o"></i></button>--}}


    <script type="text/javascript">

        $(".update-cart").click(function (e) {
            e.preventDefault();

            var ele = $(this);

            $.ajax({
                url: '{{ url('update-cart') }}',
                method: "patch",
                data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id"), quantity: ele.parents("tr").find(".quantity").val()},
                success: function (response) {
                    window.location.reload();
                }
            });
        });

        $(".remove-from-cart").click(function (e) {
            e.preventDefault();

            var ele = $(this);

            // alert(ele);

            if(confirm("Are you sure")) {
                $.ajax({
                    url: '{{ url('remove-from-cart') }}',
                    method: "DELETE",
                    data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id")},
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });

    </script>

@endsection
