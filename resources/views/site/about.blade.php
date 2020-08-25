@extends('layouts.Site')
@section('content')

    <section class="py-5 bg-grey">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 text-center mx-auto" style="margin: 130px 0">
                    <h1 class="text-dark pt-3 mb-2 text-center font-45 font-weight-bold">Why people choose Davtonlearn</h1>
                    <p class="font-20 text-center px-4">To be at the fore front of continuous learning; constantly innovating to meet the learning technology needs of individuals and organisations.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4 text-center">
                    <!-- <i class="ion-ios-contact about-icon"></i> -->
                    <h4 class="fw-200 mt-4 mb-3 font-weight-bold font-35 text-uppercase">100,000+</h>
                    <h5 class="fw-200 mb-4">Professionals Trained</h5>
                </div>
                <div class="col-sm-4 text-center">
                    <!-- <i class="ion-ios-star about-icon"></i> -->
                    <h4 class="fw-200 mt-4 mb-3 font-weight-bold font-35 text-uppercase">2,000+</h>
                    <h5 class="fw-200 mb-4">Qualified Trainers</h5>
                </div>
                <div class="col-sm-4 text-center">
                    <!-- <i class="ion-ios-book about-icon"></i> -->
                    <h4 class="fw-200 mt-4 mb-3 font-weight-bold font-35 text-uppercase">100+</h>
                    <h5 class="fw-200 mb-4">Courses</h5>
                </div>
            </div>
        </div>
    </section><!--banner intro-->

    <section class="py-5" style="background: #eeeff3;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <img src="{{ asset('site/assets/img/about.jpg') }}" class="w-100">
                </div>
                <div class="col-lg-6">
                    <h4 class="font-18 font-weight-normal" style="line-height: 30px">Without the right training, it's near impossible to reach the full potential of your company. Our mission at Epignosis is to democratize learning by making premium eLearning technology accessible and affordable to any single company or organization worldwide.</h4>

                    <h4 class="font-18 font-weight-normal mt-3" style="line-height: 30px">Without the right training, it's near impossible to reach the full potential of your company. Our mission at Epignosis is to democratize learning by making premium eLearning technology accessible and affordable to any single company or organization worldwide.</h4>

                    <h4 class="font-18 font-weight-normal mt-3" style="line-height: 30px">Without the right training, it's near impossible to reach the full potential of your company. Our mission at Epignosis is to democratize learning by making premium eLearning technology accessible and affordable to any single company or organization worldwide.</h4>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <h4>VISION</h4>
                    <p>To be at the fore front of continuous learning; constantly innovating to meet the learning technology needs of individuals and organisations.</p>
                </div>

                <div class="col-sm-4">
                    <h4>MISSION</h4>
                    <p>To always provide qualtiy training on relevant subject matters, leveraging on technology to achieve customer satisfaction.</p>
                </div>

                <div class="col-sm-4">
                    <h4>WHO ARE WE</h4>
                    <p>We are pioneering online education (E-learning) via video learning in nigeria.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
