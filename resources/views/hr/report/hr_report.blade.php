@extends('layouts.HrReport')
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
                        <p class="text-green text-uppercase mb-0 mt-2">Company Report</p>
                    </div>

                    <div class="col px-0 text-right">
                        <!-- <button class="btn btn-green px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Excel</button>
                        <button class="btn btn-red px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">PDF</button> -->
                        <button class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                    </div>
                </div>

                <div class="card--dashboard">
                    <section id="tabs" class="project-tab">
                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist"> <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Staff</a> <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Summary Stat</a> </div>
                        </nav>
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-12 mt-2">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form action="" method="get" id="filters-area" class="row justify-content-end">

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <select class="custom-select select2 filter font-14 w-100" name="cass_id">
                                                            <option value="">Courses Assigned/Enrolled</option>
                                                            <option value="0" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] === 0)
                                                                    {{ 'selected="selected"' }} @endif @endif>0</option>
                                                            <option value="1" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] == 1)
                                                                    {{ 'selected="selected"' }} @endif @endif>1 - 5</option>
                                                            <option value="2" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] == 2)
                                                                    {{ 'selected="selected"' }} @endif @endif>6 - 10</option>
                                                            <option value="3" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] == 3)
                                                                    {{ 'selected="selected"' }} @endif @endif>11 - 15</option>
                                                            <option value="4" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] == 4)
                                                                    {{ 'selected="selected"' }} @endif @endif>16 - 20</option>
                                                            <option value="5" @if(isset($_GET['cass_id']))
                                                                @if($_GET['cass_id'] == 5)
                                                                    {{ 'selected="selected"' }} @endif @endif>21 - above</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <select class="custom-select select2 filter font-14 w-100" name="score">
                                                            <option value="">Average Score</option>
                                                            <option value="0" @if(isset($_GET['score']))
                                                                @if($_GET['score'] === 0)
                                                                    {{ 'selected="selected"' }} @endif @endif>0</option>
                                                            <option value="1" @if(isset($_GET['score']))
                                                                @if($_GET['score'] == 1)
                                                                    {{ 'selected="selected"' }} @endif @endif>1 - 49</option>
                                                            <option value="2" @if(isset($_GET['score']))
                                                                @if($_GET['score'] == 2)
                                                                    {{ 'selected="selected"' }} @endif @endif>50 -  59</option>
                                                            <option value="3" @if(isset($_GET['score']))
                                                                @if($_GET['score'] == 3)
                                                                    {{ 'selected="selected"' }} @endif @endif>60 - 69</option>
                                                            <option value="4" @if(isset($_GET['score']))
                                                                @if($_GET['score'] == 4)
                                                                    {{ 'selected="selected"' }} @endif @endif>70 - 79</option>
                                                            <option value="5" @if(isset($_GET['score']))
                                                                @if($_GET['score'] == 5)
                                                                    {{ 'selected="selected"' }} @endif @endif>80 - 100</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <select class="custom-select select2 filter font-14 w-100" name="com_co">
                                                            <option value="">Completed Courses</option>
                                                            <option value="0" @if(isset($_GET['com_co']))
                                                                @if($_GET['com_co'] === 0)
                                                                    {{ 'selected="selected"' }} @endif @endif>0</option>
                                                            <option value="1" @if(isset($_GET['com_co']))
                                                                @if($_GET['com_co'] == 1)
                                                                    {{ 'selected="selected"' }}
                                                                    @endif
                                                                @endif>1 - 5</option>
                                                            <option value="2" @if(isset($_GET['com_co']))
                                                                @if($_GET['com_co'] == 2)
                                                                    {{ 'selected="selected"' }}
                                                                    @endif
                                                                @endif>6 - 10</option>
                                                            <option value="3" @if(isset($_GET['com_co']))
                                                                @if($_GET['com_co'] == 3)
                                                                    {{ 'selected="selected"' }}
                                                                    @endif
                                                                @endif>11 - 15</option>
                                                            <option value="4" @if(isset($_GET['com_co']))
                                                                @if($_GET['com_co'] == 4)
                                                                    {{ 'selected="selected"' }}
                                                                    @endif
                                                                @endif>16 - 20</option>
                                                            <option value="5" @if(isset($_GET['com_co']))
                                                                                @if($_GET['com_co'] == 5)
                                                                                    {{ 'selected="selected"' }}
                                                                                @endif
                                                                              @endif
                                                            >21 - above</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <select class="custom-select select2 filter font-14 w-100" name="inc_co">
                                                            <option value="">Uncompleted Courses</option>
                                                            <option value="1" @if(isset($_GET['inc_co'])) @if($_GET['inc_co'] == 1){{ 'selected="selected"' }} @endif @endif >Below 5</option>
                                                            <option value="2" @if(isset($_GET['inc_co'])) @if($_GET['inc_co'] == 2){{ 'selected="selected"' }} @endif @endif>5-15</option>
                                                            <option value="3" @if(isset($_GET['inc_co'])) @if($_GET['inc_co'] == 3){{ 'selected="selected"' }} @endif @endif>Above 15</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <input name="fromDate" class="inputdatepicker w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <input name="toDate" class="inputdatepicker w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 mb-2">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 39px"><i class="fa fa-search mr-1"></i> Filter</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4 py-5 mt-5 text-center position-relative d-none"> <img src="img/sad.png" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p> <img src="img/Arrow.png" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                </div>

                                <div class="card--dashboard mt-4 p-3">
                                    <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                                        <div class="row text-center mb-3">
                                            <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                                <input type="text" placeholder="Search Staff" class="searchitem form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                            </div>
                                        </div>

                                        <hr>

                                        <a href="{{ url($url) }}" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
{{--                                        <a href="{{ url($master_report) }}" class="btn btn-primary float-left font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Master Report</a>--}}
                                        <button type="button" class="btn btn-primary float-left font-14 mb-3 export-table sendMasterReport" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <i class="fa fa-file-code mr-1"></i>  Master Report
                                        </button>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Staff Name</th>
                                            <th class="text-dark select-filter">Department</th>
                                            <th class="text-dark">No. of Courses Assigned/Enrolled</th>
                                            <th class="text-dark">Average Score(100%)</th>
                                            <th class="text-dark select-filter">Gender</th>
                                            <th class="text-dark">No. of Completed</th>
                                            <th class="text-dark">No. of Uncompleted</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0; $i<count($courseStaffs); $i++)

                                            @if(isset($courseStaffs[$i]))
                                                <?php $item = $courseStaffs[$i]; ?>
                                            <tr>
                                                <td class="text-dark text-center">{{ $item['i'] }}</td>
                                                <td class="text-dark">{{ $item['user_name'] }}</td>
                                                <td class="text-dark">{{ $item['department'] }}</td>
                                                <td class="text-dark">{{ $item['courses_assigned'] }}</td>
                                                <td class="text-dark">{{ $item['aggregate_score'] }}</td>
                                                <td class="text-dark">{{ $item['gender'] }}</td>
                                                <td class="text-dark">{{ $item['completed_courses'] }}</td>
                                                <td class="text-dark">{{ $item['incomplete_courses'] }}</td>
                                            </tr>
                                            @endif
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="tab-pane fade px-4" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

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
                                                    <img src="{{ asset('hr/img/phone.png') }}" width="15" alt="Phone" class="img-fluid"/>
                                                </div>
                                            </div>

                                            <div class="mx-auto device" style="
                                                                    border: 1px solid rgba(51, 204, 153, 0.1);
                                                                    border-radius: 11px;
                                                                    width: 30%;
                                                                    height: 295px;">

                                            </div>



                                            <div class="row mb-2">
                                                <div class="col-lg-5 offset-lg- text-center"><h6 class="font-weight-600 text_primary">{{ $desktop_percent }}%</h6></div>
                                                <div class="col-lg-5 offset-lg-2 text-center">
                                                    <img src="{{ asset('hr/img/pc.png') }}" width="25" alt="Computer" class="img-fluid"/>
                                                </div>
                                            </div>


                                        </div>

                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-lg-12 my-3">
                                        <div class="row h-100">
                                            <div class="col-lg-3 col-md-6 my-2">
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
                                                        Shows you have access to DavtonLMS platform until your subscription expires.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Subscription Plan</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">
                                                        @if(is_object($plan))
                                                            {{ $plan->min_staff . ' - ' . $plan->max_staff.' / '.money_price($plan->annual_cost) }}
                                                        @endif
                                                    </h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the current plan you are subscribed to on DavtonLMS Platform.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Due Date</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">
                                                        @if(is_object($subscription))
                                                            {{ $subscription->enddate }}
                                                        @endif
                                                    </h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the date on which your payment falls due.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 my-2">
                                                <div class="report-card py-3">
                                                    <h6 class="mb-2 font-18">Average Procrastination</h6>
                                                    <h1 class="font-weight-900 font-45 text_primary">{{ $avg_procrastination  }} Days</h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the number of days staff delayed their learning process.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Active Users</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">{{ $active_staff_count.'/'.$staff_count }}</h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the number of staff currently engaging with DavtonLMS platform for learning purposes.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Total Courses Bought</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">{{ $davton_course_count }}</h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the sum total of course purchased from DavtonLMS library.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Total Custom Courses</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">{{ $custom_course_count }}</h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                        Shows the sum total of courses (both regular and scorm) added by your company to foster learning amongst your staff through your dashboard.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 my-2">
                                                <div class="report-card py-3 h-100">
                                                    <h6 class="mb-2 font-18">Course completion rate</h6>
                                                    <h1 class="font-weight-900 font-60 text_primary">{{ $completion_rate }}%</h1>
                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                    The course completion shows the percentage of learners who successfully complete a course out of those who started it. It provides insights into learner engagement, course effectiveness, and content accessibility.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 my-2">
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
                                </div>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
