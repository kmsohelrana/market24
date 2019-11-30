<header class="box-shadow-sm">
    <!-- Topbar-->
    <div class="topbar topbar-dark bg-dark">
        <div class="container">

            <div class="topbar-text text-nowrap d-none d-md-inline-block"><i class="czi-support"></i><span class="text-muted mr-1">Support</span><a class="topbar-link" href="tel:{{ $address->cell }}"> {{ $address->cell }}</a></div>
            <div class="cz-carousel cz-controls-static d-none d-md-block">
                <div class="cz-carousel-inner" data-carousel-options="{&quot;mode&quot;: &quot;gallery&quot;, &quot;nav&quot;: false}">
                    <div class="topbar-text">Free shipping for order over tk 300</div>
                    <div class="topbar-text">We return money within 30 days</div>
                    <div class="topbar-text">Friendly 24/7 customer support</div>
                </div>
            </div>
            <div class="ml-3 text-nowrap"><a class="topbar-link mr-4 d-none d-md-inline-block" href="#"><i class="czi-person"></i>Hi I am {{ Auth::user()->assistant_name }} your personal assistant </a>
                <div class="topbar-text dropdown disable-autohide"><a class="topbar-link dropdown-toggle" href="#" data-toggle="dropdown">{{ Auth::user()->full_name }}</a>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li>
                            <a class="dropdown-item pb-1" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->
    <div class="navbar-sticky bg-light">
        <div class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand d-none d-lg-block mr-3 flex-shrink-0" href="{{ route('index') }}" style="min-width: 10rem;">
                    <img style="height:50px" src="{{ asset('/')}}market24/img/main-logo.png" alt="Market24"/>
                </a>
                <a class="navbar-brand d-lg-none mr-2" href="{{ route('index') }}" style="min-width: 2.125rem;">
                    <img style="height:50px" src="{{ asset('/')}}market24/img/main-logo.png" alt="Market24"/>
                </a>

                <div class="input-group-overlay d-none d-lg-flex mx-4">
                    <form action="{{ url('/search') }}" method="get" style="width: 100%;">
                        <input class="form-control appended-form-control" type="text" name="q" placeholder="Search for products" style="width: 100%;">
                        <div class="input-group-append-overlay">
                            <button class="input-group-text" type="submit"><i class="czi-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">

                    <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
                        <div class="container">
                            <div class="collapse navbar-collapse" id="navbarCollapse3">
                                <!-- Search->

                                <!-- Products menu-->
                                <ul class="navbar-nav mega-nav pr-lg-2 mr-lg-2">
                                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle pl-0" href="#" data-toggle="dropdown"><i class="czi-view-grid mr-2"></i>Products</a>
                                        <div class="dropdown-menu px-2 pl-0 pb-4">
                                            <div class="row" style="width: 80vw;">
                                                {{--                                <div class="d-flex flex-wrap flex-md-nowrap row">--}}
                                                @foreach($category as $row)
                                                    <div class="py-2 px-5 col-lg-2 col-md-3" style="width: 15rem;">
                                                        <div class="widget widget-links">

                                                            <a class="d-block overflow-hidden rounded-lg mb-3" href="#">
                                                                {{--                                              <img src="{{ asset('/') }}cartzilla/img/shop/departments/01.jpg" alt="Shoes"/>--}}
                                                            </a>
                                                            <h6 class="font-size-base mb-2">{{ $row->name }}</h6>
                                                            @if($row->subCategory->count() >0)
                                                                @foreach($row->subCategory as $subCat)
                                                                    <ul class="widget-list">
                                                                        <li class="widget-list-item">
                                                                            <a class="widget-list-link" href="{{ route('subcat.show',['id'=>$subCat,'slug'=>$subCat->slug])  }}">{{ $subCat->name }}</a>
                                                                        </li>
                                                                    </ul>
                                                                @endforeach
                                                            @else
                                                                <ul class="widget-list">
                                                                    <li class="widget-list-item">
                                                                        <a class="widget-list-link" href="#">No Sub Category Found</a>
                                                                    </li>
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse3"><span class="navbar-toggler-icon"></span></button><a class="navbar-tool navbar-stuck-toggler ml-1 mr-2" href="#">
                        <div class="navbar-tool-icon-box"><i class="navbar-tool-icon czi-menu"></i></div>
                        <div class="navbar-tool-text ml-n3">Menu</div></a>
                    <a class="navbar-tool ml-1 ml-lg-0 mr-n1 mr-lg-2" href="{{ url('/user-profile') }}" >
                        <div class="navbar-tool-icon-box"><i class="navbar-tool-icon czi-user"></i></div>
                        <div class="navbar-tool-text ml-n2">My Profile</div></a>

                    <div class="navbar-tool dropdown ml-3">
                        <a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="{{ url('cart') }}">
                            <span class="navbar-tool-label">{{ Cart::getTotalQuantity() }}</span><i class="navbar-tool-icon czi-cart"></i></a>
                        <a class="navbar-tool-text" href="{{ url('cart') }}"><small>My Cart</small>tk {{ Cart::getTotal() }}</a>
                        <!-- Cart dropdown-->
                        <div class="dropdown-menu dropdown-menu-right" style="width: 20rem;">
                            <div class="widget widget-cart px-3 pt-2 pb-3">
                                <div style="height: 15rem;" data-simplebar data-simplebar-auto-hide="false">
                                    @foreach(Cart::getContent() as $product)
                                    <div class="widget-cart-item py-2 border-bottom">
                                        <a href="{{ route('remove',['id'=>$product->id]) }}"><span aria-hidden="true">&times;</span></a>
{{--                                        <button class="close text-danger" type="button" aria-label="Remove"><span aria-hidden="true">&times;</span></button>--}}
                                        <div class="media align-items-center"><a class="d-block mr-2" href="{{ url('cart') }}"><img width="64" src="{{ asset($product->attributes->image) }}" alt="{{ $product->name  }}"/></a>
                                            <div class="media-body">
                                                <h6 class="widget-product-title"><a href="{{ url('cart') }}">{{ $product->name }}</a></h6>
                                                <div class="widget-product-meta"><span class="text-accent mr-2">tk {{ $product->price }}</span><span class="text-muted">x {{ $product->quantity }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                        @endforeach
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center py-3">
                                    <div class="font-size-sm mr-2 py-2"><span class="text-muted">Subtotal:</span><span class="text-accent font-size-base ml-1">tk {{ Cart::getSubTotal() }}</span></div>
                                </div><a class="btn btn-primary btn-sm btn-block" href="{{ url('checkout') }}"><i class="czi-card mr-2 font-size-base align-middle"></i>Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
