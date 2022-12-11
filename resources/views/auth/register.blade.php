@extends('layouts.Site')
@section('content')
{{--    <style>--}}
{{--        .container {--}}
{{--            max-width: 500px;--}}
{{--        }--}}
{{--        .reload {--}}
{{--            font-family: Lucida Sans Unicode--}}
{{--        }--}}
{{--    </style>--}}
    <div class="auth-container">
        <div class="container">
            <nav class="navbar">
                <a class="navbar-brand mx-auto" href="{{ url('home') }}">
                    <img src="{{ asset('assets/img/davtonn.png') }}" alt="" height="25"/>
                </a>
            </nav>
            <div class="text-center pt-4">
                <div class="section-title font-weight-normal mb-3">Get started for free today</div>
                <div class="row">
                    <div class="col-md-8 col-lg-5 col-xl-5 mx-auto">
                        <p>
                            Start your free 14-day trial and access all DavtonLMS features without spending a cent.
                        </p>
                        <form action="{{ route('register') }}" method="post" >
                            @csrf
                            <div id="company_form">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-person"></span>
                                            </span>
                                        </span>
                                        <input class="form-control"  type="text" placeholder="Fullname" name="name" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-at"></span>
                                            </span>
                                        </span>
                                        <input class="form-control"  type="email" name="email" value="@if(isset($_GET['email'])){{ $_GET['email'] }}@endif" placeholder="Email" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-business"></span>
                                            </span>
                                        </span>
                                        <input class="form-control"  name="company_name" type="text" placeholder="Company Name" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <input id="phone3" type="tel"  name="phone" class="form-control phone w-100" style="background:#fff" placeholder="Contact No.">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-lock"></span>
                                            </span>
                                        </span>
                                        <input class="form-control"  name="password" minlength="6" type="password" placeholder="Password" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-lock"></span>
                                            </span>
                                        </span>
                                        <input class="form-control"  name="password_confirmation" minlength="6" type="password" placeholder="Confirm Password" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-globe"></span>
                                            </span>
                                        </span>
                                        <input class="form-control" name="domain"  type="text" placeholder="Domain Name" title="Enter a domain name that will serve as your customized url" data-toggle="tooltip" data-placement="left"/>
                                        <input class="form-control" type="text" placeholder=".davtonlms.com" disabled />
                                    </div>
                                </div>
                                <div class="form-group text-left">
                                    <label>I have a Partner/ Promo code</label>
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input" id="yes" type="radio" name="have_promo_code" value="yes" />
                                                <label class="custom-control-label" for="yes">Yes, I have</label>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input" id="no" type="radio" name="have_promo_code" value="no" />
                                                <label class="custom-control-label" for="no">No, I don’t</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" style="display: none" id="codeBox">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md">&nbsp;&nbsp;&nbsp;</span>
                                            </span>
                                        </span>
                                        <input class="form-control" type="text" placeholder="Enter Code" />
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <strong>ReCaptcha:</strong>
                                            <div class="g-recaptcha" data-sitekey="{{ $google_recaptcha_key }}"></div>
{{--                                            @if ($errors->has('g-recaptcha-response'))--}}
{{--                                                <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>--}}
{{--                                            @endif--}}
                                        </div>
                                    </div>
                                </div>


{{--                                <div class="form-group mt-4 mb-4">--}}
{{--                                    <div class="captcha">--}}
{{--                                        <span>{!! captcha_img() !!}</span>--}}
{{--                                        <button type="button" class="btn btn-danger reload" id="reload">--}}
{{--                                            &#x21bb;--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="form-group mb-4">--}}
{{--                                    <input id="captcha" type="text" class="form-control" placeholder="Enter Captcha" name="captcha">--}}
{{--                                </div>--}}



                                <div class="form-group pt-4">
{{--                                    <a href="../admin/init_setup.html" class="btn btn-primary btn-block" type="submit">Sign Up</a>--}}
                                    <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
