<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'>
    <link rel="stylesheet" href="{{ asset('/') }}/m24/newform/style.css">

    <script  src="{{ asset('/') }}/m24/newform/script.js"></script>
    <script type="text/javascript">
        /* Jquery Disable Button if Textarea is empty */

        $(document).ready(function () {
            $('input[type="button"]').attr('disabled', true);
            $('input[type="text"],input[type="radio"],textarea').on('keyup', function () {
                var textarea_value = $("#texta").val();
                var text_value = $('input[name="textField"]').val();
                if (textarea_value != '' && text_value != '') {
                    $('input[type="button"]').attr('disabled', false);
                } else {
                    $('input[type="button"]').attr('disabled', true);
                }
            });
        });
    </script>

</head>
<body  style="background-image:linear-gradient(to top, rgba(0,91,234,0.6), rgba(0,198,251,0.7)),  url('{{ asset('/') }}/m24/Login_v12/images/img-01--.jpg');">
<div class="row">
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-xs-12" style="position: absolute; display: block; margin: 0 auto; top: 15%; left: 50%; transform: translate(-50%);">



        <form method="post" action="{{route('member-register.store')}}" id="msform">
            @csrf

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
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- progressbar -->
            <ul id="progressbar">
                <li class="active">Personal Details</li>
                <li>Personal Shopper</li>
                <li>Account Setup</li>
            </ul>

            <!-- fieldsets -->
            <fieldset>
                <h2 class="fs-title">Personal Details</h2>
                <h3 class="fs-subtitle">Tell us something more about you</h3>
                <input type="text" name="full_name" placeholder="Full Name"/>
                <span class="text-danger">{{ $errors->has('full_name') ? $errors->first('full_name') : ''  }}</span>
                <input type="text" name="mobile_number" placeholder="Mobile No" />
                <span class="text-danger">{{ $errors->has('mobile_number') ? $errors->first('mobile_number') : ''  }}</span>
                <input type="text" name="email" placeholder="Email" />
                <span class="text-danger">{{ $errors->has('email') ? $errors->first('email') : ''  }}</span>
                <input type="button" name="next" class="next action-button" value="Next" />

            </fieldset>
            <fieldset>
                <h2 class="fs-title">Personal Shopper</h2>
                <h3 class="fs-subtitle">Your Personal Shopper Name</h3>
                <input type="text" name="assistant_name" placeholder="Assistant Name"/>
                <span class="text-danger">{{ $errors->has('assistant_name') ? $errors->first('assistant_name') : ''  }}</span>
                <h3 class="fs-subtitle">Interested Shopper Gender</h3>

                <label class="radio-inline">
                  <input type="radio" name="assistant_gender" value="male"> Male
                </label>
                <label class="radio-inline">
                  <input type="radio" name="assistant_gender" value="female"> Female
                </label><br><br>

                <span class="text-danger">{{ $errors->has('assistant_gender') ? $errors->first('assistant_gender') : ''  }}</span>

                <input type="button" name="previous" class="previous action-button-previous" value="Previous"/>
                <input type="button" name="next" class="next action-button" value="Next"/>

            </fieldset>
            <fieldset>
                <h2 class="fs-title">Create your account</h2>
                <h3 class="fs-subtitle">Fill in your credentials</h3>
                <input type="text" name="address" placeholder="Address"/>
                <span class="text-danger">{{ $errors->has('address') ? $errors->first('address') : ''  }}</span>

                <input type="password" name="password" placeholder="Password"/>
                <span class="text-danger">{{ $errors->has('password') ? $errors->first('password') : ''  }}</span>
                {{--                <input type="password" name="cpass" placeholder="Confirm Password"/>--}}
                <input type="button" name="previous" class="previous action-button-previous" value="Previous"/>
{{--                <input type="submit" name="submit" class="submit action-button" value="Submit"/>--}}
                <button type="submit" class="action-button ">Submit</button>
            </fieldset>
        </form>
    </div>
</div>
<!-- /.MultiStep Form -->
<!-- partial -->
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
{{--<script src='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js'></script>--}}
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.3/jquery.easing.min.js'></script>

<script  src="{{ asset('/') }}/m24/newform/script.js"></script>
     <script type="text/javascript">
            /* Jquery Disable Button if Textarea is empty */

            $(document).ready(function () {
                $('input[type="button"]').attr('disabled', true);
                $('input[type="text"],input[type="radio"],textarea').on('keyup', function () {
                    var textarea_value = $("#texta").val();
                    var text_value = $('input[name="textField"]').val();
                    if (textarea_value != '' && text_value != '') {
                        $('input[type="button"]').attr('disabled', false);
                    } else {
                        $('input[type="button"]').attr('disabled', true);
                    }
                });
            });
        </script>
</body>
</html>
