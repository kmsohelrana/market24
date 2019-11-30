@extends('front.layouts.app(old)')
@section('title','Check out')
@section('content')
    @include('front.partials.product_banner')
    <!-- Inner Page Banner Area End Here -->
    <!-- Shop Area Start Here -->
    <section class="inner-page-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="col-md-8 order-md-1">
                        <h4 class="mb-3">1. Delivery address</h4>
                        <form action="{{ route('checkout.store') }}" method="post" >
                            @csrf
                                <div class="mb-3">
                                    <label for="name">Full name</label>
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Full name"  required>
                                    <div class="invalid-feedback">
                                        Valid full name is required.
                                    </div>
                                </div>

                            <div class="mb-3">
                                <label for="number">Mobile No</label>
                                <input type="text" class="form-control" name="number" id="number" placeholder="Mobile No" value="" required="">
                                <div class="invalid-feedback">
                                    Valid mobile no is required.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email">Email <span class="text-muted">(Optional)</span></label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="you@example.com">
                                <div class="invalid-feedback">
                                    Please enter a valid email address for shipping updates.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="district">District</label>
                                    <select class="form-control" name="district" id="district" required="">
                                        <option>Select-District</option>
                                        @foreach($districts as $district)
                                            <option>{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select a valid country.
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="zip_code">Zip Code</label>
                                    <input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="" required="">
                                    <div class="invalid-feedback">
                                        Zip code required.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address">Address</label>
                                <textarea type="text" name="address" class="form-control" id="address" placeholder="Address"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="comment">Comments</label>
                                <textarea type="text" name="comment" class="form-control" id="comment" placeholder="Comments"></textarea>
                            </div>

                            <hr class="mb-4">

                            <h4 class="mb-3">2. Delivery Method</h4>
                            <div class="d-block my-3">
                                <div class="custom-control custom-radio">
                                    <input id="standard" name="delivery_method" type="radio" value="standard" class="custom-control-input" checked="" required="">
                                    <label class="custom-control-label" for="standard">Standard</label>
                                </div>
                            </div>

                            <hr class="mb-4">

                            <h4 class="mb-3">3. Payment</h4>

                            <div class="d-block my-3">
                                <div class="custom-control custom-radio">
                                    <input id="cash" name="payment_method" value="cash" type="radio" class="custom-control-input" checked="" required="">
                                    <label class="custom-control-label" for="cash">Cash on delivery</label>
                                </div>

                                <div class="custom-control custom-radio">
                                    <input id="bkash" name="payment_method" value="bkash" type="radio" class="custom-control-input"  required="">
                                    <label class="custom-control-label" for="bkash">Bkash</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input id="rocket" name="payment_method" value="rocket" type="radio" class="custom-control-input"  required="">
                                    <label class="custom-control-label" for="rocket">Rocket</label>
                                </div>
                            </div>
                            <hr class="mb-4">
                            <button class="btn btn-primary btn-lg btn-block" type="submit">Continue to checkout</button>
                        </form>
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
                                <li>Total Cost :<span>tk {{ Cart::getTotal() }}</span></li>
                            </ul>
                        </div>
{{--                        <a href="{{ route('checkout.index') }}" class="fw-btn-fill bg-accent text-textprimary letter-specing-0">Proceed To Checkout<i class="fas fa-long-arrow-alt-right"></i></a>--}}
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


