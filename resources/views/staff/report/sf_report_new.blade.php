@extends('layouts.StaffReport')
@section('content')
    <!-- Page Content 1 1-->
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
                </div>

                <div class="card--dashboard">
                    <section id="tabs" class="project-tab">
                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">STAFF SUMMARY</a>
                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">COURSE SUMMARY</a> </div>
                        </nav>
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                <div class="d-flex flex-column flex-lg-row mb-3">
                                    <div class="col-lg-2">
                                        <h6 class="text-green my-3 weight-semi-bold text-uppercase">Staff Report</h6>
                                    </div>
                                    <div class="col px-0 text-right">
                                        <!-- <button class="btn btn-green px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Excel</button>
                                        <button class="btn btn-red px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">PDF</button> -->
                                        <button class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                                    </div>
                                </div>


                                <div class="d-lg-flex px-2">

{{--                                    <div class="col-lg-3 px-3 px-lg-0 mt-2 d-flex" style="justify-content: flex-end;">--}}
{{--                                        <input type="text" class="typeahead form-control form-border-default bg-trans w-100" placeholder="Search Course, department, learning group and staff name" style="height: 35px" />--}}
{{--                                    </div>--}}


                                    <div class="col-lg-9 mt-2">
                                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                        <form id="filters-area" class="row justify-content-end">
                                            <div class="col-md-4 col-sm-6 mb-3">
                                                <input required name="fromDate" class="inputdatepicker timepicker w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                            </div>
                                            <div class="col-md-4 col-sm-6 mb-3">
                                                <input required name="toDate" class="inputdatepicker timepicker datetimepicker w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-8 my-3">
                                        <div class="report-card py-3 h-100">
                                            <h6 class="mb-4 font-18">Overall</h6>
                                            <div class="el-chart-w">
                                                <div class="el-chart-w">
                                                    <canvas height="183" id="overall_data" width="379" style="display: block; width: 379px; height: 183px;" class="chartjs-render-monitor"></canvas>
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
                                                    <strong>{{ $totalQuizQuestion }}</strong><span>Questions</span>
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
                                </div>

                                <div>
                                    <div class="row mt-3">
                                        <div class="col-lg-12 my-3">
                                            <div class="row h-100">
                                                <div class="col-lg-4 my-2">
                                                    <div class="report-card py-3">
                                                        <h6 class="mb-2 font-18">Most Active Day</h6>
                                                        <h1 class="font-weight-900 font-45 text_primary">{{ $most_active_day }}</h1>
                                                        <p class="font-12 text-dim mb-0 font-weight-light">
                                                            Shows your most proactive day to learning through DavtonLMS Platform.
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 my-2">
                                                    <div class="report-card py-3">
                                                        <h6 class="mb-2 font-18">Hours Spent on Learning</h6>
                                                        <h1 class="font-weight-900 font-45 text_primary">{{ $learning_hours  }} Mins</h1>
                                                        <p class="font-12 text-dim mb-0 font-weight-light">
                                                            Shows the time spent on course (s) assigned to you by your HR.
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 my-2">
                                                    <div class="report-card py-3">
                                                        <h6 class="mb-2 font-18">Average Procrastination</h6>
                                                        <h1 class="font-weight-900 font-45 text_primary">{{ $avg_procrastination  }} Days</h1>
                                                        <p class="font-12 text-dim mb-0 font-weight-light">
                                                            Shows the number of days you delayed in your learning process.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        @if(234==2)
                                            <div class="col-lg-5 my-3 py-2">
                                                <div class="row h-100">
                                                    <div class="col-lg-12">
                                                        <div class="px-3 report-card h-100">
                                                            <h6 id="caption" class="mt-3 mb-5 font-18">Average Procrastination</h6>

                                                            <div class="col-lg-6 my-2">
                                                                <div class="report-card py-3">
                                                                    <h6 class="mb-2 font-18">Hours Spent on Learning</h6>
                                                                    <h1 class="font-weight-900 font-45 text_primary">{{ $learning_hours  }} Mins</h1>
                                                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                                                        This place would contain explaination of the what this card shows.
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <h6 class="mt-4 font-25 text_primary font-weight-600">Average 21 days</h6>
                                                            <p class="text-dim font-13 font-weight-light mb-0">This place would contain explaination of the what this card shows Bla bla bla.</p>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade px-4" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">

                                            <div class="col-lg-12">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form id="filters-group" class="row justify-content-end">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="card--dashboard mt-4 p-3">
                                    <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                                        <div class="row text-center mb-3">
                                            <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                                <input type="text" placeholder="Search Course Title" class="searchitem form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                            </div>
                                        </div>

                                        <hr>

                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark">#</th>
                                            <th class="text-dark">Course Title</th>
                                            <th class="text-dark">Score(100%)</th>
                                            <th class="text-dark select-filter">Grade</th>
                                            <th class="text-dark select-filter">Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0; $i<count($courseStaffs); $i++)

                                            @if(isset($courseStaffs[$i]))
                                                <?php $item = $courseStaffs[$i]; ?>
                                                <tr>
                                                    <td class="text-dark text-center">{{ $item['i'] }}</td>
                                                    <td class="text-dark">{{ $item['courseName'] }}</td>
                                                    <td class="text-dark">{{ $item['score'] }}</td>
                                                    <td class="text-dark">{{ $item['grade'] }}</td>
                                                    <td class="text-dark">{{ $item['status'] }}</td>
                                                </tr>
                                            @endif
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

@endsection

