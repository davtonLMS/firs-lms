@extends('layouts.Hr')
@section('content')

    <div id="content">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <div class="row mx-md-2 my-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-green text-uppercase">SETTINGS</p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h4 class="text-grey my-2 weight-semi-bold">Account Settings</h4>
                        </div>
                    </div>
                    <div class="row mt-3 px-4">
                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/company/profile') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/company_profile.svg') }}" alt="company profile" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Company’s  Profile</p>
                                        <p class="font-13">This place would contain a description of your organization at a glance.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/changepassword') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/manage_password.svg') }}" alt="Manage Password" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Manage Password</p>
                                        <p class="font-13">This allows you to save, recall and enter password if forgotten   </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/dashboard/customize') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/customize_dashboard.svg') }}" alt="Customize Dashboard" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Customize Dashboard</p>
                                        <p class="font-13">Here you can change your dashboard layout, brand colour & widgets.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/emailnotification') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/settings_notifications.svg') }}" alt="Notifications" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Notifications</p>
                                        <p class="font-13">This gives you access to official information of all activities on the HR & Staff dashboard. </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="/hr/workflow">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/settings_notifications.svg') }}" alt="Notifications" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Workflow</p>
                                        <p class="font-13">View Course Assignments</p>
{{--                                        <button class="btn">View Course Assignments</button>--}}
                                    </div>
                                </div>
                            </a>



{{--                            <a href="/course-assignment.html">--}}
{{--                                <div class="col-lg-4 col-md-6">--}}
{{--                                    <div class="assignment-card">--}}
{{--                                        <div class="icon-wrap text-center">--}}
{{--                                            <img--}}
{{--                                                src="{{ asset('hr/img/course_assignment.svg') }}"--}}
{{--                                                alt="course-assignment"--}}
{{--                                            />--}}
{{--                                        </div>--}}
{{--                                        <p>Course Assignments</p>--}}
{{--                                        <button class="btn">View Course Assignments</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </a>--}}


                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/company/adsetting') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/company_profile.svg') }}" alt="company profile" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Manage LDAP Settings</p>
                                        <p class="font-13">Module enables onboarding via LDAP</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 my-3">
                            <a href="{{ url('hr/company/open-library') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('hr/img/libray.png') }}" alt="company profile" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Open Library</p>
                                        <p class="font-13">Manage resources on the open library section</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 my-3">
{{--                            <a class="btn btn-green py-1 font-13" href="{{ url('hr/company/adsetting') }}">--}}
{{--                                <div class="settings-card px-3 py-2 d-flex">--}}
{{--                                    <div class="col-2 px-0">--}}
{{--                                        <img src="{{ asset('hr/img/company_profile.svg') }}" alt="company profile" class="img-fluid mt-4" />--}}
{{--                                    </div>--}}
{{--                                    <div class="col-10 px-0">--}}
{{--                                        <p class="font-14 mb-1 weight-semi-bold">Manage LDAP Settings</p>--}}
{{--                                        <p class="font-13">Module enables onboarding via LDAP</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </a>--}}
                            <div class="text-right mt-3">
                                <a href="{{ url($url) }}" class="btn btn-block btn-green py-1 font-13" >Send Login Reminder</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
