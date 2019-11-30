@extends('front.layouts.app(old)')
@section('title','Market24')
@section('content')
    @include('front.partials.service_banner')
    <!-- Inne Page Banner Area End Here -->
    <section class="inner-page-padding">
        <div class="container">
            <div class="row">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('alert'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('alert') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="col-lg-9">
                    <div class="single-service-box-layout1">
                        <div class="main-img">
                            <img class="service-details-img rounded" src="{{ asset($service->image_url) }}" alt="{{ $service->name }}">
                        </div>
                        <div class="item-content">
                            <h2 class="item-title">{{ $service->name }}</h2>
                            <p>{{ $service->short_description }}</p>
                            <p>{!! $service->description  !!}  </p>
                            <a href="#" class="btn btn-success btn-rounded" data-toggle="modal" data-target="#modalschedule">Request For Schedule</a>

{{--                            <h3 class="item-title">Our Main Speciality</h3>--}}
{{--                            <p>Printer took a galley of type and scrambled it to make a type specimen book.--}}
{{--                                It hasser are survived notterty only five centuries, but also electronict only.--}}
{{--                                Printer took a galley of type andtype specimen book. It hasse--}}
{{--                                only five centuries, but also electronict only.</p>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-lg-6 col-md-6">--}}
{{--                                    <div class="feature-img">--}}
{{--                                        <img src="{{ asset('/') }}market24/img/service/service18.jpg" alt="service">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-6 col-md-6">--}}
{{--                                    <div class="feature-list">--}}
{{--                                        <ul>--}}
{{--                                            <li>Clogged toilets, sinks, tubs etc.</li>--}}
{{--                                            <li>Video camera inspections</li>--}}
{{--                                            <li>Sewer line replacement</li>--}}
{{--                                            <li>Waste water, sewage backups</li>--}}
{{--                                            <li>Clogged toilets, sinks, tubs etc.</li>--}}
{{--                                            <li>Video camera inspections</li>--}}
{{--                                            <li>Sewer line replacement</li>--}}
{{--                                        </ul>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <p>Printer took a galley of type and scrambled it to make a type specimen book.--}}
{{--                                It hasser are survived notterty only five centuries, but also electronict only.--}}
{{--                                Printer took a galley of type andtype specimen book. It hasse pante five centuries,--}}
{{--                                but alsoit to make a type specimen book. It hasser are survived notterty area matterty--}}
{{--                                maz five centuries, but also electronict only dream matter.</p>--}}
{{--                            <h3 class="item-title mt-5">Frequently Ask Questions</h3>--}}
{{--                            <p>Ahen an unknown printer took a galley of type and scrambled it--}}
{{--                                to make a type specimen book areIt hasear survived not only--}}
{{--                                five centuries, but also the leap into electronic typesetting,--}}
{{--                                remaining essentiall yellow aw unchangedh the release o type.--}}
{{--                                Ahen an unknown printer took a galley of type scram.</p>--}}
{{--                            <div class="faq-box-layout1 mt-5">--}}
{{--                                <div id="accordion" class="accordion">--}}
{{--                                    <div class="card">--}}
{{--                                        <div class="card-header" id="headingOne">--}}
{{--                                            <h4 class="heading-title" data-toggle="collapse" data-target="#collapseOne"--}}
{{--                                                aria-expanded="true" aria-controls="collapseOne"><span>01.</span> Why should I hire a licensed plumber?</h4>--}}
{{--                                        </div>--}}
{{--                                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">--}}
{{--                                            <div class="card-body">--}}
{{--                                                When an unknown printer took a galley of type and scrambled it to make a type--}}
{{--                                                specimen book. It has survived not only five centuries, but also the leap into--}}
{{--                                                electronic typesetting, remaining essentially unchanged. It was popularised in--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="card">--}}
{{--                                        <div class="card-header" id="headingTwo">--}}
{{--                                            <h4 class="heading-title collapsed" data-toggle="collapse" data-target="#collapseTwo"--}}
{{--                                                aria-expanded="false" aria-controls="collapseTwo"><span>02.</span> What is the appropriate height for a gas water heater?</h4>--}}
{{--                                        </div>--}}
{{--                                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">--}}
{{--                                            <div class="card-body">--}}
{{--                                                When an unknown printer took a galley of type and scrambled it to make a type--}}
{{--                                                specimen book. It has survived not only five centuries, but also the leap into--}}
{{--                                                electronic typesetting, remaining essentially unchanged. It was popularised in--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="card">--}}
{{--                                        <div class="card-header" id="headingThree">--}}
{{--                                            <h4 class="heading-title collapsed" data-toggle="collapse" data-target="#collapseThree"--}}
{{--                                                aria-expanded="false" aria-controls="collapseThree"><span>03.</span> Can Clogged Vents Stop Up Drains?</h4>--}}
{{--                                        </div>--}}
{{--                                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">--}}
{{--                                            <div class="card-body">--}}
{{--                                                When an unknown printer took a galley of type and scrambled it to make a type--}}
{{--                                                specimen book. It has survived not only five centuries, but also the leap into--}}
{{--                                                electronic typesetting, remaining essentially unchanged. It was popularised in--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="card">--}}
{{--                                        <div class="card-header" id="headingFour">--}}
{{--                                            <h4 class="heading-title collapsed" data-toggle="collapse" data-target="#collapseFour"--}}
{{--                                                aria-expanded="false" aria-controls="collapseFour"><span>04.</span> Leaking steel gas union?</h4>--}}
{{--                                        </div>--}}
{{--                                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">--}}
{{--                                            <div class="card-body">--}}
{{--                                                When an unknown printer took a galley of type and scrambled it to make a type--}}
{{--                                                specimen book. It has survived not only five centuries, but also the leap into--}}
{{--                                                electronic typesetting, remaining essentially unchanged. It was popularised in--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 sidebar-break-md sidebar-widget-area">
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
{{--                    <div class="widget widget-find-location">--}}
{{--                        <h3 class="item-title">Find a Plumber <span>Near You:</span></h3>--}}
{{--                        <div class="location-search-box">--}}
{{--                            <div class="input-group stylish-input-group">--}}
{{--                                <input type="text" class="form-control" placeholder="Enter Zip Code">--}}
{{--                                <span class="input-group-addon">--}}
{{--                                        <button type="submit">--}}
{{--                                            <span class="fas fa-search" aria-hidden="true"></span>--}}
{{--                                        </button>--}}
{{--                                    </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="item-img">--}}
{{--                            <img src="{{ asset('/') }}market24/img/figure/figure6.png" alt="location">--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="widget widget-testimonial">--}}
{{--                        <div class="rc-carousel dot-control-layout1" data-loop="true" data-items="10" data-margin="10"--}}
{{--                             data-autoplay="false" data-autoplay-timeout="3000" data-smart-speed="1000" data-dots="true"--}}
{{--                             data-nav="false" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="false"--}}
{{--                             data-r-x-small-dots="true" data-r-x-medium="1" data-r-x-medium-nav="false" data-r-x-medium-dots="true"--}}
{{--                             data-r-small="1" data-r-small-nav="false" data-r-small-dots="true" data-r-medium="1"--}}
{{--                             data-r-medium-nav="false" data-r-medium-dots="true" data-r-large="1" data-r-large-nav="false"--}}
{{--                             data-r-large-dots="true" data-r-extra-large="1" data-r-extra-large-nav="false"--}}
{{--                             data-r-extra-large-dots="true">--}}
{{--                            <div class="single-testimonial">--}}
{{--                                <div class="item-qoute">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/qoute.png" alt="qoute">--}}
{{--                                </div>--}}
{{--                                <p>Printer took a galley offer type andscram--}}
{{--                                    aebled make type specimen arebook--}}
{{--                                    of type and scrambled itterfacte--}}
{{--                                    make a type spen book</p>--}}
{{--                                <div class="main-img">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/testimonial.jpg" alt="testimonial">--}}
{{--                                </div>--}}
{{--                                <ul class="item-rating">--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                </ul>--}}
{{--                                <div class="item-title">Evan Richard</div>--}}
{{--                            </div>--}}
{{--                            <div class="single-testimonial">--}}
{{--                                <div class="item-qoute">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/qoute.png" alt="qoute">--}}
{{--                                </div>--}}
{{--                                <p>Printer took a galley offer type andscram--}}
{{--                                    aebled make type specimen arebook--}}
{{--                                    of type and scrambled itterfacte--}}
{{--                                    make a type spen book</p>--}}
{{--                                <div class="main-img">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/testimonial.jpg" alt="testimonial">--}}
{{--                                </div>--}}
{{--                                <ul class="item-rating">--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                </ul>--}}
{{--                                <div class="item-title">Evan Richard</div>--}}
{{--                            </div>--}}
{{--                            <div class="single-testimonial">--}}
{{--                                <div class="item-qoute">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/qoute.png" alt="qoute">--}}
{{--                                </div>--}}
{{--                                <p>Printer took a galley offer type andscram--}}
{{--                                    aebled make type specimen arebook--}}
{{--                                    of type and scrambled itterfacte--}}
{{--                                    make a type spen book</p>--}}
{{--                                <div class="main-img">--}}
{{--                                    <img src="{{ asset('/') }}market24/img/figure/testimonial.jpg" alt="testimonial">--}}
{{--                                </div>--}}
{{--                                <ul class="item-rating">--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                    <li><i class="fas fa-star"></i></li>--}}
{{--                                </ul>--}}
{{--                                <div class="item-title">Evan Richard</div>--}}
{{--                            </div>--}}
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
    </section>

    <div class="modal fade" id="modalschedule" tabindex="-1" role="dialog" aria-labelledby="modalschedule" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalschedule">Service Request Form</h5>
{{--                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">--}}
{{--                        <span aria-hidden="true">&times;</span>--}}
{{--                    </button>--}}
                </div>
                <form action="{{ route('store.schedule') }}" method="post">
                <div class="modal-body">
                   @csrf
                        <div class="form-group">
                            <label for="mobile_number" >Mobile No</label>
                            <input type="text"  name="mobile_number" placeholder="Mobile No" class="form-control" id="mobile_number">
                        </div>
                        <div class="form-group">
                            <label for="city" >City</label>
                            <input type="text"  name="city" placeholder="City" class="form-control" id="city">
                        </div>

                        <div class="form-group">
                            <label for="zip_code">Zip Code</label>
                            <input type="text"  name="zip_code" placeholder="Zip Code" class="form-control" id="zip_code">
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea class="form-control" name="address" placeholder="Address" id="Address"></textarea>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date"  name="date" placeholder="Date" class="form-control" id="date">
                            </div>
                            <div class="form-group">
                                <label for="time">Time</label>
                                <input type="text"  name="time" placeholder="Time" class="form-control" >
                            </div>
                        </div>

                    <div class="form-group">
                        <label for="budget">Budget</label>
                        <input type="text"  name="budget" placeholder="Budget" class="form-control" id="budget">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </div>
                </form>
            </div>
        </div>
    </div>




@endsection

