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
                    <div class="flex-content"><small class="text-primary">Explore Davtonlms today</small>
                        <h4 class="mb-3">Davtonlms helps Onboard, promote employee growth</h4>
                        <p class="mb-3">
                            Launch your digital training portal in just few minutes with davtonlms. Onboard, promote employee growth, and orchestrate learning across all departments.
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
                        <div class="text-dark font-18">We’re eager to help both our partners and their customers. Every tech support engineer at iSpring has completed special training to resolve every customer issue as quickly and efficiently as possible.</div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="140" src="{{ asset('site/assets/img/screens/step-2.png') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">Customise your dashboard to taste</div>
                        <div class="text-dark font-18">We’re eager to help both our partners and their customers. Every tech support engineer at iSpring has completed special training to resolve every customer issue as quickly and efficiently as possible.</div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="110" src="{{ asset('site/assets/img/screens/step-3.png') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">Onboard Your Employees</div>
                        <div class="text-dark font-18">We’re eager to help both our partners and their customers. Every tech support engineer at iSpring has completed special training to resolve every customer issue as quickly and efficiently as possible.</div>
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
