@extends('layouts.Admin')
@section('content')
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
                                <a href="companies.html">
                                    <div class="step-cards step-card--black">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Companies</p>
                                            <p class="mb-0 text-white--dim">You have 20 companies.</p>
                                            <img src="{{ asset('admin/img/department_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Companies</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="courses.html">
                                    <div class="step-cards step-card--blue">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Courses</p>
                                            <p class="mb-0 text-white--dim">You have 300 courses.</p>
                                            <img src="{{ asset('admin/img/courses_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Courses</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="trainers.html">
                                    <div class="step-cards step-card--brown">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Trainers</p>
                                            <p class="mb-0 text-white--dim">You have 10 trainers.</p>
                                            <img src="{{ asset('admin/img/staff_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Trainers</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="users.html">
                                    <div class="step-cards step-card--lime">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Users</p>
                                            <p class="mb-0 text-white--dim">You have 1000 registered users.</p>
                                            <img src="{{ asset('admin/img/department_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Users</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="staff.html">
                                    <div class="step-cards step-card--green">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Staff</p>
                                            <p class="mb-0 text-white--dim">You have 50 staff.</p>
                                            <!-- <img src="{{ asset('admin/img/staff_card.png') }}" class="img-fluid position-absolute card-image" /> -->
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Staff</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="courses.html">
                                    <div class="step-cards step-card--indigo">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Trainees</p>
                                            <p class="mb-0 text-white--dim">You have 600 trainees.</p>
                                            <img src="{{ asset('admin/img/courses_card.png') }}" class="img-fluid position-absolute card-image" />
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4 px-md-2 my-3">
                        <a href="transaction.html">
                            <div class="step-cards step-card--purple">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Payment Transactions</p>
                                    <img src="{{ asset('admin/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">View Transactions</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="reports.html">
                            <div class="step-cards step-card--orange">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-1">Revenue</p>
                                    <img src="{{ asset('admin/img/learning_group.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-card--green mt-2 font-12 py-1">View Revenue</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3">
                        <a href="settings.html">
                            <div class="step-card step-cards step-card--white">
                                <div class="px-3 pt-4 pb-2 position-relative">
                                    <p class="weight-semi-bold font-35 text-dark mb-0 mt-1">Manage Account</p>
                                    <!-- <p class="mb-3 text-dark small line-height--14">Use the button below to manage<br> everthing regarding your account.</p> -->
                                    <img src="{{ asset('admin/img/manage_account_card.png') }}" width="120" class="img-fluid position-absolute card-image" />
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
                                <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                            </div>

                            <div class="onboarding-content with-radient px-3 pt-3">

                                <div class="row">
                                    <div class="col-lg-2">
                                        <img src="{{ asset('admin/img/notify.png') }}" alt="notify" />
                                    </div>

                                    <div class="col-lg-9">
                                        <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                        <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                        <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('admin/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                                    </div>
                                </div>
                                <hr class="mb-3 mt-0" />
                                <div class="row">
                                    <div class="col-lg-2">
                                        <img src="{{ asset('admin/img/notify.png') }}" alt="notify" />
                                    </div>

                                    <div class="col-lg-9">
                                        <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                        <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                        <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('admin/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
@endsection
