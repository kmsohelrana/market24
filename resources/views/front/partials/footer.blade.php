<footer class="footer-wrap-layout2">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="footer-box-layout2">
                    <div class="footer-about">
                        <div class="footer-logo">
                            <a href="#"><img src="{{ asset('/')}}market24/img/logo-light.png" alt="logo"></a>
                        </div>
                        <p>We always deliver 100% customer are satisfaction and absolute quality work without any compromise.</p>
                        <div class="contact-type">
                            <ul>
                                <li><i class="fas fa-map-marker-alt"></i>11 Georgian Rd, 58/A Newyork City</li>
                                <li><i class="fas fa-phone-volume"></i><strong>+123-9666 1985</strong></li>
                                <li><i class="fas fa-envelope"></i>info@market24.com</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="footer-box-layout2 pd-lg-l-60 pd-lg-t-15">
                    <div class="footer-title">
                        <h3>About Us</h3>
                    </div>
                    <div class="footer-menu-box">
                        <ul class="footer-menu-list">
                            @foreach($pages as $page)
                                <li>
                                    <a href="{{ route('page.details',['id'=>$page->id,'slug'=>$page->slug]) }}">{{ $page->page_title }}</a>
                                </li>
                            @endforeach
                            <li>
                                <a href="{{ url('/faq') }}">FAQ</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
        <div class="copyright">Copyright © 2019 Market24 | Powered by <a href="http://enteridea.com/" target="_blank">EI</a> All Rights Reserved.</div>
    </div>
</footer>

{{--<div id="header-search" class="header-search">--}}
{{--    <button type="button" class="close">×</button>--}}
{{--    <form class="header-search-form">--}}
{{--        <input type="search" value="" placeholder="Type here........" />--}}
{{--        <button type="submit" class="search-btn">--}}
{{--            <i class="flaticon-magnifying-glass"></i>--}}
{{--        </button>--}}
{{--    </form>--}}
{{--</div>--}}
