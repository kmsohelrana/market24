<style type="text/css">
    .home-banner-wrap{
        background: url('{{ asset('/')}}market24/img/figure/banner-bg.jpg');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center center;
        height: 100vh;
    }
    .search-sec{
        display: block !important;
        margin: 0 auto !important;
        position: absolute !important;
        top: 40%;
        left:50%;
        transform: translate(-50%);
        /*float: right;*/
    }
    .jack{
        height: 250px;
        position: absolute;
        top: 180px;
        left: -130px;
    }
    .jill{
        height: 250px;
        position: absolute;
        bottom: 0px;
        right: -130px;
    }
    .banner-bg{height: 85vh;}


@media only screen and (min-width: 1401px) and (max-width: 1922px){
     .jack {
          height: 280px;
          position: absolute;
          top: 100px;
          left: -130px;
      }
      .jill {
        height: 280px !important;
        position: absolute;
        bottom: 50px;
        right: -130px !important;
      }
      .search-sec {
        display: block !important;
        margin: 0 auto !important;
        position: absolute !important;
        top: 40%;
        left: 50%;
        transform: translate(-50%);
        /* float: right; */
      }

    .messages{
        position:absolute;
        z-index: 10;
        top: 100px !important;
        left: 160px !important;
    }

    .messages2{
        position:absolute;
        z-index: 10;
        bottom: 10px !important;
        right: 130px !important;
    }

}
    @media only screen and (min-width: 750px) and (max-width: 1400px) {
      .jack {
          height: 230px;
          position: absolute;
          top: 100px;
          left: -100px;
      }
      .jill {
        height: 230px !important;
        position: absolute;
        bottom: 50px;
        right: -100px !important;
      }
      .search-sec {
        display: block !important;
        margin: 0 auto !important;
        position: absolute !important;
        top: 30%;
        left: 50%;
        transform: translate(-50%);
        /* float: right; */
      }

    .messages{
        position:absolute;
        z-index: 10;
        top: 80px !important;
        left: 130px !important;
    }

    .messages2{
        position:absolute;
        z-index: 10;
        bottom: 50px !important;
        right: 110px !important;
    }
}

@media only screen and (min-width: 479px) and (max-width: 750px){

    .jack {
        height: 200px !important;
        position: absolute;
        top: 50px;
        left: -90px !important;
    }
    .jill {
        height: 200px !important;
        position: absolute;
        bottom: 0px;
        right: -95px !important;
      }
    .search-sec {
        display: block !important;
        margin: 0 auto !important;
        position: absolute !important;
        top: 30%;
        left: 50%;
        transform: translate(-50%);
        /* float: right; */
    }

    .messages{
        display: none;
    }
    .messages2{
        position:relative;
        z-index: 10;
        bottom: 200px;
        right: 200px;
        display: none;
    }
}

    @media only screen and (max-width: 480px){
      .jack {
          height: 180px;
          position: absolute;
          top: 50px;
          left: -80px;
      }
      .jill {
        height: 180px !important;
        position: absolute;
        bottom: 0px;
        right: -75px !important;
      }
      .search-sec {
        display: block !important;
        margin: 0 auto !important;
        position: absolute !important;
        top: 30%;
        left: 50%;
        transform: translate(-50%);
        /* float: right; */
      }

        .messages2{
            position:absolute;
            z-index: 10;
            bottom:0px !important;
            right: 90px !important;
            float: right;
            text-align: right;
        }

    }

  </style>

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.css">


<section class="home-banner-wrap">
    <!-- <img src="{{ asset('/')}}market24/img/figure/banner-bg.jpg" class="banner-bg" alt="Banner"> -->
    <!-- <div class="parallax-bg" id="scene">
        <img src="{{ asset('/')}}market24/img/figure/clip14.png" alt="img" data-depth="0.2">
    </div> -->
    <div id="Clouds">
        <div class="Cloud Foreground"></div>
        <div class="Cloud Background"></div>
    </div>



        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-8 col-xs-10 search-sec">
        @include('front.partials.search-box')
    </div>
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
        @guest
            <ul id="messages" class="messages"></ul>
            <script>
                var messages = ["Hi, I'm Jack", "Welcome to market24.com", "Please Tell Me How Can I Help You...??"]
                $('#messages').chatBubble({
                    messages: messages,
                    typingSpeed: 5000
                });
            </script>
            <img id="contact" src="{{ asset('/')}}market24/img/jack.png" class="jack wow animate slideInLeft" data-wow-offset="05" data-wow-iteration="1" data-wow-duration="1s" data-wow-delay=".5s"  alt="jack">


            <ul id="messages2" class="messages2"></ul>
            <script>
                var messages2 = ["Hi, I'm Jill", "Welcome to market24.com", "Please Tell Me How Can I Help You..??"]
                $('#messages2').chatBubble2({
                    messages2: messages2,
                    typingSpeed: 5000
                });
            </script>
            <img src="{{ asset('/')}}market24/img/jill.png" class="jill wow animate slideInRight" data-wow-offset="05" data-wow-iteration="1" data-wow-duration="1s" data-wow-delay="2s"  alt="jill">
        @endguest

    <div class="home-banner-content">
        <!-- <h1 class="item-title">What Are You Looking For</h1>
        <div class="item-subtitle">We Are Serving Home, Office &amp; Window Cleaning Since 1996</div>
        <div class="item-number"><i class="flaticon-call-answer"></i>Call Now: <span>+880 1674961086</span></div> -->
    </div>
</section>
@include('front.partials.productmodal')
<script>
    $(document).on('click', '#maximizeChat', function(e) {
    $("#contact").trigger('click');
});
</script>

