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
                    <h1 class="mb-3 font-weight-bold font-40">Powering modern LMS <br> and e-learning solutions <br>for Africa</h1>
                    <small class="text-primary">Explore Davtonlms today</small>
                    <p class="mb-3">
                        Launch your digital training portal in just few minutes with davtonlms. Onboard, promote employee growth, and orchestrate learning across all departments.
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
                        <div class="reason-img"><img width="30" src="{{ asset($rea->image) }}" alt="{{ $rea->name }}" /></div>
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
                        <div class="text-white font-18">Upload content, invite users, and start tracking results just in one day. Seriously.</div>
                        <a href="{{ url('signup') }}" class="font-20 mt-3 text-white"><i class="ion-ios-arrow-dropright-circle"></i> Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center" style="background: #aaa9ed">
                        <div class="reason-img mb-5 mb-md-2 mt-md-5"><img width="270" src="{{ asset('site/assets/img/sme.jpg') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">Davtonlms for<br> SMEs</div>
                        <div class="text-dark font-18">Support experts are ready to help you over the phone, email, or live chat. 83% of cases get resolved in 2 hours.</div>
                        <a href="{{ url('signup') }}" class="font-20 mt-3 text-dark"><i class="ion-ios-arrow-dropright-circle"></i> Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center" style="background: #cddcbf">
                        <div class="reason-img mb-5 mb-md-2 mt-md-5"><img width="250" src="{{ asset('site/assets/img/large_org.jpg') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">Davtonlms for<br> Large Organisations</div>
                        <div class="text-dark font-18">Learners can study when and where they want to, even offline, with native applications for iOS and Android.</div>
                        <a href="{{ url('signup') }}" class="font-20 mt-3 text-dark"><i class="ion-ios-arrow-dropright-circle"></i> Learn More</a>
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
                            <div class="sub-heading">Reports that make sense</div>
                            <p>With 23 easy-to-read reports, you can quickly overview training results across all departments, or get in-depth data about each employee or content item. </p>
                            <p class="mb-4">With 23 easy-to-read reports, you can quickly overview training results across all departments.</p><a class="text-primary" href="">Explore davtonlms now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-7"><img class="img-fluid" src="{{ asset('site/assets/img/screens/leverage.jpg') }}" alt="Leverage training to drive your business" /></div>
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

