<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Nucleo Icons -->
    <link href="../admin/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../admin/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Material Dashboard CSS -->
    <link id="pagestyle" href="{{ asset('admin/css/material-dashboard.css') }}" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Your Custom CSS -->
    <link href="{{ asset('admin/css/custom.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<style>
    .main-panel {
        transition: margin-left 0.5s;
        margin-left: 260px; /* Adjust this value according to your sidebar width */
    }

    @media (max-width: 991px) {
        .main-panel {
            margin-left: 0;
        }
    }

</style>
<body>
<div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.inc.sidebar')

        <!-- Main Panel -->
        <div class="main-panel">
            <!-- Navbar -->
            @include('layouts.inc.adminnavbar')
            <!-- Include your admin navbar code here if necessary -->

            <!-- Content -->
            <div class="content">
                @yield('content')
            </div>

            <!-- Footer -->
            @if(Route::currentRouteName() == 'admin.index')
            <!-- @include('layouts.inc.adminfooter') -->
        @endif
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <!-- <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}" defer></script> -->
    <!-- Core JS -->
    <script src="{{ asset('admin/js/core/popper.min.js') }}" defer></script>
    <script src="{{ asset('admin/js/core/bootstrap.min.js') }}" defer></script>
    <!-- Plugins -->
    <script src="{{ asset('admin/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
    <script src="{{ asset('admin/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
    <script src="{{ asset('admin/js/plugins/chartjs.min.js') }}" defer></script>
    <!-- Your Custom Scripts -->
    <script src="../assets/js/material-dashboard.min.js?v=3.1.0"></script>
    @yield('scripts')
</body>
</html>
