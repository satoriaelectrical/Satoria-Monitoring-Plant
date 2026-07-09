<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield("title","Satoria Aneka Industri")</title>
    <meta name="description" content="@yield("content-header")" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset("assets/img/logo2.png")}}" />
    <link rel="stylesheet" href="{{asset("build/assets/css/app.bundle.css")}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />

    <!-- JQuery -->
    <script src="{{asset('assets/vendor/libs/jquery/jquery-3.7.1.min.js')}}"></script>

    <!-- Helpers -->
    <script src="{{asset("assets/vendor/js/helpers.js")}}"></script>

    <!-- Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->
    <script src="{{asset("assets/js/config.js")}}"></script>

{{--    datatables--}}
    <script src="{{asset('assets/vendor/libs/DataTables/datatables.js')}}"></script>
      @yield('title')
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('layouts.sidebar')
            @include('layouts.navbar')
            @yield('container')
            @include('layouts.footer')
        </div>
    </div>
    <!-- / Content -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{asset('assets/vendor/libs/jquery/jquery-3.7.1.min.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/vendor/libs/DataTables/datatables.js')}}"></script>

{{--    doesnt needed because is this a template dashboard--}}
    {{--    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>--}}

    <!-- Place this tag in your head or just before your close body tag. -->
{{--    <script async defer src="https://buttons.github.io/buttons.js"></script>--}}
</body>

</html>
