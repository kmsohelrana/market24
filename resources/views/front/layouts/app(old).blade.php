<!doctype html>
<html class="no-js" lang="">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/')}}market24/img/favicon.png">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/normalize.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/main.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/bootstrap.min.css">
    <!-- MeanMenu CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/meanmenu.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/fontawesome-all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/animate.min.css">
    <!-- FlatIcon CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/font/flaticon.css">
    <!-- Select 2 CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/select2.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/magnific-popup.css">
    <!-- OwlCerousel CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/vendor/OwlCarousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ asset('/')}}market24/vendor/OwlCarousel/owl.carousel.min.css">
    <!-- Nivo Slider CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/vendor/slider/nivo-slider.css">

{{--    //for product page--}}
    <link rel="stylesheet" href="{{ asset('/')}}market24/vendor/noUiSlider/nouislider.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/style.css">
    <!-- Modernize js -->
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/jquery.datetimepicker.css">
    <script src="{{ asset('/')}}market24/js/modernizr-3.7.1.min.js"></script>
    <link rel="shortcut icon" href="{{ asset('/')}}market24/box/images/favicon.ico">
    <!--Plugin CSS-->
    <link href="{{ asset('/')}}market24/box/css/plugins.min.css" rel="stylesheet">
    <!--main Css-->
    <link href="{{ asset('/')}}market24/box/css/main.min.css" rel="stylesheet">
    <link href="{{ asset('/')}}market24/box/css/styles.css" rel="stylesheet">
      <!-- jQuery -->
    <script src="{{ asset('/')}}market24/box/js/plugins.min.js"></script>
    <script src="{{ asset('/')}}market24/box/js/common.js"></script>
    <link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('/')}}market24/css/jquery.chatbubble.min.css" type="text/css">
    <script src="http://code.jquery.com/jquery-3.1.1.slim.min.js"></script>
    <script src="{{ asset('/')}}market24/js/jquery.chatbubble.min.js"></script>
</head>

<body class="sticky-header">
<!--[if lte IE 9]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
<![endif]-->
<!-- ScrollUp Start Here -->
<a href="#wrapper" data-type="section-switch" class="scrollup">
    <i class="fas fa-angle-double-up"></i>
</a>
<!-- ScrollUp End Here -->
<div id="wrapper" class="wrapper- overflow-hidden">
    <!-- Add your site or application content here -->
    <!-- Header Area Start Here -->
    @include('front.partials.header')
    @yield('content')
<!-- Header Area End Here -->
    <!-- Banner Area Start Here -->
    <!-- Banner Area End Here -->
    <!-- Service Area Start Here -->
    <!-- Brand Area End Here -->
    <!-- Footer Area Start Here -->
{{--@include('front.partials.footer')--}}
    <!-- Footer Area End Here -->
    <!-- Search Box Start Here -->
    <!-- Search Box End Here -->
</div>
<!-- jquery-->




{{--<script src="js/main.js"></script>--}}


{{-------------------------------------------------}}

<script src="{{ asset('/')}}market24/js/jquery-3.3.1.min.js"></script>
<!-- Plugins js -->
<script src="{{ asset('/')}}market24/js/plugins.js"></script>
<!-- Popper js -->
<script src="{{ asset('/')}}market24/js/popper.min.js"></script>
<!-- Bootstrap js -->
<script src="{{ asset('/')}}market24/js/bootstrap.min.js"></script>
<!-- Pace Preloder js -->
{{--<script src="{{ asset('/')}}market24/js/pace.min.js"></script>--}}
<!-- MeanMenu js -->
<script src="{{ asset('/')}}market24/js/jquery.meanmenu.min.js"></script>
<!-- OwlCerousel js -->
<script src="{{ asset('/')}}market24/vendor/OwlCarousel/owl.carousel.min.js"></script>
<!-- Select 2 js -->
<script src="{{ asset('/')}}market24/js/select2.min.js"></script>
<!-- Magnific Popup js -->
<script src="{{ asset('/')}}market24/js/jquery.magnific-popup.min.js"></script>
<!-- Parallaxe js -->
<script src="{{ asset('/')}}market24/js/parallax.min.js"></script>
<!-- Nivo Slider js -->
<script src="{{ asset('/')}}market24/vendor/slider/js/jquery.nivo.slider.js"></script>
<script src="{{ asset('/')}}market24/vendor/slider/home.js"></script>
<!-- Main js -->
{{--product page--}}
<script src="{{ asset('/')}}market24/vendor/noUiSlider/nouislider.min.js"></script>
<!-- Wnumb Js -->
<script src="{{ asset('/')}}market24/js/wNumb.js"></script>

<script src="{{ asset('/')}}market24/js/jquery.datetimepicker.full.min.js"></script>
<!-- Validator js -->
<script src="{{ asset('/')}}market24/js/validator.min.js"></script>

{{--product Page end--}}
<!-- Main js -->
<script src="{{ asset('/')}}market24/js/main.js"></script>
@yield('script')

<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/5dbd5832154bf74666b724ce/default';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();
</script>
<!--End of Tawk.to Script-->
{{ TawkTo::widgetCode() }}
</body>
</html>
