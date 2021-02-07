@extends('layouts.Site')
@section('content')


    <div class="banner">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md order-md-3"><img class="img-fluid mx-auto d-block banner-img-full" src="{{ asset('site/assets/img/for-companies.png') }}" alt="For Companies" /></div>
                <div class="col-auto order-md-2">
                    <div class="banner-split"></div>
                </div>
                <div class="col-md flex-bottom order-md-1">
                    <div class="flex-content">
{{--                        <small class="text-primary">Explore Davtonlms today</small>--}}
                        <h4 class="mb-3">Customize and Scale up your employee development with DavtonLMS</h4>
                        <p class="mb-3">
                            Online digital training for employees has never been easier! Set up in a few minutes and get started on a journey of learning and development for all your employees.
                        </p>
                        <div class="form-group">
                            <a href="{{ url('signup') }}" class="btn btn-primary">Get started for free</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section bg-grey">
        <div class="container">
            <div class="section-title text-dark py-2">How DavtonLMS works</div>
            <div class="row reasons">
                <div class="col-md-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="150" src="{{ asset('site/assets/img/screens/step-1.png') }}" alt="Launch in a snap" /></div>
                        <div class="reason-title text-dark">Create an Account</div>
                        <div class="text-dark font-18">
                           - As the HR/Admin of the organization, you sign up and create an account.<br>
                           - Log in your company’s details as requested and create an account.<br>
                           - All your company’s activities over time will be logged in this account for you to access easily.<br>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="140" src="{{ asset('site/assets/img/screens/step-2.png') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">Customise your dashboard to taste</div>
                        <div class="text-dark font-18">
                            - Align your dashboard to the brand identity of your company.<br>
                            - Upload your company logo.<br>
                            - Choose your organization’s colour.<br>
                            - Choose your landing page and certificate style.<br>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="110" src="{{ asset('site/assets/img/screens/step-3.png') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">Onboard Your Employees</div>
                        <div class="text-dark font-18">
                            Get to work immediately by onboarding your employees to the LMS. Use Excel template for manual bulk upload or automate by integrating your active directory with Davton lms. You can do this by checking ‘Support’ on your dashboard or contacting us.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section pt-5 pb-3 bg-grey">
        <div class="">
            <div class="section-title">Join the thousands of people using DavtonLMS</div>
            <div class="testimonies">
                <div class="testimony-wrapper slick-center">
                    @foreach($testimony as $tes)
                        <div class="testimony">
                            <div class="testimony-text">{{ $tes->description }}</div>
                            <div class="testimony-user">
                                <div class="testimony-user-img">
                                    <img src="{{ showImg($tes->image) }}" alt="{{ $tes->name }}" />
                                </div>
                                <div class="testimony-user-details">
                                    <div class="testimony-user-name">{{ $tes->name }}</div>
                                    <div class="testimony-user-title">{{ $tes->link }}</div>
                                </div><a class="testimony-user-link" href="javascript:">
                                    <img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="scroll-slider" data-target=".testimony-wrapper">
                    <div class="scroll-slider-track"></div>
                    <div class="scroll-slider-thumb"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
