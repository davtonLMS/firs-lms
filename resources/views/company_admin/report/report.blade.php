@extends('layouts.CompanyAdmin')
@section('content')
<!-- Page Content  -->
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
            <div class="d-flex flex-column flex-lg-row mb-5">
                <div class="col-lg-2 px-0">
                    <p class="text-green text-uppercase mb-0 mt-2">
                        REPORTS</p>
                </div>

                <div class="col px-0 text-right">
                    <button onclick="window.print();" class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                </div>
            </div>

            <div class="card--dashboard container-fluid">
                <div class="row border-bottom px-2">
                    <hr>
                    <div class="col-lg-3">
                        <h6 class="text-green my-3 weight-semi-bold text-uppercase">Davtonlearn Report</h6>
                    </div>

                    <div class="col-lg-9 mt-2">
                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                        <form id="filters-areae" class="row justify-content-end">
                            <div class="col-md-4 col-sm-6 mb-3">
                                <input required name="fromDate" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3">
                                <input required name="toDate" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <button type="submit" class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row p-3">

                    <div class="col-lg-9">
                        <div class="row h-100">
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Courses</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $course_count_all }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows all courses (both regular and scorm) available on DavtonLMS platform.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Courses Added</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $course_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows all total number of courses (both regular and scorm) available on DavtonLMS platform for specific time frame (default to present month).
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Staff</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $staff_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows a sum total of all staff successfully onboarded by their hr on DavtonLMS platform.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Companies</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $companies_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows a breakdown of all onboarded companies on DavtonLMS platform.
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Male</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $male_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows total number of males on DavtonLMS platform.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Female</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $female_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows total number of females on DavtonLMS platform.
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Active Staff</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $active_staff_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows staff actively engaging with DavtonLMS platform through their dashboards.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Hours Spent on Learning</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $learning_hours }}Hrs</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows the time spent on course (s) assigned to you by your HR.
                                    </p>
                                </div>
                            </div>


                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Active Companies</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $active_companies_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows companies actively engaging with DavtonLMS platform through their dashboards.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Course Revenue Generated</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{!! money_price(@$course_revenue) !!}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows a comprehensive breakdown of payments made by companies on library courses bought by them from DavtonLMS platform.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Subscription Revenue Generated</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{!! money_price(@$subscription_revenue) !!}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        Shows a comprehensive breakdown of recurring payments made by companies by engaging with DavtonLMS platform, which is charged either monthly, biannually, or annually.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Course completion rate</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $completion_rate }}%</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        The course completion shows the percentage of learners who successfully complete a course out of those who started it. It provides insights into learner engagement, course effectiveness, and content accessibility.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Average assessment score</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $average_score }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                    The "average assessment score" typically represents the mean score obtained by all users who have completed a particular assessment. It is calculated by summing up all individual scores and dividing by the number of participants
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3 my-3">
                        <div class="px-3 report-card h-100">
                            <h6 id="caption" class="mt-3 mb-4 text-center font-18">Device Distribution</h6>

                            <div class="row position-relative">
                                <div class="col-lg-5 position-absolute text-center" style="bottom: -30px;">
                                    <h6 class="font-weight-600 text_primary">{{ $mobile_percent }}%</h6>
                                </div>

                                <div class="col-lg-5 offset-lg-2 text-center position-absolute" style="bottom: -25px; right: 0">
                                    <img src="{{ asset('admin/img/phone.png') }}" width="15" alt="Phone" class="img-fluid" />
                                </div>
                            </div>

                            <div class="mx-auto device" style="
                                                        border: 1px solid rgba(51, 204, 153, 0.1);
                                                        border-radius: 11px;
                                                        width: 30%;
                                                        height: 295px;">

                            </div>



                            <div class="row mb-2">
                                <div class="col-lg-5 offset-lg- text-center">
                                    <h6 class="font-weight-600 text_primary">
                                        {{ $desktop_percent }}%
                                    </h6>
                                </div>
                                <div class="col-lg-5 offset-lg-2 text-center">
                                    <img src="{{ asset('admin/img/pc.png') }}" width="25" alt="Computer" class="img-fluid" />
                                </div>
                            </div>


                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
