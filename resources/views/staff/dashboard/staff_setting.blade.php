@extends('layouts.Staff')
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
                    <div class="d-flex border-bottom px-2">
                        <div class="col">
                            <h4 class="text-grey my-2 weight-semi-bold">Account Settings</h4>
                        </div>
                    </div>
                    <div class="row mt-3 px-4 pb-5">
                        <div class="col-lg-4 my-3">
                            <a href="{{ url('sf/profile') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('staff/img/company_profile.svg') }}" alt="company profile" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">My Profile</p>
                                        <p class="font-13">This place would contain a description of your organization at a glance.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('sf/emailnotification') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('staff/img/settings_notifications.svg') }}" alt="Notifications" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Notifications</p>
                                        <p class="font-13">This gives you access to official information of all activities on the HR & Staff dashboard. </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 my-3">
                            <a href="{{ url('sf/changepassword') }}">
                                <div class="settings-card px-3 py-2 d-flex">
                                    <div class="col-2 px-0">
                                        <img src="{{ asset('staff/img/manage_password.svg') }}" alt="Manage Password" class="img-fluid mt-4" />
                                    </div>
                                    <div class="col-10 px-0">
                                        <p class="font-14 mb-1 weight-semi-bold">Manage Password</p>
                                        <p class="font-13">This allows you to save, recall and enter password if forgotten.</p>
                                    </div>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
