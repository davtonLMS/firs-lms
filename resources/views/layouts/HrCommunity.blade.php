<!DOCTYPE html>
<html>

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
        <meta name="description" content="DavtonLearn">
        <meta name="author" content="">
        <title>{{ $title ?? 'Davton LMS' }}</title>
        <link rel="shortcut icon" href="{{ asset('hr/img/favicon.png') }}">

        <!-- Bootstrap CSS CDN -->
        <link rel="stylesheet" href="{{ asset('hr/css/bulma.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/core.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/select2.min.css') }}">
        <!-- <link href="{{ asset('hr/css/materialdesignicons.min.css') }}" rel="stylesheet"> -->
        <link href="https://materialdesignicons.com/cdn/2.0.46/css/materialdesignicons.min.css" rel="stylesheet">
        <link href="{{ asset('hr/css/emojionearea.css') }}" rel="stylesheet">
        <!-- Our Custom CSS -->
        <link rel="stylesheet" href="{{ asset('hr/css/dropzone.min.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/stylee.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/blog.css') }}">

        <!-- Font Awesome JS -->
        <script src="{{ asset('hr/js/solid.js') }}" ></script>
        <script src="{{ asset('hr/js/fontawesome.js') }}" ></script>

        <!--LightBox -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/css/lightbox.min.css">
    </head>

    <body class="dashboard-body">

    @if(3636==34)
        <div class="top_nav">
            <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
            <div class="container-fluid dashboard_nav py-0">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <a class="navbar-brand py-0" href="#"><img src="{{ asset('hr/img/logo.svg') }}"  class="mt-2" alt="Davton logo" width="" /></a>
                    <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="nav navbar-nav ml-auto">

{{--                            <li class="nav-item px-md-1">--}}
{{--                                <a class="nav-link text-dark" href="message.html">--}}
{{--                                    <img src="{{ asset('hr/img/mail.svg') }}"  alt="Messages" class="mt-1">--}}
{{--                                </a>--}}
{{--                            </li>--}}

                            <li class="nav-item px-md-1">
                                <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                                    <img src="{{ asset('hr/img/notification.svg') }}"  alt="user name" class="">
                                </a>
                            </li>

                            <li class="nav-item dropdown pr-md-4 pl-2">
                                <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="py-1 px-2" style="border-radius: 3px; background-color: white; color: #14AD51">M</span>&nbsp; &nbsp; Hr247@asanta.com &nbsp;
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                                    <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
{{--                                    <a class="dropdown-item font-12" href="settings.html">Setting</a>--}}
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
            <div class="container-fluid dashboard_nav py-0" style="background-color: {{ $company->color ?? '' }};">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <a class="navbar-brand py-0" href="#">
                        <img src="{{ asset( $company->logo ?? '' ) }}" class="mt-2" alt="Davton logo" width="" /></a>
                    <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="nav navbar-nav ml-auto">

                            <li class="nav-item px-md-1">
                                <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                                    <img src="{{ asset('hr/img/notification.svg') }}" alt="user name" class="">
                                </a>
                            </li>

                            <li class="nav-item dropdown pr-md-4 pl-2">
                                <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->email }}&nbsp;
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
        <div class="" style="margin-top: 65px;z-index: 99999;width: 100%;">
            @if(isset($subscription) && is_object($subscription))
                <?php $days_expire = days_between(date('Y-m-d'), $subscription->enddate); ?>
                @if($days_expire < 15)
                    <div class="alert alert-danger alert-dismissible fade show py-2 text-white font-14" role="alert" style="background: #F44336;border: 0;border-radius: 0;">
                        <i class="fa fa-exclamation-triangle mr-2"></i>
                        Your subscription expires in {{ $days_expire }} days
                        <a href="{{ url('hr/billing') }}" class="alert-link text-white ml-3">Pay Now!</a>
                        <button type="button" class="close py-1" data-dismiss="alert" aria-label="Close">
                            <span class="font-14 mt-3" aria-hidden="true"><i class="fa fa-times"></i></span>
                        </button>
                    </div>
                @endif
            @endif

        </div>
            @if(Auth::user()->role->slug == 'hr')
                @include('layouts.hr_sidebar')
            @else
                @include('layouts.staff_sidebar')
            @endif
        <!-- Page Content  -->
            @yield('content')
        </div>


        <!-- jQuery CDN - Slim version (=without AJAX) -->
        <script src="{{ asset('hr/js/jquery.min.js') }}" ></script>
        <!-- Popper.JS -->
        <script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}"  ></script>
        <!-- Bootstrap JS -->
        <script src="{{ asset('hr/js/bootstrap.min.js') }}" ></script>

        <script src="{{ asset('hr/js/dropzone.js') }}" ></script>
        <script src="{{ asset('hr/js/intlTelInput.js') }}" ></script>
        @include('community.utilityjs')
        @include('community.modaluploaderjs')
{{--        <script src="{{ asset('hr/js/utility.js') }}" ></script>--}}
{{--        <script src="{{ asset('hr/js/modal-uploader.js') }}" ></script>--}}

        <script src="{{ asset('hr/js/select2.min.js') }}" ></script>
        <script src="{{ asset('hr/js/jquery.redirect.js') }}" ></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/js/lightbox.min.js" ></script>
        <script src="{{ asset('hr/js/emojionearea.js') }}" ></script>

    </body>

</html>
