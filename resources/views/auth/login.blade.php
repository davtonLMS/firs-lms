@extends('layouts.Site')
@section('content')


<div class="pt-lg-5 mt-lg-5">
    <div class="container">
        {{-- <nav class="navbar d-none">--}}
        {{-- <a class="navbar-brand mx-auto" href="dist/index.html">--}}
        {{-- <img src="assets/img/davtonn.png" alt="" height="25"/>--}}
        {{-- </a>--}}
        {{-- </nav>--}}
        <div class="text-center">
            <div class="section-title font-weight-normal mb-3">Account Login</div>
            <div class="row">
                <div class="col-md-8 col-lg-5 col-xl-5 mx-auto" id="login-part">
                    <p>Please enter your login details:</p>
                    <form class="p-md-5 p-4" id="admin_wrapper" action="{{ route('login') }}" method="post">
                        @csrf
                        <div class="form-group input--indent position-relative">
                            <div class="input-group"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-mail"></span></span>
                                </span>
                                <input name="email" class="form-control" type="text" placeholder="Enter your email" />
                            </div>
                        </div>

                        <div class="input-group">
                            <span class="input-group-prepend">
                                <span class="input-group-text">
                                    <span class="icon ion-md-lock">
                                    </span>
                                </span>
                            </span>
                            <input class="form-control" name="password" type="password" placeholder="Password" />
                        </div>

                        <p class="text-right mt-3">
                            <a href="#" class="mt-3 reset-password--color" id="forgot-pwd">Forgot Password?</a>
                        </p>







                        {{-- <div class="form-group mt-4 mb-4">--}}
                        {{-- <div class="captcha">--}}
                        {{-- <span>{!! captcha_img() !!}</span>--}}
                        {{-- <button type="button" class="btn btn-danger" class="reload" id="reload">--}}
                        {{-- &#x21bb;--}}
                        {{-- </button>--}}
                        {{-- </div>--}}
                        {{-- </div>--}}
                        {{-- <div class="form-group mb-4">--}}
                        {{-- <input id="captcha" type="text" class="form-control" placeholder="Enter Captcha" name="captcha">--}}
                        {{-- </div>--}}




                        {{-- <a href="../dash/index.html" class="btn btn-primary btn-block mb-4">Sign In</a>--}}
                        <button type="submit" class="btn btn-primary btn-block mb-4">Sign In</button>
                    </form>
                </div>

                <div class="col-md-8 col-lg-5 col-xl-5 mx-auto" id="forgot-part" style="display: none;">
                    <p>Please enter your email address:</p>
                    <form class="p-md-5 p-4" action="{{ url('password/email') }}" method="post">
                        @csrf
                        <div class="form-group input--indent position-relative">
                            <div class="input-group">
                                <span class="input-group-prepend">
                                    <span class="input-group-text">
                                        <span class="icon ion-md-mail"></span>
                                    </span>
                                </span>
                                <input class="form-control" name="email" type="text" placeholder="Enter your email" />
                             <span class="position-absolute" style="top: 10px;right:10px;" id="change"><i class="bi bi-eye" id="icon"></i></span>

                            </div>
                        </div>

                        <button type="submit" id="submit_old" class="btn btn-primary btn-block mt-5 mb-4">Submit</button>

                        <p class="text-center">
                            <a href="#" class="mt-3 reset-password--color" id="back-login">
                                < Back to Login</a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#change").on('click', function(event) {
        event.preventDefault();
        let $password = $("#password");
        let isPassword = $password.attr('type') === 'password';
        $password.attr('type', isPassword ? 'text' : 'password');
        $('#icon').attr("class", isPassword ? 'bi bi-eye-slash' : 'bi bi-eye')
    });
</script>
@endsection