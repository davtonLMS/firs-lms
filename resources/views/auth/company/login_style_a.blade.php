<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $company->name }}</title>
    <link rel="shortcut icon" href="{{ asset('hr/img/favicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('hr/js/solid.js') }}"></script>
    <script defer src="{{ asset('hr/js/fontawesome.js') }}"></script>
</head>

<body class="dashboard-body">

<div class="container px-0 mx-0" style="max-width: 100vw">
    <div class="row">
        <div class="col-lg-6 text-center border-right-lg d-flex align-items-center order-2 order-lg-1 login-bg" style="height: 100vh">
            <div class="p-md-5 p-4">
                <h3 class="" style="color:#fff; font-weight:600">{{ $company->headline }}</h3>

                <div class="font-weight-light">
                    <p class="text-white">{{ $company->body }}</p>
                </div>
            </div>

            <footer class="py-0 login-bg" style="position: absolute;bottom: 0;left: 0;width: 100%;" >
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 mx-auto">
                            <div class="nav flex-row text-center text-uppercase justify-content-center">
                                <li class="nav-item"><a class="nav-link text-white" href="javascript:">Terms Of Use</a></li>
                                <li class="nav-item"><a class="nav-link text-white" href="javascript:">Privacy Policy</a></li>
                                <li class="nav-item"><a class="nav-link text-white" href="javascript:">© {{ date('Y').' '.config('app.name') }} ALL RIGHTS RESERVED</a></li>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <div class="col-lg-6 align-items-center order-1 order-lg-2" id="login-part">
            <div class="row mx-auto">
                <div class="text-center col-md-12 mt-4 mt-lg-0">
                    <img src="{{ asset($company->logo) }}"  class="img-fluid mb-5" alt="davton learn" />
                </div>
                <h3 class="text-center col-md-12" style="color:#484747">Account Login</h3>
                <form class="p-md-5 p-4  col-md-12" id="admin_wrapper" action="" method="post">
                    @csrf
                    <div class="form-group input--indent position-relative">
                        <img src="{{ asset('hr/img/email.svg') }}"  class="field--img" alt="email field" style="width: 16px" />
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your Email">
                    </div>

                    <div class="form-group input--indent position-relative">
                        <img src="{{ asset('hr/img/password.svg') }}"  class="field--img" alt="email field" />
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your Password">
                    </div>

                    <button type="submit" class="btn btn-green btn-block mt-5 mb-4">Sign In</button>

                    <p class="text-center">
                        <a href="#" class="mt-3 reset-password--color" id="forgot-pwd">Forgot Password?</a>
                    </p>
                </form>
            </div>
        </div>

        <div class="col-lg-6 align-items-center order-1 order-lg-2" id="forgot-part" style="display: none;">
            <div class="row mx-auto">
                <div class="text-center col-md-12 mt-4 mt-lg-0">
                    <img src="{{ asset('hr/img/davtonlogo.svg') }}"  class="img-fluid mb-5" alt="davton learn" />
                </div>
                <h3 class="text-center col-md-12" style="color:#484747">Forgot Password</h3>
                <form class="p-md-5 p-4 col-md-12" id="admin_wrapper" action="" method="post">
                    @csrf
                    <div class="form-group input--indent position-relative">
                        <img src="{{ asset('hr/img/email.svg') }}"  style="width: 16px" class="field--img" alt="email field" />
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
                    </div>

                    <button id="submit" class="btn btn-green btn-block mt-5 mb-4">Submit</button>

                    <p class="text-center">
                        <a href="#" class="mt-3 reset-password--color" id="back-login">< Back to Login</a>
                    </p>

                </form>
            </div>
        </div>

    </div>
</div>

<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('hr/js/jquery.min.js') }}"></script>
<!-- Popper.JS -->
<script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}" ></script>
<!-- Bootstrap JS -->
<script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('hr/js/chart.js/dist/Chart.min.js') }}"></script>
<script src="{{ asset('hr/js/utility.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script>
    $("body").delegate("#forgot-pwd", "click", function(e){
        e.preventDefault()
        $('#login-part').hide();
        $('#forgot-part').css('display','flex');
    })

    $("body").delegate("#back-login", "click", function(e){
        e.preventDefault()
        $('#forgot-part').hide();
        $('#login-part').show();
    })

    $("body").delegate("#submit", "click", function(e){
        e.preventDefault()
        Swal.showLoading({
            title: 'Processing'
        })
        $.ajax({
            url: 'https://reqres.in/api/users',
            dataType: 'json',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify({'message':'-1'}),
            processData: false,
            success: function( data, textStatus, jQxhr ){
                Swal.fire({
                    title: 'Success!',
                    text: 'Your Request was successful. An email has been sent to you',
                    icon: 'success'
                })
                $('#forgot-part').hide();
                $('#login-part').show();
            },
            error: function( jqXhr, textStatus, errorThrown ){
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occured while processing request! Please try again',
                    icon: 'error'
                })
                $('#applyModal').modal('hide');
            }
        });
    })
</script>

</body>
@include('layouts.notify')
</html>
