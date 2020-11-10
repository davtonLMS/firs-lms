@extends('layouts.Staff')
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



        <div class="row mx-md-1 my-5">
            <div class="col-md-12">

                <div class="row">

                    <div class="col-md-4 px-md-2 my-3 my-lg-0">
                        <a href="{{ url('sf/course') }}">
                            <div class="step-card--green">
                                <div class="px-3 pt-2 pb-2 position-relative">
                                    <h2 class="text-white font-weight-bold">{{ $assigned_course }}</h2>
                                    <p class="weight-semi-bold font-35 text-white mb-0">Assigned Courses</p>
                                    <p class="mb-0 text-white--dim">You have {{ $assigned_course }} courses.</p>
                                    <img src="{{ asset('staff/img/staff_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Courses</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3 my-lg-0">
                        <a href="{{ url('sf/course') }}">
                            <div class="step-card--blue">
                                <div class="px-3 pt-2 pb-2 position-relative">
                                    <h2 class="text-white font-weight-bold">##</h2>
                                    <p class="weight-semi-bold font-35 text-white mb-0">Requested Courses</p>
                                    <p class="mb-0 text-white--dim">No Course requested yet.</p>
                                    <img src="{{ asset('staff/img/courses_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Courses</button>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4 px-md-2 my-3 my-lg-0">
                        <a href="{{ url('sf/course') }}">
                            <div class="step-card--green">
                                <div class="px-3 pt-2 pb-2 position-relative">
                                    <h2 class="text-white font-weight-bold">##</h2>
                                    <p class="weight-semi-bold font-35 text-white mb-0">Completed Courses</p>
                                    <p class="mb-0 text-white--dim">No Course assigned yet.</p>
                                    <img src="{{ asset('staff/img/department_card.png') }}" class="img-fluid position-absolute card-image" />
                                    <button class="btn btn-white mt-1 font-12 py-1">Manage Corses</button>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

        </div>


        <div class="row mx-md-1 my-lg-5">

            <div class="col-md-4 px-md-2 my-3 my-lg-0">
                <a href="{{ url('sf/course') }}">
                    <div class="step-card--purple">
                        <div class="px-3 pt-2 pb-2 position-relative">
                            <h2 class="text-white font-weight-bold">##</h2>
                            <p class="weight-semi-bold font-35 text-white mb-0">Uncompleted Courses</p>
                            <p class="mb-0 text-white--dim">You have 0 uncompleted courses.</p>
                            <img src="{{ asset('staff/img/reports_card.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-white mt-1 font-12 py-1">View Reports</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3 my-lg-0">
                <a href="{{ url('sf/setting') }}">
                    <div class="step-card step-card--white">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-dark mb-0 mt-1">Manage Account</p>
                            <p class="mb-3 text-dark small line-height--14">Use the button below to manage<br> everthing regarding your account.</p>
                            <img src="{{ asset('staff/img/manage_account_card.png') }}" width="120" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-card--white mt-1 font-12 py-1 px-4">Start Now</button>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 px-md-2 my-3 my-lg-0">
                <a href="#">
                    <div class="step-card--orange">
                        <div class="px-3 pt-4 pb-2 position-relative">
                            <p class="weight-semi-bold font-35 text-white mb-0 mt-1">My Learning Group</p>
                            <p class="mb-0 text-white small line-height--14">Use the button below to <br /> create new groups and add <br /> staffs to
                                each group.</p>
                            <img src="{{ asset('staff/img/learning_group.png') }}" class="img-fluid position-absolute card-image" />
                            <button class="btn btn-card--green mt-2 font-12 py-1">Manage Group</button>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="dasboard-bottom-wrapper">
            <div class="row mx-md-1 py-5">
                <div class="col-md-12">
                    <div class="" style="box-shadow: -5.04622px 5.04622px 10.8133px rgba(0, 0, 0, 0.13);">

                        <div class="table-top row mx-0 align-items-center">
                            <div class="col-7">
                                <p class="mt-1 mb-0">Score Board Overview</p>
                            </div>

                            <div class="col-5 mt-3">
                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                <form id="filters-area" class="row justify-content-end">
                                    <div class="col-sm-4 mb-3">
                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card--dashboard p-3">
                            <table id="leaders" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                                <thead class="border-top--0">
                                <tr>
                                    <th class="text-dark">#</th>
                                    <th class="text-dark select-filter">Course</th>
                                    <th class="text-dark">Result (%)</th>
                                    <th class="text-dark">Trophy (Points)</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>

                <div class="col-md-5 d-none">
                    <div style="box-shadow: -5.04622px 5.04622px 10.8133px rgba(0, 0, 0, 0.13);">
                        <div class="table-top px-2 py-3 d-flex flex-column flex-lg-row">
                            <div class="col">
                                <p class="mt-1 mb-0">Learning Chart</p>
                            </div>
                            <div class="col-lg-4 text-md-right">
                                <a href="reports.html" class="btn font-12 py-1 mt-4 mt-lg-0" style="border: 2px solid #4F4F4F !important;background-color: #fff0;">View Report</a>
                            </div>
                        </div>
                        <div class="card rounded-0 height-260">
                            <div class="el-chart-w"><div class="el-chart-w">

                                    <canvas height="183" id="barChart" width="379" style="display: block; width: 379px; height: 183px;" class="chartjs-render-monitor"></canvas>

                                    <p id="caption" class="small text-center">The chart is displaying Income & Expense</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

        </div>

    </div>
@endsection

