@extends('layouts.Site')
@section('content')

    <div class="banner-home">
        <div class="container">
            <div class="row">
                <div class="col-md-7 order-md-2">
                    <img class="img-fluid mx-auto banner-img d-lg-none" src="{{ asset('site/assets/img/banner_laptop.png') }}" alt="Davton Learn" />
                </div>

                <img class="img-fluid mx-auto baner-img d-none d-lg-block" style="position: absolute; right: 0;top: 100px" src="{{ asset('site/assets/img/banner_laptop.png') }}" alt="Davton Learn" />

                <div class="col-md-5 order-md-1">
                    <h1 class="mb-3 font-weight-bold font-40">Powering Modern LMS <br> and e-learning solutions <br>for Africa</h1>
                    <small class="text-primary">Explore Davton Lms today</small>
                    <p class="mb-3">
                        Create active online learning communities for your employees and effective learning programs in just a few minutes.
                    </p>
                    <div class="form-group">
                        <a href="{{ url('signup') }}" class="btn btn-primary">Get started for free</a>
                    </div>
                </div>
            </div>
            <p class="trusted-clients-heading">Some of Our Trusted Clients</p>
            <div class="trusted-clients">
                @foreach($clients as $cli)
                    <div class="client"><img src="{{ showImg($cli->image) }}" alt="{{ $cli->name }}" height="30" /></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="section section-gradient-white">
        <div class="container">
            <div class="section-title text-dark pt-3 mb-2">Why people choose Davtonlms</div>
            <div class="row reasons">
                @foreach($reasons as $rea)
                <div class="col-md-4">
                    <div class="reason text-center">
                        <div class="reason-img"><img width="60" src="{{ asset($rea->image) }}" alt="{{ $rea->name }}" /></div>
                        <div class="reason-title text-dark">{{ $rea->name }}</div>
                        <div class="text-dark">{{ $rea->description }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center">
                <a href="{{ url('signup') }}" class="btn btn-primary font-18">Start your free trial</a>
            </div>
        </div>
    </div>

    <div class="section bg-grey">
        <div class="container">
            <div class="section-title text-dark py-2">Trusted by {{ $learner_count }}+ learners</div>
            <div class="row reasons">
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center" style="background: #611f69">
                        <div class="reason-img mb-5 mb-md-2 mt-md-5"><img width="250" src="{{ asset('site/assets/img/startups.png') }}" alt="Launch in a snap" /></div>
                        <div class="reason-title text-white">Davtonlms for<br> Startups</div>
                        <div class="text-white font-18 mb-5">We help growing companies scale through and manage employee training and development. We focus on developing your employees while you focus on your company's growth.</div>


                        <div style="position: absolute;bottom: 10px;left: 50%;margin-left: -70px;">
                            <a href="{{ url('signup') }}" class="font-20 mt-3 text-white">
                                <i class="ion-ios-arrow-dropright-circle"></i> Learn More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center" style="background: #aaa9ed">
                        <div class="reason-img mb-5 mb-md-2 mt-md-5"><img width="270" src="{{ asset('site/assets/img/sme.jpg') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">Davtonlms for<br> SMEs</div>
                        <div class="text-dark font-18 mb-5">Our integration and unique features will help your growing business deliver best-in-class learning experiences tied towards your company's goals.</div>

                        <div style="position: absolute;bottom: 10px;left: 50%;margin-left: -70px;">
                            <a href="{{ url('signup') }}" class="font-20 mt-3 text-dark">
                                <i class="ion-ios-arrow-dropright-circle"></i> Learn More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center" style="background: #cddcbf">
                        <div class="reason-img mb-5 mb-md-2 mt-md-5"><img width="250" src="{{ asset('site/assets/img/large_org.jpg') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">Davtonlms for<br> Large Organisations</div>
                        <div class="text-dark font-18 mb-5">We understand the challenges of dealing with a large workforce and this is why our learning platform uses self enrollment and insightful reporting to enable your employees learn with flexibility and minimal supervision and achieve a unified workflow.</div>

                        <div style="position: absolute;bottom: 10px;left: 50%;margin-left: -70px;">
                            <a href="{{ url('signup') }}" class="font-20 mt-3 text-dark">
                                <i class="ion-ios-arrow-dropright-circle"></i> Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-md">
        <div class="container">
            <div class="row">
                <div class="col-md-5 text-center text-md-left">
                    <div class="flex-center">
                        <div class="flex-content">
                            <div class="heading text-primary mb-5">Leverage training to drive your business</div>
                            <p>The learning experience aligns courses and training to the needs of your business. Acquisition of the necessary skills through courses that align with the business needs will help you achieve your business goals.</p>
                            <a class="text-primary" href="{{ url('signup') }}">Explore davtonlms now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <img class="img-fluid" src="{{ asset('site/assets/img/screens/leverage.jpg') }}" alt="Leverage training to drive your business" />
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
                                </div>
{{--                                <a class="testimony-user-link" href="javascript:">--}}
{{--                                    <img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/>--}}
{{--                                </a>--}}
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

    <section class="py-5" style="background-color: #F0F3F6">
       <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6 text-left">
                    <span class="font-20">Try Davtonlms Now</span>
                    <h4 class="font-35 font-weight-bold py-3">Set up your company's <br>e-learning in 30 minutes</h4>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ url('signup') }}" class="btn btn-primary font-18">Create a free account</a>
                </div>
            </div>
        </div>
    </section>
@endsection

