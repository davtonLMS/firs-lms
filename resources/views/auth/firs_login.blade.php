<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Learning Management System</title>
    <link rel="shortcut icon" href="{{ asset('site/assets/img/firfavicon.png') }}">
    <!-- Bootstrap CDN -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: "Poppins", sans-serif;
        }

        .left-section {
            background-color: #b42f1e;
            /* Red background similar to the design */
            color: #fff;
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            align-items: center;
            position: relative;
            height: 100vh;
            padding: 20px;
        }

        .left-section2 {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .right-section {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            padding: 20px;
        }

        .form-container {
            max-width: 400px;
            width: 100%;
        }

        .form-container .btn {
            background-color: #b42f1e;
            color: #fff;
        }

        .button-red {
            font-family: Nunito Sans;
            font-size: 14px;
            font-weight: 600;
            line-height: 14px;
            text-align: left;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
            border-radius: 50px;
            background: #fff;
            color: #b42f1e;
            border: 1px solid white;
            font-family: Nunito Sans;
            font-size: 14px;
            padding: 5px;
        }

        .button-red-2 {
            font-family: Nunito Sans;
            font-size: 14px;
            font-weight: 600;
            line-height: 14px;
            text-align: left;
            color: #fff;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
            background: #b42f1e;
            border-radius: 50px;
            border: 1px solid white;
            border: 1px solid white;
            font-family: Nunito Sans;
            font-size: 14px;
            padding: 5px;
        }

        .flex-new {
            display: flex;
            position: absolute;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 50px;
            position: absolute;
            bottom: 80px;
            left: 10px;
        }

        .forgetpass {
            color: #b42f1e;
        }

        .mySlides {
            display: none;
        }

        .mySlidesImage {
            max-width: 800px;
            max-height: 100px;
        }

        .mySlidesImage img {
            vertical-align: middle;
            height: 400px;
        }

        .mySlidesImage1 {
            position: absolute;
            top: 200px;
            left: 35px;
            width: 90%;
        }

        /* Slideshow container */
        .slideshow-container {
            max-width: 900px;
            margin: auto;
        }

        /* Caption text */
        .text {
            color: #f2f2f2;
            font-size: 15px;
            position: absolute;
            bottom: 200px;
            width: 100%;
            left: 5px;
            text-align: center;
        }

        .text h5 {
            font-family: Nunito Sans;
            font-size: 14px;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: 0.2em;
            text-align: center;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
        }

        .text p {
            font-family: Nunito Sans;
            font-size: 18px;
            font-weight: 900;
            line-height: 28px;
            letter-spacing: 0.2em;
            text-align: center;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
        }

        .text2 {
            color: #f2f2f2;
            font-size: 15px;
            position: absolute;
            top: 50px;
            width: 100%;
            left: 5px;
            text-align: center;
        }

        .text2 h5 {
            font-family: Nunito Sans;
            font-size: 14px;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: 0.2em;
            text-align: center;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
        }

        .text2 p {
            font-family: Nunito Sans;
            font-size: 14px;
            font-weight: 400;
            line-height: 20px;
            letter-spacing: 0.2em;
            text-align: center;
            text-underline-position: from-font;
            text-decoration-skip-ink: none;
        }

        /* The dots/bullets/indicators */
        .dots-wrapper {
            text-align: center;
            position: absolute;
            bottom: 180px;
            left: 45%;
        }

        .dot {
            height: 8px;
            width: 25px;
            margin: 0 2px;
            background-color: #ffffff66;
            border-radius: 30%;
            display: inline-block;
            transition: background-color 0.6s ease;
        }

        .active {
            background-color: #fff;
        }

        /* Fading animation */
        .fade {
            animation-name: fade;
            animation-duration: 1.5s;
        }

        #change {
            right: 4px;
            background: transparent;
            border: 0;
            top: 5px;
        }

        .error-message {
            margin-bottom: 20px;
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            text-align: left;
        }

        .success-message {
            margin-bottom: 20px;
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            text-align: left;
        }

        @keyframes fade {
            from {
                opacity: 0.4;
            }

            to {
                opacity: 1;
            }
        }

        .logo-wrapper {
            width: 200px;
            height: 50px;
            opacity: 0px;
            margin-bottom: 40px;
        }

        /* On smaller screens, decrease text size */
        @media only screen and (max-width: 400px) {
            .text {
                font-size: 11px;
            }

            .dots-wrapper {
                bottom: 50px;
            }

            .flex-new {
                bottom: 10px;
            }

            .mySlidesImage1 {
                top: 130px;
            }

            .text {
                bottom: 150px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Left Section: Carousel -->
            <div class="col-md-6 left-section">
                <div class="">
                    <div class="slideshow-container">
                        <div class="mySlides fade">
                            <div class="mySlidesImage">
                                <img src="/firsassets/Group2.png" style="width: 100%" />
                            </div>
                            <div class="text">
                                <h5>ZACCH ADEDEJI, PHD ~ EXECUTIVE CHAIRMAN</h5>
                                <p> "Our Learning Management System is more than just a tool—it's an opportunity to grow, connect, and succeed together. By embracing it, we invest in our skills, our potential, and our shared vision for the future. Let’s make learning a cornerstone of our success." </p>
                            </div>
                        </div>
                        <div class="mySlides fade">
                            <div class="text2">
                                <h5>Mission</h5>
                                <p> We are committed to fair tax administration through responsive and accessible service in order to optimise revenue for national development. </p>
                            </div>
                            <div class="mySlidesImage mySlidesImage1">
                                <img src="{{ asset('firsassets/Group1-.png') }}" style="width: 100%" />
                            </div>
                        </div>
                        <div class="mySlides fade">
                            <div class="text2">
                                <h5>Mandate</h5>
                                <p> To assess, collect and account for revenue accruing to the Nigerian Federation, and administer relevant tax laws. </p>
                            </div>
                            <div class="mySlidesImage mySlidesImage1">
                                <img src="{{ asset('firsassets/Group3.png') }}" style="width: 100%" />
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="dots-wrapper">
                        <span class="dot"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                </div>
                <div class="flex-new">
                    <button disabled="disabled" class="button-red">Tax Reforms</button>
                    <button disabled="disabled" class="button-red-2">Audit</button>
                    <button disabled="disabled" class="button-red">Compliance</button>
                    <button disabled="disabled" class="button-red-2">VAT</button>
                    {{-- <button disabled="disabled" class="button-red">Customs duty</button>--}}
                    {{-- <button disabled="disabled" class="button-red-2">Levy</button>--}}
                    <button disabled="disabled" class="button-red">Tax return</button>
                    <button disabled="disabled" class="button-red-2">Credit</button>
                    <button disabled="disabled" class="button-red">Taxpayer</button>
                    <button disabled="disabled" class="button-red-2"> Corporate tax </button>
                    <button disabled="disabled" class="button-red">Interest</button>
                    <button disabled="disabled" class="button-red-2">Filing</button>
                    <button disabled="disabled" class="button-red">Tax lien</button>
                    <button disabled="disabled" class="button-red-2">Net income</button>
                    <button disabled="disabled" class="button-red">Tariff</button>
                    <button disabled="disabled" class="button-red-2"> Revenue service </button>
                    <button disabled="disabled" class="button-red">Liability</button>
                    <button disabled="disabled" class="button-red-2">Exemption</button>
                </div>
            </div>
            <!-- Right Section: Login Form -->
            <div class="col-md-6 right-section" id="login-part">
                <div class="form-container">
                    <div class="logo-wrapper">
                        <img src="{{ asset('firsassets/logo.png') }}" alt="logo" style="width: 100%; height: 100%" />
                    </div>
                    <div class="mb-4">
                        <h5 class="text-start mb-4">Learn more. Be more. Do more.</h5>
                    </div>
                    <h3 class="text-start mb-4">Welcome Back! </h3>
                    <p class="text-start mb-4">Let's learn something new today</p>

                    @php
                        @if (config('app.env') == 'local')
                        <form action="{{ route('login') }}" method="post">
                            @csrf 
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input name="email" type="email" class="form-control" id="email" placeholder="" />
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <div class="position-relative">
                                    <input name="password" type="password" class="form-control" id="password" placeholder="" autocomplete="off" />
                                    <span class="position-absolute right-4 top-0" id="change"><i class="bi bi-eye" id="icon"></i></span>
                                </div>
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe" />
                                <label class="form-check-label" for="rememberMe">Remember Me</label>
                                <a href="#" class="float-right forgetpass" id="forgot-pwd">Forgot Password?</a>
                            </div>
                            <button type="submit" class="btn btn-block">Login</button>
                        </form>
                        @else
                        <a href="{{ $auth_url }}" class="btn btn-block">
                            Login with SSO
                        </a>
                        @endif
                    @endphp


                    @if (session('success'))
                        <div class="success-message">
                            <strong>Success:</strong> {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->has('oidc'))
                        <div class="error-message">
                            <strong>Authentication Error:</strong> {{ $errors->first('oidc') }}
                        </div>
                    @endif
                </div>
            </div>


            <div class="col-lg-6 right-section" id="forgot-part" style="display: none;">
                <!-- <div class="row mx-auto">
                    <h3 class="text-center col-md-12" style="color:#484747">Forgot Password</h3>
                    <form class="p-md-5 p-4 col-md-12" id="admin_wrapper" action="{{ url('password/email') }}" method="post">
                        @csrf
                        <div class="form-group input--indent position-relative">
                            <img src="{{ asset('hr/img/email.svg') }}" style="width: 16px" class="field--img" alt="email field" />
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
                        </div>

                        <button type="submit" class="btn btn-green btn-block mt-5 mb-4">Submit</button>

                        <p class="text-center">
                            <a href="#" class="mt-3 reset-password--color" id="back-login">
                                < Back to Login</a>
                        </p>

                    </form>
                </div> -->
                <div class="form-container">
                    <div class="logo-wrapper">
                        <img src="{{ asset('firsassets/logo.png') }}" alt="logo" style="width: 100%; height: 100%" />
                    </div>
                    <div class="mb-4">
                        <h5 class="text-start mb-4">Learn more. Be more. Do more.</h5>
                    </div>
                    <h3 class="text-start mb-4">Welcome Back!</h3>
                    <p class="text-start mb-4">Let's learn something new today</p>
                    <form id="admin_wrapper" action="{{ url('password/email') }}" method="post">
                        @csrf
                        <div class="form-group input--indent position-relative">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
                        </div>

                        <button type="submit" class="btn btn-green btn-block mt-5 mb-4">Submit</button>

                        <p class="text-center">
                            <a href="{{ $auth_url }}" class="mt-3 forgetpass" id="back-login">
                                Back to Login</a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- jQuery and Bootstrap Bundle (JS) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="{{asset('/js/notify.js')}}"></script>
    <!-- jQuery Carousel Initialization -->

    <script>
        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Invalid Login Credentials',
            text: '{{ session('
            error ') }}',
            confirmButtonColor: '#b42f1e'
        });
        @endif

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('
            success ') }}',
            confirmButtonColor: '#b42f1e'
        });
        @endif
    </script>

    <script>
        // $(document).ready(function () {
        //   $("#carouselExampleCaptions").carousel({
        //     interval: 3000, // Carousel speed: 3 seconds
        //     pause: "hover",
        //   });
        // });
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let i;
            let slides = document.getElementsByClassName("mySlides");
            let dots = document.getElementsByClassName("dot");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active", "");
            }
            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " active";
            setTimeout(showSlides, 4000); // Change image every 2 seconds
        }

        $("#change").on('click', function(event) {
            event.preventDefault();
            let $password = $("#password");
            let isPassword = $password.attr('type') === 'password';
            $password.attr('type', isPassword ? 'text' : 'password');
            $('#icon').attr("class", isPassword ? 'bi bi-eye-slash' : 'bi bi-eye')
        });

        $("body").delegate("#forgot-pwd", "click", function(e) {
            e.preventDefault()
            $('#forgot-part').css('display', 'flex');
            $('#login-part').hide();
        })

        $("body").delegate("#back-login", "click", function(e) {
            e.preventDefault()
            $('#forgot-part').hide();
            $('#login-part').show();
        })
    </script>
</body>

</html>