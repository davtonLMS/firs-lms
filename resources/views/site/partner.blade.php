@extends('layouts.Site')
@section('content')

    <div class="banner banner-gradient-white">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md order-md-3 text-center">
                    <img class="img-fluid mx-auto d-block banner-img-full" src="{{ asset('site/assets/img/partners.png') }}" alt="Become a Partner" width="344" />
                </div>
                <div class="col-auto order-md-2">
                    <div class="banner-split"></div>
                </div>
                <div class="col-md flex-bottom order-md-1">
                    <div class="flex-content"><small class="text-primary">Explore Davtonlms today</small>
                        <h4 class="mb-3">Become a partner and start earning for referal</h4>
                        <p class="mb-3">
                            Launch your digital training portal in just few minutes with davtonlms. Onboard, promote employee growth, and orchestrate learning across all departments.
                        </p>
                        <div class="form-group">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#partnerModal">Get started for free</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section" style="background-color: #F0F3F6">
        <div class="container">
            <div class="section-title">How to become a partner on davtonlms</div>
            <div class="row justify-content-around">
                <div class="col-md-3">
                    <div class="text-center">
                        <h6 class="mb-5">Sign Up</h6><img class="img-fluid mb-4" src="{{ asset('site/assets/svg/smartphone.svg') }}" alt="Sign Up" style="max-height: 120px" />
                        <p>Promote our course links on your website or app, Promote our course links on your website or app</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h6 class="mb-5">Refer a company</h6><img class="img-fluid mb-4" src="{{ asset('site/assets/svg/refer.svg') }}" alt="Refer a company" style="max-height: 120px" />
                        <p>Promote our course links on your website or app, Promote our course links on your website or app</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h6 class="mb-5">Get Paid</h6><img class="img-fluid mb-4" src="{{ asset('site/assets/svg/get-paid.svg') }}" alt="Get Paid" style="max-height: 120px" />
                        <p>Promote our course links on your website or app, Promote our course links on your website or app</p>
                    </div>
                </div>

                <div class="col-md-12 text-center mt-4">
                    <a href="#" class="btn btn-primary"data-toggle="modal" data-target="#partnerModal">Get Started Now</a>
                </div>
            </div>
        </div>
    </div>

    <div class="section pt-5 pb-3 bg-grey">
        <div class="">
            <div class="section-title">Join the thousands of people using DavtonLMS</div>
            <div class="testimonies">
                <div class="testimony-wrapper slick-center">
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                    <div class="testimony">
                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed
                            the courses</div>
                        <div class="testimony-user">
                            <div class="testimony-user-img"><img src="{{ asset('site/assets/img/testimonies/user.png') }}" alt="Leslie Cutter" /></div>
                            <div class="testimony-user-details">
                                <div class="testimony-user-name">Leslie Cutter</div>
                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>
                            </div><a class="testimony-user-link" href="javascript:"><img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/></a>
                        </div>
                    </div>
                </div>
                <div class="scroll-slider" data-target=".testimony-wrapper">
                    <div class="scroll-slider-track"></div>
                    <div class="scroll-slider-thumb"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
