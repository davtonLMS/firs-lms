@extends('layouts.Site')
@section('content')

    <section class="banner about text-center" style="background: linear-gradient(180deg, #017AC4 0%, #046BA9 100%);">
        <h1 class="fw-400 text-white">Corporate Training</h1>
    </section><!--banner about-->

    <div class="section bg-grey pb-3">
        <div class="container">
            <div class="row reasons">
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="150" src="{{ asset('site/assets/img/licence.jpg') }}" alt="Launch in a snap" /></div>
                        <div class="reason-title text-dark">Corporate licence for staff:</div>
                        <div class="text-dark font-18">Organize, track and manage efforts to train staff, and at the same time, have access to DavtonLMS live and packaged training materials (courses, guides, quizzes, videos, etc) anytime and anywhere which is tailored to your organization's learning needs.</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="150" src="{{ asset('site/assets/img/in-house.jpg') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">In-house corporate classroom:</div>
                        <div class="text-dark font-18">Our well skilled and renowed trainers will train your workforce on DavtonLMS flagship certification courses customized for your specific needs which can take place physically or virtually.</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="120" src="{{ asset('site/assets/img/digitize.jpg') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">LMS deployment and content digitization</div>
                        <div class="text-dark font-18">Our clouds-based LMS provides a service to your organization that allows you to access DavtonLMS "on-demand" without investing a lot in setting up the IT infrastructure, thus focusing on collaborative learning environment for your organization through our provided interactive learning activities on the LMS platform which is accessible anywhere and on any device.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
