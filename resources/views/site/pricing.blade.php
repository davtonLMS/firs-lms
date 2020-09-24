@extends('layouts.Site')
@section('content')
    <div class="banner banner-white pb-0 pt-5 mt-5">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-5 order-md-3 text-center flex-bottom">
                    <div class="flex-content">
                        <img class="img-fluid mx-auto d-block banner-img-full" src="{{ asset('site/assets/img/pricing.jpg') }}" alt="Pricing" style="width:100%;" />
                    </div>
                </div>
                <div class="col-auto order-md-2">
                    <div class="banner-split"></div>
                </div>
                <div class="col-md pt-lg-5 order-md-1">
                    <div class="flex-content"><small class="text-primary">Explore Davtonlms today</small>
                        <h1 class="mb-3 font-weight-bold font-30">Simple, Affordable Pricing</h1>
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
            <div class="row">
                <div class="col-md-6 col-lg-7">
                    <div class="heading">Features</div>
                    <div class="row">
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-rocket font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold">Blended learning</p>
                                    <p class="font-weight-100 line-height-20 font-16"> Mix eLearning with instructor-led training. Deliver instructor-led training events.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-aperture font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold">Customizable</p>
                                    <p class="font-weight-100 line-height-20 font-16"> Use your own domain and logo. Customize your communication emails.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-ribbon font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold"> Certifications </p>
                                    <p class="font-weight-100 line-height-20 font-16"> Easily design your own certifications that are valid for predefined periods of time. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-construct font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold"> Reporting </p>
                                    <p class="font-weight-100 line-height-20 font-16"> Extensive reporting about everything within your eLearning environment. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-school font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold"> Learning Paths </p>
                                    <p class="font-weight-100 line-height-20 font-16"> Restrict the way that courses can be completed or course content can be viewed. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="row flex-nowrap">
                                <div class="col-auto px-1">
                                    <div class="feat-icon">
                                        <div class="ion-ios-videocam font-25"></div>
                                    </div>
                                </div>
                                <div class="col text-left px-3">
                                    <p class="text-pink mb-2 font-18 font-weight-bold"> Scorm & xAPI </p>
                                    <p class="font-weight-100 line-height-20 font-16"> Support for the latest industry-standard in content interoperability. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="card">
                        <div class="card-header bg-dark py-4 text-center">
                            <h2 class="text-center text-white">Do the math</h2>
                            <span class="font-16 text-white">See how much it costs to use Davtonlms. Enter your no of staff into the calculator to see our charges.</span>
                        </div>
                        <div class="card-body">
                            <div class="input-group pricing-calculator"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-people mt-2"></span></span>
                                </span>
                                <input id="staff-size" class="form-control font-18 font-weight-bold" type="text" placeholder="Staff Size" value="" title="Enter no. of staff" data-toggle="tooltip" data-placement="top" required/>
                                <select class="form-control pricing-select border-left font-18 font-weight-bold" id="payment-plan">
                                    <option value="1">Quarterly</option>
                                    <option value="2">Biannually</option>
                                    <option selected value="3">Annually</option>
                                </select>
                                <select class="form-control pricing-select border-left font-18 font-weight-bold" id="currency">
                                    <option value="1">USD</option>
                                    <option value="2">CAD</option>
                                    <option selected value="3">NGN</option>
                                </select>
                            </div>
                            <h4 class="mt-4" id="total-cost"></h4>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item font-16 font-weight-bold">
                                Free, automatic settlement
                                <i class="ion-ios-checkmark text-pink float-right font-25"></i>
                            </li>
                            <li class="list-group-item font-16 font-weight-bold">
                                Local fees capped at NGN 2,000
                                <i class="ion-ios-checkmark text-pink float-right font-25"></i>
                            </li>
                            <li class="list-group-item font-16 font-weight-bold">
                                Volume discounts available
                                <i class="ion-ios-checkmark text-pink float-right font-25"></i>
                            </li>
                            <li class="list-group-item font-16 font-weight-bold">
                                No hidden fees or charges
                                <i class="ion-ios-checkmark text-pink float-right font-25"></i>
                            </li>
                            <li class="list-group-item font-16 font-weight-bold">
                                Zero integration fee
                                <i class="ion-ios-checkmark text-pink float-right font-25"></i>
                            </li>
                        </ul>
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
                                </div>
                                <a class="testimony-user-link" href="javascript:">
                                    <img src="{{ asset('site/assets/svg/social/linkedin-in.svg') }}" alt=""/>
                                </a>
                            </div>
                        </div>
                    @endforeach

{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="testimony">--}}
{{--                        <div class="testimony-text">With Davtonlearn, when new people are coming on board, we assign them the training, they take it on their own time, and it's very convenient for everyone. Plus we have records of what people have taken and if they've completed--}}
{{--                            the courses</div>--}}
{{--                        <div class="testimony-user">--}}
{{--                            <div class="testimony-user-img"><img src="assets/img/testimonies/user.png" alt="Leslie Cutter" /></div>--}}
{{--                            <div class="testimony-user-details">--}}
{{--                                <div class="testimony-user-name">Leslie Cutter</div>--}}
{{--                                <div class="testimony-user-title">Media communications specialist at Anonymous Ltd.</div>--}}
{{--                            </div><a class="testimony-user-link" href="javascript:"><img src="assets/svg/social/linkedin-in.svg" alt=""/></a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
                <div class="scroll-slider" data-target=".testimony-wrapper">
                    <div class="scroll-slider-track"></div>
                    <div class="scroll-slider-thumb"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

