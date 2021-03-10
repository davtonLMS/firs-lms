<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'Davton LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/favicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('staff/css/style.css') }}">

    <!-- Font Awesome JS -->
    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
</head>

<body class="dashboard-body">
@if(122==2)
<div class="top_nav">
    <img src="{{ asset('staff/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav py-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand py-0" href="#">
                <img src="{{ asset( $company->logo ?? '' ) }}" class="mt-2" alt="Davton logo" width="" />
            </a>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item px-md-1">
                        <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                            <img src="{{ asset('staff/img/notification.svg') }}" alt="user name" class="">
                        </a>
                    </li>

                    <li class="nav-item dropdown pr-md-4 pl-2">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
{{--                            <img src="{{ asset('images/tobi.jpg') }}" style="border-radius: 50%;width: 30px">&nbsp; &nbsp; --}}
                            {{ Auth::user()->email }}&nbsp; &nbsp;
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                            <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
                            <a class="dropdown-item font-12" href="{{ url('sf/setting') }}">Setting</a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>
@endif

<div class="top_nav">
    <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
            <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                <a class="navbar-brand px-4 mx-auto" href="#">
                    <img src="{{ asset( $company->logo ?? '' ) }}" class="mw-10" alt="Davton logo">
                </a>
            </div>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse p-3" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->email }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                            <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
                            <a class="dropdown-item font-12" href="{{ url('hr/setting') }}">Setting</a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>

<div class="wrapper">

    @include('layouts.staff_sidebar')
    <!-- Sidebar  -->

    @yield('content')
    <!-- Page Content  -->

</div>


<!-- jQuery CDN - Slim version (=without AJAX) -->
{{--<script src="{{ asset('staff/js/jquery.slim.js') }}"></script>--}}

<!-- jQuery CDN - Slim version (=without AJAX) -->
{{--<script src="{{ asset('staff/js/jquery.min.js') }}"></script>--}}
<!-- Popper.JS -->
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>--}}
<!-- Bootstrap JS -->
{{--<script src="{{ asset('staff/js/bootstrap.min.js') }}"></script>--}}
{{--<script src="{{ asset('staff/js/utility.js') }}"></script>--}}

</body>
{{--@include('layouts.notify')--}}
</html>
