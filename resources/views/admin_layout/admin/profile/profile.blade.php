@extends('admin_layout.master')
@section('title','Profile')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    {{--<div class="col-sm-6">
                        <h1>Fixed Layout</h1>
                    </div>--}}
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            {{--                            <li class="breadcrumb-item"><a href="#">Layout</a></li>--}}
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">

            <div class="row">

                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="card" style="height: 390px;">
                        <div class="card-header">
                            <h3 class="card-title">Update Profile</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>

                                {{--<button type="button" class="btn btn-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
                                    <i class="fas fa-times"></i>
                                </button>--}}
                            </div>
                        </div>
                        <div class="card-body">

                            <form action="{{ route('admin-profile.update') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row">
                                    <label for="name" class="col-sm-4 col-form-label offset-sm-1">Name</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="name" class="form-control" id="name" value="{{ $admin_profile->name }}" required>
                                        <input type="hidden" name="user_id" class="form-control" id="user_id" value="{{ $admin_profile->id }}">

                                        @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email" class="col-sm-4 col-form-label offset-sm-1">Email</label>
                                    <div class="col-sm-6">
                                        <input type="email" name="email" class="form-control" id="email" value="{{ $admin_profile->email }}" required>

                                        @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="image_url" class="col-sm-4 col-form-label offset-sm-1">Image</label>
                                    <div class="col-sm-6">
                                        <input type="file" name="image_url" id="image_url" accept="image/*">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="view_image" class="col-sm-4 col-form-label offset-sm-1"></label>
                                    <div class="col-sm-6">
                                        <img id="img" src="{{ url('uploads/images/',$admin_profile->image_url) }}" alt="" width="80">
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label for="" class="col-sm-4 col-form-label offset-sm-1"></label>
                                    <div class="col-sm-6">
                                        <button class="btn btn-success btn-sm" type="submit">Update</button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="card" style="height: 390px;">
                        <div class="card-header">
                            <h3 class="card-title">Update Password</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>

                                {{--<button type="button" class="btn btn-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
                                    <i class="fas fa-times"></i>
                                </button>--}}
                            </div>
                        </div>
                        <div class="card-body">

                            <form action="{{ route('admin-password.update') }}" method="post">
                                @csrf

                                <div class="form-group row">
                                    <label for="oldPassword" class="col-sm-4 col-form-label offset-sm-1">Old Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" name="old_password" class="form-control" id="oldPassword" value="{{ old('old_password') }}" placeholder="Old Password" required>

                                        @error('old_password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="newPassword" class="col-sm-4 col-form-label offset-sm-1">New Password </label>
                                    <div class="col-sm-6">
                                        <input type="password" name="new_password" class="form-control" id="newPassword" value="{{ old('new_password') }}" placeholder="New Password" required>

                                        @error('new_password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="newPasswordConfirmation" class="col-sm-4 col-form-label offset-sm-1">Confirm Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" name="new_password_confirmation" class="form-control" id="newPasswordConfirmation" value="{{ old('new_password_confirmation') }}" placeholder="Confirm Password" required>

                                        @error('confirm_password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-4 col-form-label offset-sm-1"></label>
                                    <div class="col-sm-6">
                                        <button type="submit" class="btn btn-success btn-sm">Update</button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection

@section('script')
    <script>

        $('*[required]').each(function () {
            var label = $("label[for='" + $(this).attr('id') + "']");
            var red_star = ' <span class="text-danger">*</span>'
            label.append(red_star);
        });

        $('#image_url').on('change',function (img) {
            var fileInput=this;
            if (fileInput.files[0]) {
                var reader=new FileReader();
                reader.onload=function (img) {
                    $('#img').attr('src',img.target.result);
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        });
    </script>
@endsection