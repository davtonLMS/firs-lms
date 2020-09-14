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

                <div class="row">

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="{{ url('hr/staff') }}">
                            <div class="step-cards step-card--black">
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
                            <div class="step-cards step-card--brown">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Department</p>
                                    <p class="mb-0 text-white--dim">You have {{ $department_count }} Department.</p>
                                    <img src="{{ asset('hr/img/staff_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Department</button>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 px-md-2 my-3">
                <a href="{{ url('hr/report') }}">
                    <div class="step-cards step-card--purple">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Reports</p>
                            <p class="mb-0 text-white--dim">View your company reports</p>
                            <img src="{{ asset('hr/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-white mt-1 font-12 py-1">View Reports</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3">
                <a href="{{ url('hr/c_leaderboard') }}">
                    <div class="step-cards step-card--green">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Leaderborad</p>
                            <p class="mb-0 text-white--dim">View your Staff Leaderborad</p>
                            <img src="{{ asset('hr/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-white mt-1 font-12 py-1">View Leaderborad</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3">
                <a href="settings.html">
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


        <!--Notification Modal-->
        <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-right" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-left text-green">Notifications</h6>
                        <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">
                                <img src="{{ asset('hr/img/modal_cancel.svg')}}" alt="close modal" />
                            </span>
                        </button>
                    </div>

                    <div class="onboarding-content with-radient px-3 pt-3">

                        <div class="row">
                            <div class="col-lg-2">
                                <img src="{{ asset('hr/img/notify.png') }}" alt="notify" />
                            </div>

                            <div class="col-lg-9">
                                <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('hr/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                            </div>
                        </div>
                        <hr class="mb-3 mt-0" />
                        <div class="row">
                            <div class="col-lg-2">
                                <img src="{{ asset('hr/img/notify.png') }}" alt="notify" />
                            </div>

                            <div class="col-lg-9">
                                <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('hr/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
