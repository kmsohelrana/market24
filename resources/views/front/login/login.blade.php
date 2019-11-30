<!DOCTYPE html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="{{ asset('/') }}/m24/Login_v12/images/icons/favicon.ico"/>
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/vendor/bootstrap/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/fonts/font-awesome-4.7.0/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/css/util.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('/') }}/m24/Login_v12/css/main.css">
    <!--===============================================================================================-->
</head>
<body>

<div class="limiter">
    <div class="container-login100" style="background-image: url('{{ asset('/') }}/m24/Login_v12/images/img-01.jpg');">
{{--    <div class="container-login100">--}}
        <div class="wrap-login100 p-t-190 p-b-30">
            <h1 style="text-align: center; color: #333a4a; font-weight: 700 !important; padding:0 0 25px">User Login</h1>
            <form action="{{ url('/login') }}" method="post" class="login100-form validate-form">

                @csrf
     <!--           <div class="login100-form-avatar">-->
     <!--               <img src="{{ asset('/') }}/m24/Login_v12/images/avatar-01.jpg" alt="AVATAR">-->
     <!--           </div>-->

     <!--           <span class="login100-form-title p-t-20 p-b-45">-->
					<!--	John Doe-->
					<!--</span>-->

                <div class="wrap-input100 validate-input m-b-10" data-validate = "Username is required">
                    <input class="input100" type="email" name="email" placeholder="User Email">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
							<i class="fa fa-user"></i>
						</span>
                </div>

                <div class="wrap-input100 validate-input m-b-10" data-validate = "Password is required">
                    <input class="input100" type="password" name="password" placeholder="Password">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
							<i class="fa fa-lock"></i>
						</span>
                </div>

                <div class="text-center w-full p-t-25 p-b-5">
                    <a href="#" class="txt1">
                        Forgot Username / Password?
                    </a>
                </div>

                <div class="text-center w-full">
                    <a class="txt1" href="{{ url('/member-form') }}">
                        Create new account
                        <i class="fa fa-long-arrow-right"></i>
                    </a>
                </div>

                <div class="container-login100-form-btn p-t-10">
                    <button class="login100-form-btn">
                        Login
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<!--===============================================================================================-->
<script src="{{ asset('/') }}/m24/Login_v12/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
<script src="{{ asset('/') }}/m24/Login_v12/vendor/bootstrap/js/popper.js"></script>
<script src="{{ asset('/') }}/m24/Login_v12/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
<script src="{{ asset('/') }}/m24/Login_v12/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
<script src="{{ asset('/') }}/m24/Login_v12/js/main.js"></script>
</body>
</html>
