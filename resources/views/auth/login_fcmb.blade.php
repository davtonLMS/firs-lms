<html lang="en">
<head>

        <meta charset="utf-8" />
        <title>FCMB E-Learning</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="FCMB E-Learning" name="description" />
        <meta content="FCMB E-Learning" name="FCMB" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="http://lms.fcmb.com/fcm/assets/images/favicon.ico">

        <!-- Bootstrap Css -->
        <link href="http://lms.fcmb.com/fcm/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="http://lms.fcmb.com/fcm/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="http://lms.fcmb.com/fcm/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

    </head>


    <body>

    <!-- <body data-layout="horizontal"> -->

        <div class="authentication-bg min-vh-100">
            <div class="bg-overlay bg-white"></div>
            <div class="container">
                <div class="d-flex flex-column min-vh-100 px-3 pt-4">
                    <div class="row justify-content-center my-auto">
                        <div class="col-md-8 col-lg-6 col-xl-4">

                            <div class="text-center  py-5">
                                <div class="mb-4 mb-md-5">
                                    <a href="/" class="d-block auth-logo">
                                        <img src="http://lms.fcmb.com/fcm/assets/images/FCMB-logo.png" alt="" class="auth-logo-dark">
                                        <img src="http://lms.fcmb.com/fcm/assets/images/FCMB-logo.png" alt="" class="auth-logo-light">
                                    </a>
                                </div>
                                <div class="mb-4">
                                    <h5>Welcome to FCMB E-Learning</h5>
                                </div>
                                <form action="" method="post">
                                    @csrf
{{--                                    <div class="form-floating form-floating-custom mb-3">--}}
{{--                                        <input type="text" class="form-control" id="input-username" name="email" placeholder="Enter User Name">--}}
{{--                                        <label for="input-username">Username</label>--}}
{{--                                        <div class="form-floating-icon">--}}
{{--                                            <i class="uil uil-users-alt"></i>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-floating form-floating-custom mb-3">--}}
{{--                                        <input type="password" class="form-control" id="input-password" name="password" placeholder="Enter Password">--}}
{{--                                        <label for="input-password">Password</label>--}}
{{--                                        <div class="form-floating-icon">--}}
{{--                                            <i class="uil uil-padlock"></i>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

                                    <div class="mt-3">
                                        <a class="btn btn-info w-100 loginbutton" href="/saml2/aad/login">Log In</a>
{{--                                        <button class="btn btn-info w-100 loginbutton" type="submit">Log In</button>--}}
                                    </div>

                                    <div class="mt-4">
                                        <a href="/" class="text-muted text-decoration-underline">Forgot password?</a>
                                    </div>
                                </form><!-- end form -->
                            </div>
                        </div><!-- end col -->
                    </div><!-- end row -->

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="text-center text-muted p-4">
                                <p class="mb-0">&copy; 2022 All Rights Reserved.</p>
                            </div>
                        </div><!-- end col -->
                    </div><!-- end row -->

                </div>
            </div><!-- end container -->
        </div>
        <!-- end authentication section -->

        <!-- JAVASCRIPT -->
{{--        <script src="{{ asset('fcm/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>--}}
{{--        <script src="{{ asset('fcm/assets/libs/metismenujs/metismenujs.min.js') }}"></script>--}}
{{--        <script src="{{ asset('fcm/assets/libs/simplebar/simplebar.min.js') }}"></script>--}}
{{--        <script src="{{ asset('fcm/assets/libs/feather-icons/feather.min.js') }}"></script>--}}

    </body>
</html>
