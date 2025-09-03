<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('hr/img/firfavicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/drop.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/dataTables.bootstrap4.min.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('hr/js/solid.js') }}"></script>
    <script defer src="{{ asset('hr/js/fontawesome.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('hr/css/credit.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/billing.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/file-upload-with-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/jquery.minicolors.css') }}">

    <!-- 1. Addchat css -->
{{--    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">


    @if(isset($course_staff) && $course_staff =='yes')
        <style>
            .form-control {
                font-size: 1rem;
                color: #B7B7B7;
            }
            .custom-select {
                color: #4F4F4F;
            }
            #learning_path_draft .modal-dialog {
                max-width: 440px !important;
            }
        </style>
    @endif

    @if(isset($preview_page) && $preview_page == 'yes')
        <link href="https://unpkg.com/video.js@7/dist/video-js.min.css" rel="stylesheet" />
    @endif

    @if(isset($webinarpage) && $webinarpage == 'yes')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
        <style type="text/css">
            .select2-container--default .select2-search--inline .select2-search__field{
                width: 100%!important;
            }
        </style>
    @endif
</head>

<body class="dashboard-body">
<!-- 2. AddChat widget -->
<div id="addchat_app" data-baseurl="<?php echo url('') ?>" data-csrfname="<?php echo 'X-CSRF-Token' ?>"
     data-csrftoken="<?php echo csrf_token() ?>"
></div>

<div class="top_nav">
    <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
            <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                <a class="navbar-brand px-4 mx-auto" href="#">
                    <img src="{{ asset( $company->logo ?? '' ) }}" class="mw-100" alt="Davton logo">
                </a>
            </div>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse p-3" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->firstname.' '.Auth::user()->lastname }}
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
        @if(isset($subscription) && is_object($subscription))
            <?php $days_expire = days_between(date('Y-m-d'), $subscription->enddate); ?>
                @if($days_expire < 15)

                    <a href="{{ url('hr/billing') }}" class="billing-wrapper" style="">
                        <div class="payment-alert alert alert-danger alert-dismissible fade show py-2 text-white font-14" role="alert">
                            <i class="fa fa-exclamation-triangle mr-2"></i>
                            Your subscription expires in {{ $days_expire }} days
                            <button type="button" class="close py-1" data-dismiss="alert" aria-label="Close">
                                <span class="font-14 mt-3" aria-hidden="true"><i class="fa fa-times"></i></span>
                            </button>
                        </div>
                    </a>
                @endif
        @endif

    <!-- Sidebar  -->
    @include('layouts.hr_sidebar')
    <!-- Page Content  -->
    @yield('content')

</div>


<!-- jQuery CDN - Slim version (=without AJAX) -->

<script src="{{ asset('hr/js/jquery.min.js') }}"></script>
<script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}" ></script>
<script src="{{ asset('site/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
{{--    <script src="{{ asset('site/vendors/owl.carousel/dist/owl.carousel.min.js') }}"></script>--}}
<script src="{{ asset('site/js/davton.js') }}"></script>
<script src="{{ asset('site/js/intlTelInput.js') }}"></script>
<script src="{{ asset('site/js/iziToast.js') }}"></script>
<script src="{{ asset('site/js/slick.js') }}"></script>
<script src="{{ asset('site/js/nav.js') }}"></script>

<!-- Bootstrap JS -->
{{--<script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>--}}


{{--<script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>--}}
{{--<script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>--}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>

 @if (Auth::check())
    <script>
        (function() {
            let timeout;

            // Time (in milliseconds) before logout: 10 minutes
            const logoutDelay = 10 * 60 * 1000;

            function resetTimer() {
                clearTimeout(timeout);
                timeout = setTimeout(logoutUser, logoutDelay);
            }

            function logoutUser() {
                const shouldLogout = confirm("You have been inactive for a while. Do you want to log out?");

                if (shouldLogout) {
                    // Redirect to logout route
                    window.location.href = "{{ route('logout') }}";
                } else {
                    // Optional: reset the inactivity timer if the user wants to stay
                    resetTimer();
                }
            }


            // Events that count as activity
            ['mousemove', 'keydown', 'scroll', 'click', 'touchstart'].forEach(event => {
                window.addEventListener(event, resetTimer);
            });

            // Start the timer initially
            resetTimer();
        })();
    </script>

    @endif
    
    <script>
        $('.pricing-select').niceSelect();

        $(document).ready(function() {
            // cal_price();
            function addCommas(nStr) {
                nStr += '';
                var x = nStr.split('.');
                var x1 = x[0];
                var x2 = x.length > 1 ? '.' + x[1] : '';
                var rgx = /(\d+)(\d{3})/;
                while (rgx.test(x1)) {
                    x1 = x1.replace(rgx, '$1' + ',' + '$2');
                }
                return x1 + x2;
            }

            function cal_price(){
                var planArray = {!! str_replace('&quot;', '', $plan) !!};

                size = $('#staff-size').val();
                plan = $('#payment-plan').val();
                currency = $('#currency').val();
                cost = 0;
                sign = '&#x20A6;';
                ex = 1
                plan_id = 0;

                console.log(plan)

                var annual_price = 0;
                var biannual_price = 0;
                var quarter_price = 0;

                for (i = 0; i < planArray.length; i++) {

                    if(size >= planArray[i].min && size <= planArray[i].max){
                        annual_price = planArray[i].annual * size;
                        biannual_price = planArray[i].biannual * size;
                        quarter_price = planArray[i].quarter * size;
                        plan_id = planArray[i].id;
                    }

                    if(plan === 'annual'){
                        price = annual_price;
                        term = 'annually'
                    } else if(plan === 'biannual'){
                        price = biannual_price;
                        term = 'bi-annually'
                    } else {
                        price = quarter_price;
                        term = 'quarterly'
                    }
                }

                if (currency === '1') {
                    sign = '&#x24;'
                    ex = 0.0026
                }
                if (currency === '2'){
                    sign = 'C&#x24;'
                    ex = 0.0034
                }
                if (currency === '3'){
                    sign = '&#x20A6;'
                    ex = 1
                }

                cost = price * ex

                $('#plan_cost').val(cost)
                $('#plan_id').val(plan_id)
                $('.paying').val(cost)
                $('#total-cost').html('Your licence cost '+ sign + addCommas(cost) + ' ' + term)
            }

            $('#staff-size').on('input', function(){
                cal_price();
            })

            $('#payment-plan').on('change', function(){
                cal_price();
            })

            $('#currency').on('change', function(){
                cal_price();
            })

            $(".curr .current").on('DOMSubtreeModified', function () {
                $(this).addClass($(this).html())
                // if ($(this).html() == 'USD')
                //   (alert('uy'))
            });
        })

        function validate(evt) {
            var theEvent = evt || window.event;

            // Handle paste
            if (theEvent.type === 'paste') {
                key = event.clipboardData.getData('text/plain');
            } else {
                // Handle key press
                var key = theEvent.keyCode || theEvent.which;
                key = String.fromCharCode(key);
            }
            var regex = /[0-9]|\./;
            if( !regex.test(key) ) {
                theEvent.returnValue = false;
                if(theEvent.preventDefault) theEvent.preventDefault();
            }
        }
    </script>


<!-- 3. AddChat JS -->
<!-- Modern browsers -->
{{--<script type="module" src="{{ asset('assets/addchat/js/addchat.min.js') }}"></script>--}}
{{--<script nomodule src="{{ asset('assets/addchat/js/addchat-legacy.min.js') }} "></script>--}}
@include('layouts.firebasepush')
</body>
@include('layouts.notify')
</html>
