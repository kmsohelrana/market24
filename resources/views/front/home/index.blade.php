@extends('front.layouts.app(old)')
@section('title','Market24')
@section('content')
    @include('front.partials.banner')
@include('front.partials.couriermodal')
@include('front.partials.negotiationmodal')



{{--@include('front.partials.status')--}}


    <!--section class="service-wrap-layout3">
        <div class="container">
            <div class="heading-layout2">
                <h2 class="item-title">All of Your Home,Office &amp; Industrial Services in one company</h2>
                <p>Pimply dummy text of the printing and typesetting industry.
                    Lorem Ipsum has been the industry's standard dummy text ever since
                    thewhen an unknown printer took a galley of type and scrambled it to make
                    a typespecimen booIt has survived not only five centuries.</p>
            </div>
            <div class="service-box-layout3">
                <ul class="nav nav-tabs tab-nav-list">
                    <li class="nav-item">
                        <a class="active" href="#related1" data-toggle="tab" aria-expanded="false">
                            <div class="item-icon">
                                <i class="flaticon-drainage"></i>
                            </div>
                            <h3 class="item-title">Drain Cleaning</h3>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#related2" data-toggle="tab" aria-expanded="false">
                            <div class="item-icon">
                                <i class="flaticon-broken"></i>
                            </div>
                            <h3 class="item-title">Broken Pipe</h3>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#related3" data-toggle="tab" aria-expanded="false">
                            <div class="item-icon">
                                <i class="flaticon-tank"></i>
                            </div>
                            <h3 class="item-title">Water Heating</h3>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#related4" data-toggle="tab" aria-expanded="false">
                            <div class="item-icon">
                                <i class="flaticon-bathroom"></i>
                            </div>
                            <h3 class="item-title">Toilet Cleaning</h3>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#related5" data-toggle="tab" aria-expanded="false">
                            <div class="item-icon">
                                <i class="flaticon-leak"></i>
                            </div>
                            <h3 class="item-title">Leake Pipe</h3>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="related1">
                        <div class="media media-none--sm">
                            <div class="item-icon">
                                <i class="flaticon-drainage"></i>
                            </div>
                            <div class="media-body">
                                <h3 class="item-title"><a href="single-service1.html">Drain Cleaning</a></h3>
                                <p>Aimply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1hen an unknown printer took
                                    a galley of type and scrambled it to make a type specimen
                                    book. It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. </p>
                                <a href="single-service1.html" class="item-btn">Take Our Service<i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="related2">
                        <div class="media media-none--sm">
                            <div class="item-icon">
                                <i class="flaticon-broken"></i>
                            </div>
                            <div class="media-body">
                                <h3 class="item-title"><a href="single-service1.html">Broken Pipe Repair</a></h3>
                                <p>Aimply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1hen an unknown printer took
                                    a galley of type and scrambled it to make a type specimen
                                    book. It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. </p>
                                <a href="single-service1.html" class="item-btn">Take Our Service<i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="related3">
                        <div class="media media-none--sm">
                            <div class="item-icon">
                                <i class="flaticon-tank"></i>
                            </div>
                            <div class="media-body">
                                <h3 class="item-title"><a href="single-service1.html">Water Heating</a></h3>
                                <p>Aimply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1hen an unknown printer took
                                    a galley of type and scrambled it to make a type specimen
                                    book. It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. </p>
                                <a href="single-service1.html" class="item-btn">Take Our Service<i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="related4">
                        <div class="media media-none--sm">
                            <div class="item-icon">
                                <i class="flaticon-bathroom"></i>
                            </div>
                            <div class="media-body">
                                <h3 class="item-title"><a href="single-service1.html">Toilet Cleaning</a></h3>
                                <p>Aimply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1hen an unknown printer took
                                    a galley of type and scrambled it to make a type specimen
                                    book. It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. </p>
                                <a href="single-service1.html" class="item-btn">Take Our Service<i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="related5">
                        <div class="media media-none--sm">
                            <div class="item-icon">
                                <i class="flaticon-leak"></i>
                            </div>
                            <div class="media-body">
                                <h3 class="item-title"><a href="single-service1.html">Leake Pipe</a></h3>
                                <p>Aimply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1hen an unknown printer took
                                    a galley of type and scrambled it to make a type specimen
                                    book. It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. </p>
                                <a href="single-service1.html" class="item-btn">Take Our Service<i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Service Area End Here -->
    <!-- Call To Action Area Start Here ->
    <section class="action-wrap-layout1">
        <div class="container">
            <div class="row">
                <div class="col-12 d-xl-flex align-items-center">
                    <div class="action-box-layout2">
                        <div class="item-content">
                            <div class="item-icon">
                                <i class="flaticon-call-answer"></i>
                            </div>
                            <h2 class="item-title"><span>Do You Need Plubmber Call Us :</span> +123-9666 1985</h2>
                        </div>
                        <div class="item-btn">
                            <a href="#" class="btn-fill-lg-2 text-textprimary bg-accent">Check Schedule<i class="fas fa-long-arrow-alt-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call To Action Area End Here -->
    <!-- About Us Area Start Here ->
    <section class="about-wrap-layout2">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-box-layout3">
                        <div class="item-subtitle">Fixer Care Time &amp; Money</div>
                        <h2 class="item-title">We Have 25 Years Of Experience In This Passion</h2>
                        <p>Rimply dummy text of the printing and typesetting indust aryarem Ipsum
                            has been the industry's standard dummy text ever since the dear,
                            when an unknown printer.</p>
                        <div class="features-list">
                            <ul>
                                <li>Never an Overtime Charge</li>
                                <li>Expert &amp; Professional Engineers</li>
                                <li>Licensed and Insured</li>
                                <li>Convenient Appointment Times</li>
                                <li>Fully Satisfaction Guarantee</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-box-layout4">
                        <div class="item-img">
                            <img src="{{ asset('/')}}market24/img/about/about2.jpg" alt="our history">
                            <div class="item-icon">
                                <a class="play-btn popup-youtube" href="https://www.youtube.com/watch?v=1iIZeIy7TqM">
                                    <i class="flaticon-play-arrow"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Area End Here -->
    <!-- Project Area Start Here ->
    <section class="project-wrap-layout1 bg-common" data-bg-image="{{ asset('/')}}market24/img/figure/section-bg2.jpg">
        <div class="container">
            <div class="heading-layout1">
                <p>What We Have Done</p>
                <h2 class="item-title">Our Finished Projects</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="project-box-layout1">
                        <div class="item-img">
                            <img src="{{ asset('/')}}market24/img/project/project.jpg" alt="project">
                        </div>
                        <div class="item-content">
                            <div class="item-subtitle">Repair</div>
                            <h3 class="item-title"><a href="#">Kitchen Bacine Fixed</a></h3>
                            <p>Aimply dummy text of the printing anding typesetting industry.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-box-layout1">
                        <div class="item-img">
                            <img src="{{ asset('/')}}market24/img/project/project1.jpg" alt="project">
                        </div>
                        <div class="item-content">
                            <div class="item-subtitle">Fixed</div>
                            <h3 class="item-title"><a href="#">Washing Machine</a></h3>
                            <p>Aimply dummy text of the printing anding typesetting industry.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12 d-md-none d-lg-block">
                    <div class="project-box-layout1">
                        <div class="item-img">
                            <img src="{{ asset('/')}}market24/img/project/project2.jpg" alt="project">
                        </div>
                        <div class="item-content">
                            <div class="item-subtitle">Cleaning</div>
                            <h3 class="item-title"><a href="#">Toilet Pipe Repair</a></h3>
                            <p>Aimply dummy text of the printing anding typesetting industry.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Project Area End Here -->
    <!-- Testimonial Area Start Here ->
    <section class="testimonial-wrap-layout2">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-10">
                    <div class="rc-carousel nav-control-layout1" data-loop="true" data-items="10" data-margin="30"
                         data-autoplay="false" data-autoplay-timeout="3000" data-smart-speed="1000" data-dots="false"
                         data-nav="true" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="true"
                         data-r-x-small-dots="false" data-r-x-medium="1" data-r-x-medium-nav="true"
                         data-r-x-medium-dots="false" data-r-small="1" data-r-small-nav="true"
                         data-r-small-dots="false" data-r-medium="1" data-r-medium-nav="true"
                         data-r-medium-dots="false" data-r-large="1" data-r-large-nav="true"
                         data-r-large-dots="false" data-r-extra-large="1" data-r-extra-large-nav="true"
                         data-r-extra-large-dots="false">
                        <div class="testimonial-box-layout1">
                            <div class="item-quote">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <ul class="item-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                            <p>“ Osed quia consequuntur magni dolores eos qui ratione voluptatem sequi nes
                                ciunt. Neque porro quisquam est, qui dolorem ipsum quia dolod quia
                                consequuntur magni dolor esquia dolor. ”</p>
                            <h3 class="item-title">Mark Richard</h3>
                            <div class="item-subtitle">Architecture</div>
                        </div>
                        <div class="testimonial-box-layout1">
                            <div class="item-quote">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <ul class="item-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                            <p>“ Osed quia consequuntur magni dolores eos qui ratione voluptatem sequi nes
                                ciunt. Neque porro quisquam est, qui dolorem ipsum quia dolod quia
                                consequuntur magni dolor esquia dolor. ”</p>
                            <h3 class="item-title">Mark Richard</h3>
                            <div class="item-subtitle">Architecture</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Area End Here -->
    <!-- Team Area Start Here ->
    <section class="team-wrap-layout4 section-shape1">
        <div class="container">
            <div class="heading-layout1">
                <p>What We Have Done</p>
                <h2 class="item-title">Professional Members</h2>
            </div>
            <div class="row">
                <div class="col-xl-3 col-md-6 col-sm-6">
                    <div class="team-box-layout2">
                        <div class="item-img bg-common" data-bg-image="{{ asset('/')}}market24/img/team/bg-shape.png">
                            <img src="{{ asset('/')}}market24/img/team/team5.png" alt="Team Memeber">
                        </div>
                        <div class="item-content">
                            <h3 class="item-title"><a href="single-team1.html">Zahid Hasan</a></h3>
                            <div class="item-subtitle">CEO, Rooftop</div>
                            <div class="item-social">
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6">
                    <div class="team-box-layout2">
                        <div class="item-img bg-common" data-bg-image="{{ asset('/')}}market24/img/team/bg-shape.png">
                            <img src="{{ asset('/')}}market24/img/team/team6.png" alt="Team Memeber">
                        </div>
                        <div class="item-content">
                            <h3 class="item-title"><a href="single-team1.html">Zahid Hasan</a></h3>
                            <div class="item-subtitle">CEO, Rooftop</div>
                            <div class="item-social">
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6">
                    <div class="team-box-layout2">
                        <div class="item-img bg-common" data-bg-image="{{ asset('/')}}market24/img/team/bg-shape.png">
                            <img src="{{ asset('/')}}market24/img/team/team7.png" alt="Team Memeber">
                        </div>
                        <div class="item-content">
                            <h3 class="item-title"><a href="single-team1.html">Zahid Hasan</a></h3>
                            <div class="item-subtitle">CEO, Rooftop</div>
                            <div class="item-social">
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6">
                    <div class="team-box-layout2">
                        <div class="item-img bg-common" data-bg-image="{{ asset('/')}}market24/img/team/bg-shape.png">
                            <img src="{{ asset('/')}}market24/img/team/team8.png" alt="Team Memeber">
                        </div>
                        <div class="item-content">
                            <h3 class="item-title"><a href="single-team1.html">Zahid Hasan</a></h3>
                            <div class="item-subtitle">CEO, Rooftop</div>
                            <div class="item-social">
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Team Area End Here -->
    <!-- Schedule Area Start Here ->
    <section class="schedule-wrap-layout1 bg-common" data-bg-image="{{ asset('/')}}market24/img/figure/section-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 col-12">
                    <div class="schedule-box-layout1">
                        <h2 class="item-title">24/7 Scheduling . Same Day Service</h2>
                        <form class="contact-form-box">
                            <div class="row">
                                <div class="col-md-4 col-12 form-group">
                                    <label>I Need Service For</label>
                                    <select class="select2">
                                        <option value="0">Plumbing</option>
                                        <option value="1">Cleaning</option>
                                        <option value="2">Roofing</option>
                                        <option value="3">Others</option>
                                    </select>
                                </div>
                                <div class="col-md-4 col-12 form-group">
                                    <label>Service Area</label>
                                    <select class="select2">
                                        <option value="0">New York</option>
                                        <option value="1">New Jersey</option>
                                        <option value="2">California</option>
                                        <option value="3">Michigan</option>
                                        <option value="4">Los Angels</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 col-12 form-group mg-t-md-42">
                                    <button type="submit" class="fw-btn-primary">Check Availability <i class="fas fa-long-arrow-alt-right"></i></button>
                                </div>
                            </div>
                            <div class="form-response"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Schedule Area End Here -->
    <!-- Blog Area Start Here ->
    <section class="blog-wrap-layout1">
        <div class="container">
            <div class="heading-layout1">
                <p>What’s New In Next</p>
                <h2 class="item-title">Our Latest News</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="blog-box-layout1">
                        <div class="post-img">
                            <a href="single-blog1.html"><img src="{{ asset('/')}}market24/img/blog/blog1.jpg" alt="blog"></a>
                        </div>
                        <div class="post-content">
                            <div class="post-date">27 June, 2019</div>
                            <h3 class="post-title"><a href="single-blog1.html">Flushing Food Down the Toilet? Be
                                    Careful</a>
                            </h3>
                            <p>When an unknown printer took a galley of type and scrambled  survived not only five centuries ...</p>
                            <a href="single-blog1.html" class="ghost-btn-md item-btn body-text border-aash">Read More
                                <i class="fas fa-long-arrow-alt-right text-accent"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-box-layout1">
                        <div class="post-img">
                            <a href="single-blog1.html"><img src="{{ asset('/')}}market24/img/blog/blog2.jpg" alt="blog"></a>
                        </div>
                        <div class="post-content">
                            <div class="post-date">27 June, 2019</div>
                            <h3 class="post-title"><a href="single-blog1.html">Bathroom Basics: Furnishing Your
                                    First Apartment</a>
                            </h3>
                            <p>When an unknown printer took a galley of type and scrambled  survived not only five centuries ...</p>
                            <a href="single-blog1.html" class="ghost-btn-md item-btn body-text border-aash">Read More
                                <i class="fas fa-long-arrow-alt-right text-accent"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-block d-md-none d-lg-block">
                    <div class="blog-box-layout1">
                        <div class="post-img">
                            <a href="single-blog1.html"><img src="{{ asset('/')}}market24/img/blog/blog3.jpg" alt="blog"></a>
                        </div>
                        <div class="post-content">
                            <div class="post-date">27 June, 2019</div>
                            <h3 class="post-title"><a href="single-blog1.html">Best in Kitchens, for 5 Consecutive
                                    Years, and Counting!</a>
                            </h3>
                            <p>When an unknown printer took a galley of type and scrambled  survived not only five centuries ...</p>
                            <a href="single-blog1.html" class="ghost-btn-md item-btn body-text border-aash">Read More
                                <i class="fas fa-long-arrow-alt-right text-accent"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Area End Here -->
    <!-- Brand Area Start Here ->
    <section class="brand-wrap-layout2">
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
                        <img src="{{ asset('/')}}market24/img/brand/brand1.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/')}}market24/img/brand/brand2.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/')}}market24/img/brand/brand3.png" alt="Client">
                    </div>
                </div>
                <div class="brand-box-layout2">
                    <div class="item-img">
                        <img src="{{ asset('/')}}market24/img/brand/brand4.png" alt="Client">
                    </div>
                </div>
            </div>
        </div>
    </section-->
@endsection

@section('script')
    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/ckeditor.js"></script>
    <script src="{{ asset('/') }}assets/admin_layout/plugins/ckeditor/samples/js/sample.js"></script>

    <script>
        initSample();
        // image
        $('#image_url').on('change',function (img) {
            var fileInput=this;
            if (fileInput.files[0]) {
                var reader=new FileReader();
                reader.onload=function (img) {
                    $('#img').attr('src',img.target.result);
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        });
    </script>
@endsection
