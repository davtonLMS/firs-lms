@extends('layouts.Admin')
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
                                <p class="text-grey text-uppercase">
                                    <a href="{{ url()->previous() }}" class="font-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="back button" class="img-fluid" /> Back</a></p>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-lg-row mb-5">
                            <div class="col-lg-2 px-0">
                                <p class="text-green text-uppercase mb-0 mt-2">
                                    REPORTS</p>
                            </div>

{{--                            <div class="col-lg-3 px-0 my-">--}}
{{--                                <input type="text" class="typeahead form-control form-border-default bg-trans" placeholder="Search Course, department, learning group and staff name" />--}}
{{--                            </div>--}}

                            <div class="col px-0 text-right">


{{--                                <button class="btn btn-green px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Excel</button>--}}
                                <button class="btn btn-red px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">PDF</button>
                                <button onclick="window.print();" class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                            </div>
                        </div>

                        <div class="card--dashboard container-fluid">
                            <div class="d-flex border-bottom px-2">
                                <div class="col-lg-3">
                                    <h6 class="text-green my-3 weight-semi-bold text-uppercase">Company Report</h6>
                                </div>

                                <div class="col-lg-9 mt-2">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                    <form id="filters-area" class="row justify-content-end">

                                        <div class="col-md-4 col-sm-6 mb-3">
                                        <select name="cid" class="col-lg-12 mr-2 custom-select my-2 font-12" style="border: 1px solid #4F4F4F; background-color: #fff0;">
                                            <option disabled selected>All Courses</option>
                                            @foreach($courses as $coo)
                                                <option value="{{ $coo->course_id }}">{{ $coo->course->name }}</option>
                                            @endforeach
                                        </select>
                                        </div>


                                        <div class="col-md-4 col-sm-6 mb-3">
                                            <input required name="sd" class="datepicker w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                        </div>


                                        <div class="col-md-4 col-sm-6 mb-3">
                                            <input required name="ed" class="datepicker w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                        </div>
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="row p-3">
                                <div class="col-lg-5 my-3">
                                    <div class="report-card py-3 h-100">
                                        <h6 class="mb-4 font-18">Overall</h6>
                                        <div class="el-chart-w">
                                            <div class="el-chart-w">
                                                <canvas height="183" id="overall_data" width="379" style="display: block; width: 379px; height: 183px;" class="chartjs-render-monitor"></canvas>
                                            </div>
                                        </div>

                                        <div class="row mb-2 mt-5 captions">
                                            <div class="col-lg-6 text-center position-relative px-lg-1">
                                                <p class="font-14 mb-0 green ml-3">Course Completion</p>
                                            </div>

                                            <div class="col-lg-6 text-center position-relative px-lg-1">
                                                <p class="font-14 mb-0 grey ml-3">Uncompleted Course</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 my-3">
                                    <div class="report-card py-3 h-100">
                                        <h6 class="mb-4 font-18">Progress overview</h6>

                                        <div class="el-chart-w">
                                            <canvas height="160" id="progress_data" width="160"></canvas>
                                            <div class="inside-donut-chart-label">
                                                <strong>{{ $totalQuizQuestion }}</strong><span>Total Questions</span>
                                            </div>
                                        </div>

                                        <div class="row mb-2 mt-4 captions">
                                            <div class="col-lg-6 text-center position-relative px-lg-1">
                                                <p class="font-14 mb-0 green ml-3">Correct Answers</p>
                                            </div>

                                            <div class="col-lg-6 text-center position-relative px-lg-1">
                                                <p class="font-14 mb-0 grey ml-3">Wrong Answers</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 my-3">
                                    <div class="px-3 report-card h-100">
                                        <h6 id="caption" class="mt-3 mb-4 text-center font-18">Device Distribution</h6>

                                        <div class="row position-relative">
                                            <div class="col-lg-5 position-absolute text-center" style="bottom: -30px;">
                                                <h6 class="font-weight-600 text_primary" >{{ $mobile_percent }}%</h6>
                                            </div>

                                            <div class="col-lg-5 offset-lg-2 text-center position-absolute" style="bottom: -25px; right: 0">
                                                <img src="{{ asset('admin/img/phone.png') }}" width="15" alt="Phone" class="img-fluid"/>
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
                                                <img src="{{ asset('admin/img/pc.png') }}" width="25" alt="Computer" class="img-fluid"/>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>

                        </div>

                        <div>
                            <div class="row mt-3">
                                <div class="col-lg-8 my-3">
                                    <div class="row h-100">
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Status</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">
                                                    @if(is_object($company->status))
                                                        {{ $company->status->name }}
                                                    @else
                                                        Active
                                                    @endif
                                                </h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows company's access to DavtonLMS platform until subscription expires.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Subscription Plan</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">
                                                    @if(is_object($plan))
                                                        {{ $plan->min_staff . ' - ' . $plan->max_staff.' / '.money_price($plan->annual_cost) }}
                                                    @endif
                                                </h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows company's current plan on DavtonLMS Platform.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Due Date</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">
                                                    @if(is_object($subscription))
                                                        {{ $subscription->enddate }}
                                                    @endif
                                                </h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows the date on which compmany's payment falls due
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Active Staff</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">{{ $active_staff_count.'/'.$staff_count }}</h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows the number of staff currently engaging with company on DavtonLMS platform for learning purposes.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Total Courses Bought</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">{{ $davton_course_count }}</h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows the sum total of course purchased from DavtonLMS library by company.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 my-2">
                                            <div class="report-card py-3 h-100">
                                                <h6 class="mb-2 font-18">Total Custom Courses</h6>
                                                <h1 class="font-weight-900 font-60 text_primary">{{ $custom_course_count }}</h1>
                                                <p class="font-12 text-dim mb-0 font-weight-light">
                                                    Shows the number of courses (both regular and scorm) added by company to foster learning amongst their staff.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-lg-4 my-3 py-2">
                                    <div class="row h-100">
                                        <div class="col-lg-12">
                                            <div class="px-3 report-card h-100">
                                                <h6 id="caption" class="mt-3 mb-5 font-18">Average Procrastination</h6>

{{--                                                <div class="el-chart-w">--}}
{{--                                                    <div class="el-chart-w">--}}
{{--                                                        <canvas height="183" id="procastination" width="379" style="display: block; width: 379px; height: 183px;" class="chartjs-render-monitor"></canvas>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

                                                <h6 class="mt-4 font-25 text_primary font-weight-600">Average {{ $avg_procrastination }} days</h6>
                                                <p class="text-dim font-13 font-weight-light mb-0">Shows the number of days Company's staff delayed their learning process..</p>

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
