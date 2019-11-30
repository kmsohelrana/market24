<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Supplier Center</title>
    <link type="text/css" rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/login/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/login/fonts/font-awesome/css/font-awesome.min.css">
    <link type="text/css" rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/login/fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800%7CPoppins:400,500,700,800,900%7CRoboto:100,300,400,400i,500,700">
    <link type="text/css" rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/login/css/style.css">
    <link rel="stylesheet" type="text/css" id="style_sheet" href="{{ asset('/') }}assets/admin_layout/login/css/skins/default.css">
    <style>
        .login-10 .info {
            margin: 0;
        }
        .login-10 .bg-img {
            background-size: 100% 100%;
        }
        .cc{
            color: #FF6C3C;
        }
        .cc-one{
            color: #06182D;
        }
    </style>

</head>
<body id="top">
<div class="page_loader"></div>
<div class="login-10">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-12 col-pad-0 bg-color-10 none-992  bg-img">
                <div class="info">
                    <h1 class="cc-one">Welcome to <span class="cc">My Supplier</span> Center</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type</p>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7 col-md-12 col-pad-0">
                <div class="form-section" style="margin-top: 15%">
                    <div class="logo">
                        <h1 class="cc-one"><b class="cc">My Supplier</b> Center</h1>
                        <p style="color: #2b2b2b;">Don't have an account? <a href="{{ route('user-register.create') }}" style="color: #1e7e34;">Sign Up</a></p>
                    </div>
                    <div class="login-inner-form">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group form-box">
                                <input type="email" name="email" class="input-text" value="{{ old('email') }}" placeholder="Email Address">
                                <i class="flaticon-mail-2"></i>
                                <span style="color: red;">{{ $errors->first('email') }}</span>
                            </div>
                            <div class="form-group form-box">
                                <input type="password" name="password"  class="input-text" value="{{ old('password') }}" placeholder="Password">
                                <i class="flaticon-password"></i>
                                <span style="color: red;">{{ $errors->first('password') }}</span>
                            </div>
                            <div class="checkbox clearfix">
                                <div class="form-check checkbox-theme">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember" style="color: #1b1e21;">
                                        Remember me
                                    </label>
                                </div>
                                {{--                                <a href="forgot-password-10.html" style="color: #1b1e21;">Forgot Password</a>--}}
                            </div>
                            <div class="form-group mb-0">
                                <button type="submit" class="btn-md btn-theme btn-block">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Login 10 end -->

<!-- External JS libraries -->
<script src="{{ asset('/') }}assets/admin_layout/login/js/jquery-2.2.0.min.js"></script>
<script src="{{ asset('/') }}assets/admin_layout/login/js/popper.min.js"></script>
<script src="{{ asset('/') }}assets/admin_layout/login/js/bootstrap.min.js"></script>
<!-- Custom JS Script -->

</body>
</html>
