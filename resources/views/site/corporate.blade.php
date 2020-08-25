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
                        <div class="text-dark font-18">Upload content, invite users, and start tracking results just in one day. Seriously.</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="150" src="{{ asset('site/assets/img/in-house.jpg') }}" alt="Dedicated tech support" /></div>
                        <div class="reason-title text-dark">In house corporate class room:</div>
                        <div class="text-dark font-18">Prefer in house training? Let our well skilled and renowned trainers train your workforce on our flagship certification training customized for your specific needs.</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="pt-5 pb-3 px-3 reason flex-1 card text-center">
                        <div class="reason-img"><img width="120" src="{{ asset('site/assets/img/digitize.jpg') }}" alt="Mobile learning" /></div>
                        <div class="reason-title text-dark">Lms deployment and content digitization</div>
                        <div class="text-dark font-18">We offer a wide range of opportunities to organasation would love to my there content available online.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
