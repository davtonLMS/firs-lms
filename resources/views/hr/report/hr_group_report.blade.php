@extends('layouts.Hr')
@section('content')

    <!-- Page Content  -->

    <div id="content">

        <div class="position-relative">


            <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                <div class="container-fluid">
                    <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"  > <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
                </div>
            </nav>
            <div class="row mx-md-2 my-5">
                <div class="col-md-12">
                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-grey text-uppercase font-13">
                                <a href="{{ url()->previous() }}">
                                    <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back</a></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3 my-3">
                            <p class="text-green text-uppercase mb-0">Learning Group Report</p>
                        </div>

                    </div>
                    <div class="card--dashboard">
                        <section id="tabs" class="project-tab">
                            <nav>
                                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Courses</a>
                                    <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Staff in Group</a> </div>
                            </nav>
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                            <thead class="border-top--0">
                                            <tr>
                                                <th class="text-dark">#</th>
                                                <th class="text-dark">Course Title</th>
                                                <th class="text-dark">Date Assigned</th>
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($course as $cou)
                                                @if(is_object($cou->course))
                                                    <tr>
                                                        <td class="text-dark">{{ $i }}</td>
                                                        <td class="text-dark">{{ $cou->course->name }}</td>
                                                        <td class="text-dark">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                                        <td>
                                                            <a href="{{ url('hr/course/report/'.$cou->course_id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline edit_id">View report</a>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php $i++; ?>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade px-4" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">


                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="staff_group" class="table-responsive-lg text-center leaders dataTables_wrapper table table-striped" style="width:100%">

                                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                            <thead class="border-top--0">
                                            <tr>
                                                <th class="text-dark">#</th>
                                                <th class="text-dark">Full Name</th>
                                                <th class="text-dark group-filter">Department</th>
{{--                                                <th class="text-dark">Average Score (100%)</th>--}}
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($staff as $sta)
                                                @if(is_object($sta->user))
                                                <tr>
                                                    <td class="text-dark">{{ $j }}</td>
                                                    <td class="text-dark">{{ $sta->user->firstname.' '.$sta->user->lastname }}</td>
                                                    <td class="text-dark group-filter">@if(is_object($sta->user->department)){{ $sta->user->department->name }}@endif</td>
{{--                                                    <th class="text-dark">Average Score (100%)</th>--}}
                                                    <td>
                                                        <a href="{{ url('hr/staff/report/'.$sta->user->id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline edit_id">View report</a>
                                                    </td>
                                                </tr>
                                                @endif
                                            @endforeach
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
    </div>

    @if(344==4)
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
                    <div class="col px-0 my-3">
                        <a href="{{ url('hr/staff') }}" class="text-grey" class="fkont-13">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                    </div>
                </div>
                <div class="d-flex flex-column flex-lg-row mb-5">
                    <div class="col-lg-2 px-0">
                        <p class="text-green text-uppercase mb-0 mt-2">
                            REPORTS</p>
                    </div>

                    <div class="col-lg-3 px-0 my-">
                        <input type="text" class="typeahead form-control form-border-default bg-trans" placeholder="Search Course, department, learning group and staff name" />
                    </div>

                    <div class="col px-0 text-right">
                        <select class="col-lg-3 mr-2 custom-select my-2 font-12" style="border: 1px solid #4F4F4F; background-color: #fff0;">
                            <option disabled selected>All Courses</option>
                            <option value="Filter">Filter</option>
                            <option value="WY">Wyoming</option>

                            <optgroup label="Pacific Time Zone">
                                <option value="CA">California</option>
                                <option value="NV">Nevada</option>
                                <option value="OR">Oregon</option>
                                <option value="WA">Washington</option>
                            </optgroup>
                        </select>

                        <button class="btn btn-green px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Excel</button>
                        <button class="btn btn-red px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">PDF</button>
                        <button class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                    </div>
                </div>
                <!-- <div class="d-flex flex-column flex-lg-row mb-5">
                    <div class="col-lg-2 px-0">
                        <p class="text-green text-uppercase mb-0 mt-2">
                            REPORTS</p>
                    </div>
                </div> -->

                <div class="card--dashboard">
                    <div class="d-flex border-bottom px-2">
                        <div class="col-lg-3">
                            <h6 class="text-green my-3 weight-semi-bold text-uppercase">Staff Report</h6>
                        </div>

                        <div class="col-lg-9 mt-2">
                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                            <form id="filters-area" class="row justify-content-end">
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                </div>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row p-3">
                        <div class="col-lg-8 my-3">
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
                                        <strong>142</strong><span>Total Orders</span>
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
                </div>

                <div>
                    <div class="row mt-3">
                        <div class="col-lg-7 my-3">
                            <div class="row h-100">
                                <div class="col-lg-6 my-2">
                                    <div class="report-card py-3">
                                        <h6 class="mb-2 font-18">Most Active Day</h6>
                                        <h1 class="font-weight-900 font-60 text_primary">Thurs</h1>
                                        <p class="font-12 text-dim mb-0 font-weight-light">
                                            This place would contain explaination of the what this card shows.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-6 my-2">
                                    <div class="report-card py-3">
                                        <h6 class="mb-2 font-18">Hours Spent on Learning</h6>
                                        <h1 class="font-weight-900 font-60 text_primary">54Hrs</h1>
                                        <p class="font-12 text-dim mb-0 font-weight-light">
                                            This place would contain explaination of the what this card shows.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-5 my-3 py-2">
                            <div class="row h-100">
                                <div class="col-lg-12">
                                    <div class="px-3 report-card h-100">
                                        <h6 id="caption" class="mt-3 mb-5 font-18">Average Procrastination</h6>

                                        <div class="el-chart-w">
                                            <div class="el-chart-w">
                                                <canvas height="183" id="procastination" width="379" style="display: block; width: 379px; height: 183px;" class="chartjs-render-monitor"></canvas>
                                            </div>
                                        </div>

                                        <h6 class="mt-4 font-25 text_primary font-weight-600">Average 21 days</h6>
                                        <p class="text-dim font-13 font-weight-light mb-0">This place would contain explaination of the what this card shows Bla bla bla.</p>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

 @endsection
