@extends('front.layouts.master')
@section('title','User Profile')
@section('content')
    <div class="container py-5 mb-2 mb-md-3">
        <!-- Details-->
        <div class="row mb-4">
            <div class="col-sm-4 mb-2">
                <div class="bg-secondary p-4 text-center rounded-lg"><span class="font-weight-medium text-dark mr-2">Shipped via:</span>Standard Procedure</div>
            </div>
            <div class="col-sm-4 mb-2">
                <div class="bg-secondary p-4 text-center rounded-lg"><span class="font-weight-medium text-dark mr-2">Status:</span>{{ $order->delivery_status }}</div>
            </div>
            <div class="col-sm-4 mb-2">
                <div class="bg-secondary p-4 text-center rounded-lg"><span class="font-weight-medium text-dark mr-2">Expected Delivery Time:</span>Maximum 2 Working Days</div>
            </div>
        </div>
        <!-- Progress-->
        <div class="card border-0 box-shadow-lg">
            <div class="card-body pb-2">
                <ul class="nav nav-tabs media-tabs nav-justified">

                    <li class="nav-item">
                        <div class="nav-link completed">
                            <div class="media align-items-center">
                                <div class="media-tab-media mr-3"><i class="czi-bag"></i></div>
                                <div class="media-body">
                                    <div class="media-tab-subtitle text-muted font-size-xs mb-1">First step</div>
                                    <h6 class="media-tab-title text-nowrap mb-0">Order placed</h6>
                                </div>
                            </div>
                        </div>
                    </li>
                    @if( $order->delivery_status== 'approved' )

                    <li class="nav-item">
                        <div class="nav-link active">
                            <div class="media align-items-center">
                                <div class="media-tab-media mr-3"><i class="czi-settings"></i></div>
                                <div class="media-body">
                                    <div class="media-tab-subtitle text-muted font-size-xs mb-1">Second step</div>
                                    <h6 class="media-tab-title text-nowrap mb-0">Processing order</h6>
                                </div>
                            </div>
                        </div>
                    </li>
                    @else
                        <li class="nav-item">
                            <div class="nav-link ">
                                <div class="media align-items-center">
                                    <div class="media-tab-media mr-3"><i class="czi-settings"></i></div>
                                    <div class="media-body">
                                        <div class="media-tab-subtitle text-muted font-size-xs mb-1">Second step</div>
                                        <h6 class="media-tab-title text-nowrap mb-0">Processing order</h6>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endif

                    @if( $order->delivery_status== 'quality_check' )

                    <li class="nav-item">
                        <div class="nav-link active">
                            <div class="media align-items-center">
                                <div class="media-tab-media mr-3"><i class="czi-star"></i></div>
                                <div class="media-body">
                                    <div class="media-tab-subtitle text-muted font-size-xs mb-1">Third step</div>
                                    <h6 class="media-tab-title text-nowrap mb-0">Quality check</h6>
                                </div>
                            </div>
                        </div>
                    </li>
                    @else
                        <li class="nav-item">
                            <div class="nav-link">
                                <div class="media align-items-center">
                                    <div class="media-tab-media mr-3"><i class="czi-star"></i></div>
                                    <div class="media-body">
                                        <div class="media-tab-subtitle text-muted font-size-xs mb-1">Third step</div>
                                        <h6 class="media-tab-title text-nowrap mb-0">Quality check</h6>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endif

                    @if( $order->delivery_status== 'dispatch' )

                    <li class="nav-item">
                        <div class="nav-link active">
                            <div class="media align-items-center">
                                <div class="media-tab-media mr-3"><i class="czi-package"></i></div>
                                <div class="media-body">
                                    <div class="media-tab-subtitle text-muted font-size-xs mb-1">Fourth step</div>
                                    <h6 class="media-tab-title text-nowrap mb-0">Product dispatched</h6>
                                </div>
                            </div>
                        </div>
                    </li>
                    @else
                        <li class="nav-item">
                            <div class="nav-link ">
                                <div class="media align-items-center">
                                    <div class="media-tab-media mr-3"><i class="czi-package"></i></div>
                                    <div class="media-body">
                                        <div class="media-tab-subtitle text-muted font-size-xs mb-1">Fourth step</div>
                                        <h6 class="media-tab-title text-nowrap mb-0">Product dispatched</h6>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endif

                    @if( $order->delivery_status== 'delivered' )

                        <li class="nav-item">
                            <div class="nav-link active">
                                <div class="media align-items-center">
                                    <div class="media-tab-media mr-3"><i class="czi-package"></i></div>
                                    <div class="media-body">
                                        <div class="media-tab-subtitle text-muted font-size-xs mb-1">Fifth step</div>
                                        <h6 class="media-tab-title text-nowrap mb-0">Order Completed</h6>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <div class="nav-link">
                                <div class="media align-items-center">
                                    <div class="media-tab-media mr-3"><i class="czi-package"></i></div>
                                    <div class="media-body">
                                        <div class="media-tab-subtitle text-muted font-size-xs mb-1">Fourth step</div>
                                        <h6 class="media-tab-title text-nowrap mb-0">Product dispatched</h6>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endif

                </ul>
            </div>
        </div>
        <!-- Footer-->
{{--        <div class="d-sm-flex flex-wrap justify-content-between align-items-center text-center pt-4">--}}
{{--            <div class="custom-control custom-checkbox mt-2 mr-3">--}}
{{--                <input class="custom-control-input" type="checkbox" id="notify-me" checked>--}}
{{--                <label class="custom-control-label" for="notify-me">Notify me when order is delivered</label>--}}
{{--            </div><a class="btn btn-primary btn-sm mt-2" href="#order-details" data-toggle="modal">View Order Details</a>--}}
{{--        </div>--}}
    </div>
@endsection
