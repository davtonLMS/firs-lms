@extends('layouts.Hr')
@section('content')
    <!-- Page Content  -->
    <div id="content">
        <div class="dasboard-top-wrapper">

        </div>
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-1 mt-4">
            <div class="col-md-12">

                @php
                    $hour = now()->hour;
                    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
                    $userName = Auth::user()->name ?? Auth::user()->first_name ?? 'there';
                @endphp
                <h2 class="font-weight text-dark mb-1">{{ $greeting }}, {{ $userName }} 👋</h2>
                <p class="text-muted mb-0">Ready to continue learning today?</p>

                <div class="row">

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="{{ url('hr/staff') }}">
                            <div class="step-cards  step-card--green">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Staff</p>
                                    <p class="mb-0 text-white--dim">You have {{ $staff_count }} Staff.</p>
                                    <img src="{{ asset('hr/img/department_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Staff</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="{{ url('hr/courses') }}">
                            <div class="step-cards step-card--blue">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Courses</p>
                                    <p class="mb-0 text-white--dim">You have {{ $course_count }} courses.</p>
                                    <img src="{{ asset('hr/img/courses_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Courses</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="{{ url('hr/department') }}">
                            <div class="step-cards step-card--purple">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Office</p>
                                    <p class="mb-0 text-white--dim">You have {{ $department_count }} Office.</p>
                                    <img src="{{ asset('hr/img/staff_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Office</button>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

{{--            step-card--black--}}

            <div class="col-md-4 px-md-2 my-3">
                <a href="{{ url('hr/report') }}">
                    <div class="step-cards step-card--purple">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Reports</p>
                            <p class="mb-0 text-white--dim">View your company report</p>
                            <img src="{{ asset('hr/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-white mt-1 font-12 py-1">View Reports</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3">
                <a href="{{ url('hr/leaderboard') }}">
                    <div class="step-cards step-card--green">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Leaderboard</p>
                            <p class="mb-0 text-white--dim">View your Staff Leaderboard</p>
                            <img src="{{ asset('hr/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-white mt-1 font-12 py-1">View Leaderboard</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3">
                <a href="{{ url('hr/setting') }}">
                    <div class="step-card step-cards step-card--white">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-dark mb-0 mt-1">Manage Account</p>
                            <p class="mb-3 text-dark small line-height--14">Use the button below to manage<br> everthing regarding your account.</p>
                            <img src="{{ asset('hr/img/manage_account_card.png') }}" width="120" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-card--white mt-1 font-12 py-1 px-4">Start Now</button>
                        </div>
                    </div>
                </a>
            </div>
        </div>


    </div>
@endsection
