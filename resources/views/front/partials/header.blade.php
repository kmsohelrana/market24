<header class="header">
    <div id="rt-sticky-placeholder"></div>
    <div id="header-menu" class="header-menu menu-layout1 pd-x-35" style="position: absolute;">
        <div class="container-fluid">
            <div class="row d-flex align-items-center">
                <div class="col-lg-2">
                    <div class="logo-area">
                        <a href="{{ route('index') }}" class="temp-logo">
                            <img src="{{ asset('/')}}market24/img/main-logo.png" alt="Market24" class="img-fluid">
                        </a>
                    </div>
                </div>
                <div class="col-lg-10 d-flex justify-content-end position-static">
                    <nav id="dropdown" class="template-main-menu mt-2">
                        <ul>
                            <li>
                                <a href="{{ route('index') }}">Home</a>
                            </li>
                            <li>
                                <a href="#">About</a>
                                <ul class="dropdown-menu-col-1">
                                    @foreach($pages as $page)
                                        <li>
                                            <a href="{{ route('page.details',['id'=>$page->id,'slug'=>$page->slug]) }}">{{ $page->page_title }}</a>
                                        </li>
                                    @endforeach
                                        <li>
                                            <a href="{{ url('/faq') }}">FAQ</a>
                                        </li>
                                </ul>
                            </li>
                            <div class="col-6- header-action-layout1 d-flex justify-content-end position-static mt-2">
                                    <li class="header-btn">
                                        <a href="{{url('cart')}}" class="btn btn-info" >
                                            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Cart <span class="badge badge-pill badge-danger">{{ Cart::getTotalQuantity() }}</span>
                                        </a>
                                    </li>
                                @guest
                                        <li class="header-btn">
                                            <a href="{{ url('/login') }}" class="btn btn-success">Login <i class="fas fa-long-arrow-alt-right"></i></a>
                                        </li>
                                        <li class="header-btn">
                                            <a href="{{ url('/member-form') }}" class="btn btn-success">Become a member <i class="fas fa-long-arrow-alt-right"></i></a>
                                        </li>
                                    @endguest

                                    @auth
                                        <li class="header-btn">
                                            <a href="#" class="btn btn-success">{{ Auth::user()->assistant_name }} <i class="fas fa-long-arrow-alt-right"></i></a>
                                        </li>
                                        <li class="header-btn">
                                            {{--                                    <a href="#" class="item-btn">{{ Auth::user()->name }}<i class="fas fa-long-arrow-alt-right"></i></a>--}}
                                            <a class="btn btn-primary" href="{{ route('logout') }}"
                                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                                {{ __('Logout') }}
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        </li>
                                    @endauth
                            </div>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
