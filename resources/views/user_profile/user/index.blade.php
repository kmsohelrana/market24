@extends('front.layouts.master')
@section('title','User Profile')
@section('content')
    <div class="container pb-5 mb-2 mb-md-3">
        <div class="row">
            <!-- Sidebar-->
           @include('user_profile.partials.sidebar')
            <!-- Content  -->
            <section class="col-lg-8">
                <!-- Toolbar-->
                @include('user_profile.partials.toolbar')
                <!-- Profile form-->
                <form action="{{ route('user-update') }}" method="post">
                    @csrf
                    <div class="bg-secondary rounded-lg p-4 mb-4">
                        <div class="media align-items-center"><img src="{{ asset('/') }}uploads/images/avater.png" width="90" alt="Susan Gardner">
                            <div class="media-body pl-3">
                                <button class="btn btn-light btn-shadow btn-sm mb-2" type="button"><i class="czi-loading mr-2"></i>Change avatar</button>
                                <div class="p mb-0 font-size-ms text-muted">Upload JPG, GIF or PNG image. 300 x 300 required.</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account-fn">Full Name</label>
                                <input class="form-control" name="full_name" type="text" id="account-fn" value="{{ $user->full_name }}">
                                <span class="text-danger">{{ $errors->has('full_name') ? $errors->first('full_name') : ''  }}</span>
                            </div>
                        </div>
{{--                        <div class="col-sm-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label for="account-ln">Assistant Name</label>--}}
{{--                                <input class="form-control" name="assistant_gender" type="text" id="account-ln" value="{{ $user->assistant_gender }}">--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account-assitant">Assitant Name</label>
                                <input class="form-control" name="assistant_name" type="text" id="account-assitant" value="{{ $user->assistant_name }}" required>
                                <span class="text-danger">{{ $errors->has('assistant_name') ? $errors->first('assistant_name') : ''  }}</span>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account-email">Email Address</label>
                                <input class="form-control" name="email" type="email" id="account-email" value="{{ $user->email }}" required>
                                <span class="text-danger">{{ $errors->has('email') ? $errors->first('email') : ''  }}</span>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account-phone">Mobile Number</label>
                                <input class="form-control" name="mobile_number" type="text" id="account-phone" value="{{ $user->mobile_number }}" required>
                                <span class="text-danger">{{ $errors->has('mobile_number') ? $errors->first('mobile_number') : ''  }}</span>

                            </div>
                        </div>
                        <div class="col-12">
                            <hr class="mt-2 mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">
{{--                                <div class="custom-control custom-checkbox d-block">--}}
{{--                                    <input class="custom-control-input" type="checkbox" id="subscribe_me" checked>--}}
{{--                                    <label class="custom-control-label" for="subscribe_me">Subscribe me to Newsletter</label>--}}
{{--                                </div>--}}
                                <button class="btn btn-primary mt-3 mt-sm-0" type="submit">Update Profile</button>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
