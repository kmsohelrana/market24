@extends('front.layouts.app(old)')
@section('title','Market24')
@section('content')
    @include('front.partials.service_banner')
    <!-- Inne Page Banner Area End Here -->
    <section class="inner-page-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row">
                        @foreach($services as $service)
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="service-box-layout5">
                                <div class="item-img">
                                    <a href="{{ route('service.details',['id'=>$service->id,'slug'=>$service->slug,]) }}"><img class="service-img" src="{{ asset($service->image_url) }}" alt="{{ $service->name }}"></a>
                                </div>
                                <div class="item-content">
                                    <h3 class="item-title"><a href="{{ route('service.details',['id'=>$service->id,'slug'=>$service->slug,]) }}">{{ $service->name }}</a></h3>
                                    <p>{{ $service->short_description }}</p>
                                    <a href="{{ route('service.details',['id'=>$service->id,'slug'=>$service->slug,]) }}" class="ghost-btn-md border-accent text-accent mt-1">Details<i class="fas fa-long-arrow-alt-right"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="pagination-layout1 text-center mt-5">
                        <ul>
                            <li><a href="#" class="nav-item active">1</a></li>
                            <li><a href="#" class="nav-item">2</a></li>
                            <li><a href="#" class="nav-item">3</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 sidebar-break-md sidebar-widget-area">
                    <div class="widget-wrapper">
                        <div class="widget widget-search-box">
                            <div class="input-group stylish-input-group">
                                <input type="text" class="form-control" placeholder="Search Here . . .">
                                <span class="input-group-addon">
                                    <button type="submit">
                                        <span class="flaticon-magnifying-glass" aria-hidden="true"></span>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="widget widget-category">
                            <div class="heading-layout3 mg-b-10">
                                <h3 class="item-title">Categories</h3>
                            </div>
                            <div class="service-list">
                                <ul>
                                    @foreach($data as $row)
                                        <li>
                                            <a href="{{ route('service.category',[ 'id'=>$row->id,'slug'=>$row->slug ]) }}"><i class="fas fa-long-arrow-alt-right"></i>{{ $row->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        {{--                    <div class="widget widget-recent-post">--}}
                        {{--                        <div class="heading-layout3">--}}
                        {{--                            <h3 class="item-title">Recent Posts</h3>--}}
                        {{--                        </div>--}}
                        {{--                        <ul class="recent-post-list">--}}
                        {{--                            <li>--}}
                        {{--                                <div class="post-date"><i class="fas fa-calendar-alt"></i> 24.06.2019</div>--}}
                        {{--                                <h6 class="item-title">--}}
                        {{--                                    <a href="single-blog1.html">Aoilethen an unknown printer took galley type and scrambled.</a>--}}
                        {{--                                </h6>--}}
                        {{--                            </li>--}}
                        {{--                            <li>--}}
                        {{--                                <div class="post-date"><i class="fas fa-calendar-alt"></i> 24.06.2019</div>--}}
                        {{--                                <h6 class="item-title">--}}
                        {{--                                    <a href="single-blog1.html">Aoilethen an unknown printer took galley type and scrambled.</a>--}}
                        {{--                                </h6>--}}
                        {{--                            </li>--}}
                        {{--                            <li>--}}
                        {{--                                <div class="post-date"><i class="fas fa-calendar-alt"></i> 24.06.2019</div>--}}
                        {{--                                <h6 class="item-title">--}}
                        {{--                                    <a href="single-blog1.html">Aoilethen an unknown printer took galley type and scrambled.</a>--}}
                        {{--                                </h6>--}}
                        {{--                            </li>--}}
                        {{--                        </ul>--}}
                        {{--                    </div>--}}
                        {{--                    <div class="widget widget-newsletter">--}}
                        {{--                        <div class="item-img">--}}
                        {{--                            <img src="{{ asset('/') }}market24/img/figure/widget.png" alt="mail">--}}
                        {{--                        </div>--}}
                        {{--                        <div class="item-content">--}}
                        {{--                            <h3 class="item-title">Newsletter</h3>--}}
                        {{--                            <p>Subscribe us &amp; stay with updates  </p>--}}
                        {{--                            <form class="form-box">--}}
                        {{--                                <div class="row">--}}
                        {{--                                    <div class="col-12 form-group">--}}
                        {{--                                        <input type="email" placeholder="Enter your e-mail" class="form-control" name="name" data-error="Name field is required" required>--}}
                        {{--                                        <div class="help-block with-errors"></div>--}}
                        {{--                                    </div>--}}
                        {{--                                    <div class="col-12 form-group">--}}
                        {{--                                        <button type="submit" class="item-btn">Subscribe<i class="fas fa-long-arrow-alt-right"></i></button>--}}
                        {{--                                    </div>--}}
                        {{--                                </div>--}}
                        {{--                                <div class="form-response"></div>--}}
                        {{--                            </form>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}
                        {{--                    <div class="widget widget-tag">--}}
                        {{--                        <div class="heading-layout3">--}}
                        {{--                            <h3 class="item-title">Popular Tags</h3>--}}
                        {{--                        </div>--}}
                        {{--                        <ul class="tag-list">--}}
                        {{--                            <li><a href="#">Fixing</a></li>--}}
                        {{--                            <li><a href="#">Repairing</a></li>--}}
                        {{--                            <li><a href="#">Plumbing</a></li>--}}
                        {{--                            <li><a href="#">Gasline Repair</a></li>--}}
                        {{--                            <li><a href="#">Damage</a></li>--}}
                        {{--                            <li><a href="#">Clogs</a></li>--}}
                        {{--                            <li><a href="#">Fixing</a></li>--}}
                        {{--                            <li><a href="#">Repairing</a></li>--}}
                        {{--                            <li><a href="#">Plumbing</a></li>--}}
                        {{--                        </ul>--}}
                        {{--                    </div>--}}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
