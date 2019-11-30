<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin | @yield('title')</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/plugins/datatables/dataTables.bootstrap4.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('/') }}assets/admin_layout/dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- PNotify -->
    <link href="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.css')}}" rel="stylesheet">
    <link href="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.buttons.css')}}" rel="stylesheet">
    <link href="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.nonblock.css')}}" rel="stylesheet">



    <style>
        .user-image{
            padding: 15px 0px;
            text-align: center;
            margin-top: -8px;
        }

        .user-image img{
            width: 120px;
            border-radius: 50%;
            border: 3px solid #fddd;
        }
        .card-header {
            border-bottom: 2px solid #800800;
        }
        span[class="help-block"]{
            color: red!important;
        }

        /*customize*/
        .sidebar-dark-primary {
            background-color: #0A1D33!important;
        }
        .navbar-white {
            background-color: #0E2640;
        }
        .navbar-light .navbar-nav .nav-link {
            color: #fff;
        }
        .nav-sidebar .nav-item>.nav-link {
            background: #fff;
            color: #06182D;
        }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active {
            color: #FFF;
            background-color: #0E2640;
        }
        .navbar-light .navbar-nav .nav-link:focus, .navbar-light .navbar-nav .nav-link:hover {
            background: #FE4D3C;
            color: #fff;
        }
        input[type="file"]{
            height: 45px!important;
        }
    </style>
    @yield('style')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Site wrapper -->
<div class="wrapper">

@include('admin_layout.partials.header')
@include('admin_layout.partials.sidebar')
@yield('content')
@include('admin_layout.partials.footer')


<!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{ asset('/') }}assets/admin_layout/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('/') }}assets/admin_layout/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('/') }}assets/admin_layout/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- DataTables -->
<script src="{{ asset('/') }}assets/admin_layout/plugins/datatables/jquery.dataTables.js"></script>
<script src="{{ asset('/') }}assets/admin_layout/plugins/datatables/dataTables.bootstrap4.js"></script>

<!-- FastClick -->
<script src="{{ asset('/') }}assets/admin_layout/plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('/') }}assets/admin_layout/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('/') }}assets/admin_layout/dist/js/demo.js"></script>

<!-- PNotify -->
<script src="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.js')}}"></script>
<script src="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.buttons.js')}}"></script>
<script src="{{asset('assets/admin_layout/plugins/pnotify/dist/pnotify.nonblock.js')}}"></script>
<script>
    $(function () {
        $(".dataTable").DataTable();
        /*$('.dataTable2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
        });*/
    });
</script>

<script>
    toaster_notification();
    function toaster_notification() {
        $.ajax("{{route('get_toaster_notification')}}")
            .done(function (data) {
                if (data) {
                    new PNotify(data);
                }
            })
    }
</script>


@yield('script')
</body>
</html>
