@extends('front.layouts.master')
@section('title','Reward Count')
@section('content')
    <div class="container pb-5 mb-sm-4">
        <div class="pt-5">
            <div class="card py-3 mt-sm-3">
                <div class="card-body text-center">

{{--                    @if($orders == null)--}}
{{--                        <h2 class="h4 pb-3">Your accumulated reward point is 0.00  </h2>--}}

{{--                    @else--}}
{{--                        @forelse($orders as $order)--}}
{{--                            @if($order == null)--}}
{{--                                <h2 class="h4 pb-3">Your accumulated reward point is 0.00  </h2>--}}

{{--                            @else--}}
{{--                                <h2 class="h4 pb-3">Your accumulated reward point is {{ $order->rewards }}  </h2>--}}

{{--                            @endif--}}
{{--                        <h2 class="h4 pb-3">Your accumulated reward point is {{ $order->rewards }}  </h2>--}}

{{--                    @endif--}}

                        @foreach($orders as $order)
                            @if($order->rewards == null)
                            <h2 class="h4 pb-3">Your accumulated reward point is 0.00  </h2>
                        @else
                            <h2 class="h4 pb-3">Your accumulated reward point is {{ $order->rewards }}  </h2>
                        @endif
{{--                    @empty--}}
{{--                        <h2 class="h4 pb-3">Your accumulated reward point is 0.00  </h2>--}}
                    @endforeach

{{--                    <p class="font-size-sm mb-2">Your order has been placed and will be processed as soon as possible.</p>--}}
{{--                    <p class="font-size-sm mb-2">Make sure you make note of your order number, which is <span class='font-weight-medium'>34VB5540K83.</span></p>--}}
{{--                    <p class="font-size-sm">You will be receiving an email shortly with confirmation of your order. <u>You can now:</u></p><a class="btn btn-secondary mt-3 mr-3" href="#">Go back shopping</a><a class="btn btn-primary mt-3" href="#"><i class="czi-location"></i>&nbsp;Track order</a>--}}
                </div>
            </div>
        </div>
    </div>
@endsection
