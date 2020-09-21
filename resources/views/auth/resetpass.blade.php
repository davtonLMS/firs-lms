@extends('layouts.Site')
@section('content')


    <div class="pt-lg-5 mt-lg-5">
        <div class="container">
{{--            <nav class="navbar d-none">--}}
{{--                <a class="navbar-brand mx-auto" href="dist/index.html">--}}
{{--                    <img src="assets/img/davtonn.png" alt="" height="25"/>--}}
{{--                </a>--}}
{{--            </nav>--}}
            <div class="text-center">
                <div class="section-title font-weight-normal mb-3">{{ __('Reset Password') }}</div>
                <div class="row">
                    <div class="col-md-8 col-lg-5 col-xl-5 mx-auto" id="login-part">
                        <form class="p-md-5 p-4" id="admin_wrapper" action="{{ url('password/reset') }}" method="post">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="form-group input--indent position-relative">
                                <div class="input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text">
                                            <span class="icon ion-md-mail"></span>
                                        </span>
                                    </span>
                                    <input id="email" placeholder="{{ __('E-Mail Address') }}" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group input--indent position-relative">
                                <div class="input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text">
                                            <span class="icon ion-md-lock"></span>
                                        </span>
                                    </span>
                                    <input id="password" placeholder="Password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                           </div>

                            <div class="form-group input--indent position-relative">

                                <div class="input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text">
                                            <span class="icon ion-md-lock"></span>
                                        </span>
                                    </span>
                                    <input id="password-confirm" placeholder="{{ __('Confirm Password') }}" type="password" class="form-control @error('password') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block mb-4">Sign In</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
