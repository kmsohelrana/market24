@extends('front.layouts.app(old)')
@section('title','About Us')
@section('content')
    @include('front.partials.product_banner')
    <!-- Inner Page Banner Area End Here -->
    <!-- Shop Area Start Here -->
    <section class="about-wrap-layout6">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-12">
                    <div class="about-box-layout1">
                        <div class="item-subtitle">What We Do</div>
                        <h2 class="item-title">{{ $about->first_title }}</h2>
                        <p>{!! $about->description !!} </p>
                        <p>{{ $about->last_title }}</p>
                        <div class="action-area">
                            <div class="media">
                                <div class="item-icon">
                                    <i class="flaticon-call-answer"></i>
                                </div>
                                <div class="media-body space-md">
                                    <div class="action-title">24/7 Emergency Services</div>
                                    <div class="item-number">+123-9666 1985</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-12">
                    <div class="about-box-layout2">
                        <div class="item-img">
                            <div class="main-img">
                                <img src="{{ url('uploads/images/',$about->image_url) }}" alt="about">
                            </div>
{{--                            <div class="sub-img">--}}
{{--                                <img src="{{ asset('/') }}market24/img/about/about3.jpg" alt="about">--}}
{{--                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Area End Here -->
    <!-- Call To Action Area Start Here -->
    <section class="action-wrap-layout3">
        <div class="container">
            <div class="row">
                <div class="col-12 d-xl-flex align-items-center">
                    <div class="action-box-layout3">
                        <div class="item-content">
                            <h2 class="item-title">Need Any Plubmber Services? Call Us : +123-9666 1985</h2>
                        </div>
                        <div class="item-btn">
                            <a href="#" class="ghost-btn-lg-2 text-textprimary">Check Schedules<i class="fas fa-long-arrow-alt-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call To Action Area End Here -->
    <!-- Why Choose Us Area Start Here -->
{{--    <section class="why-choose-wrap-layout2">--}}
{{--        <div class="container">--}}
{{--            <div class="row gutters-40">--}}
{{--                <div class="col-lg-6">--}}
{{--                    <div class="why-choose-box-layout3">--}}
{{--                        <div class="item-img">--}}
{{--                            <img src="{{ asset('/') }}market24/img/figure/choose.jpg" alt="Why choose">--}}
{{--                            <div class="item-icon">--}}
{{--                                <a class="play-btn popup-youtube" href="https://www.youtube.com/watch?v=1iIZeIy7TqM">--}}
{{--                                    <i class="flaticon-play-arrow"></i>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                            <div class="experience-text">--}}
{{--                                <div class="years">35</div>--}}
{{--                                <div class="text">--}}
{{--                                    <span>Years Of</span>--}}
{{--                                    <span>Experience</span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6">--}}
{{--                    <div class="why-choose-box-layout3">--}}
{{--                        <div class="item-content">--}}
{{--                            <h2 class="item-title">Your Neighborhood Plumber. The best choice for plumbing services in Town.</h2>--}}
{{--                            <p>Printer took a galley of type and scrambled it to make a type specimen book Iitter--}}
{{--                                hasser are survived notterty only five centuries, but also electronict only.Printer--}}
{{--                                took a galley of type andtype specimen book.Printer took a galley of type andey--}}
{{--                                scrambled it to make a type specimen bookItter hasser are survived notterty only--}}
{{--                                five centuries, but also electronict only.Printer took a galley of type andt aretype--}}
{{--                                specimen boo make a type specimen bookItter hasser are survived notterty only--}}
{{--                                five centuries, but also electronicte.five centuries, but also electronict only.Printer--}}
{{--                                took a galley of type andtype specimen book.</p>--}}
{{--                            <div class="item-brand">--}}
{{--                                <a href="#"><img src="{{ asset('/') }}market24/img/brand/brand5.png" alt="brnad"></a>--}}
{{--                                <a href="#"><img src="{{ asset('/') }}market24/img/brand/brand6.png" alt="brnad"></a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}
    <!-- Why Choose Us Area End Here -->
    <!-- Brand Area Start Here -->
    <section class="pd-y-80">
        <div class="container">
            <div class="rc-carousel nav-control-layout2" data-loop="true" data-items="10" data-margin="30"
                 data-autoplay="false" data-autoplay-timeout="3000" data-smart-speed="1000" data-dots="false"
                 data-nav="true" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="true"
                 data-r-x-small-dots="false" data-r-x-medium="2" data-r-x-medium-nav="true"
                 data-r-x-medium-dots="false" data-r-small="3" data-r-small-nav="true"
                 data-r-small-dots="false" data-r-medium="3" data-r-medium-nav="true"
                 data-r-medium-dots="false" data-r-large="4" data-r-large-nav="true"
                 data-r-large-dots="false" data-r-extra-large="4" data-r-extra-large-nav="true"
                 data-r-extra-large-dots="false">
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/') }}market24/img/brand/brand1.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/') }}market24/img/brand/brand2.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/') }}market24/img/brand/brand3.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/') }}market24/img/brand/brand4.png" alt="Client">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



