@extends('layouts.CompanyAdmin')
@section('content')

<!-- Page Content  -->
<div id="content">
    <div class="position-relative">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 my-4">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-12 px-0 my-4">
                        <span class="text-green text-uppercase">Survey</span>
                    </div>
                    <div class="">
                        <ul>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 1: On a scale of 1 to 10, how would you rate the clarity of the course instructions?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 2: Did the course meet your expectation?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 3: How likely are you to apply the knowledge gained from this course to your work?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 4: Were the assesment and assignment relevant to the course contentment?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 5: Did you encounter any technical details while accessing the course materials?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 6: How would you rate the responsiveness of our customer support for any issues you faced during the course?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 7: Did you find the course duration suitable for the content covered?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 8: Please share any challenges or commendations on the course and any suggestions for improvement.</li>
                        </ul>

                    </div>
                </div>



                <div class="card--dashboard mt-4 p-3">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-lg-2 my-2">
                                        <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                    </div>

                                    <div class="col-lg-12">
                                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                        <form id="filters-areas" class="row justify-content-end">
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <select class=" mr-2 custom-select my-2 font-12 dynamic_select">
                                                    <option disabled selected>Filter Company</option>
                                                    @foreach($all_companies as $comp)
                                                    <option value="?comp={{$comp->id}}">{{$comp->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- <div class="col-lg-2 col-md-4 col-sm-6 mb-3"> -->
                                            <!-- <select class=" mr-2 custom-select my-2 font-12 dynamic_select">
                                                    <option disabled selected>Filter Course</option>
                                                    @foreach($courses as $cou)
                                                    <option value="?cou={{$cou->id}}">{{ $cou->name }}</option>
                                                    @endforeach
                                                </select> -->
                                            <!-- <input name="cou" class="w-100 form-control font-13 form-border-default" id="coursetext" type="text" placeholder="Enter course title"> -->
                                            <!-- </div> -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <input required name="sd" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <input required name="ed" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Filter Date</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>



                        </div>

                    </div>
                    <table id="leaders_" class="table-responsive-lg leaders data_table dataTables_wrapper table table-striped" style="width:100%">

                        <div class="row text-center mb-3">
                            <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                <input type="text" placeholder="Search Course" class="searchitem form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                            </div>
                        </div>
                        <a onclick="return confirm('Are you sure?')" href="{{ url('export/survey_response') }}" class="btn btn-primary float-right font-14 mb-3 export-table"><i class="fa fa-file-code mr-1"></i> Export Table</a>

                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">User Details</th>
                                <th class="text-dark select-filter">Company</th>
                                <th class="text-dark select-filter">Course</th>
                                <th class="text-dark">Question 1</th>
                                <th class="text-dark select-filter">Question 2</th>
                                <th class="text-dark select-filter">Question 3</th>
                                <th class="text-dark">Question 4</th>
                                <th class="text-dark">Question 5</th>
                                <th class="text-dark">Question 6</th>
                                <th class="text-dark">Question 7</th>
                                <th class="text-dark">Question 8</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($survey as $com)

                            <tr>

                                <td> {{ $i }}</td>
                                <td>{{ $com->user->firstname }} {{ $com->user->lastname }} <br>
                                    {{ $com->user->staffid }}

                                </td>
                                <td>
                                    @foreach($com->course_user as $courseUser)
                                    @if($courseUser->company)
                                    {{ $courseUser->company['name'] }}
                                    @endif
                                    @endforeach

                                </td>
                                <td>
                                    @foreach($com->course_user as $courseUser)
                                    @if($courseUser->course)
                                    {{ $courseUser->course->name }}
                                    @endif
                                    @endforeach

                                </td>

                                <td>
                                    {{ $com->question_1 }}
                                </td>
                                <td>
                                    {{ $com->question_2 }}
                                </td>
                                <td>
                                    {{ $com->question_3 }}
                                </td>
                                <td>
                                    {{ $com->question_4 }}
                                </td>
                                <td>
                                    {{ $com->question_5 }}
                                </td>
                                <td>
                                    {{ $com->question_6 }}
                                </td>
                                <td>
                                    {{ $com->question_7 }}
                                </td>
                                <td>
                                    {{ $com->question_8 }}
                                </td>

                            </tr>
                            <?php $i++; ?>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $survey->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
