@extends('front.layouts.master')
@section('title','Products Cart')
@section('content')
    <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
            <!-- List of items-->
            <section class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center pt-3 pb-2 pb-sm-5 mt-1">
                    <h2 class="h6 text-light mb-0">Products</h2><a class="btn btn-outline-primary btn-sm pl-2" href="{{ route('index') }}"><i class="czi-arrow-left mr-2"></i>Continue shopping</a>
                </div>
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
{{--                        <a href="{{ route('checkout.index') }}" class="btn btn-outline-accent btn-block">Proceed To Checkout</a>--}}

                        <button class="btn btn-primary btn-lg btn-block" type="submit">Submit</button>

                    </form>
                </div>
                <!-- Item-->
                <!-- Item-->
{{--                <a href="{{ route('checkout.index') }}" class="btn btn-outline-accent btn-block">Proceed To Checkout</a>--}}

                {{--                <button class="btn btn-outline-accent btn-block" type="button"><i class="czi-loading font-size-base mr-2"></i>Update cart</button>--}}
            </section>
            <!-- Sidebar-->
            @include('front.partials.ordersummery')
        </div>
    </div>
@endsection
