@extends('layouts.Hr')
@section('content')
@php
use Carbon\Carbon;
$today = now()->format('Y-m-d');
@endphp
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
                <div class="col-8">
                    <p class="text-grey text-uppercase font-13">
                        <a href="{{ url()->previous() }}">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses" class="img-fluid" /> Back
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-12 my-2">
            <div class="row">
                <div class="col-lg-6">
                    <h6 class="modal-title text-left mx-auto text-green">{{$trainingCalender->title}} Training Calendar</h6>
                </div>
                <div class="col-lg-6">

                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row">
                        <div class="col-lg-4">
                            <nav class="nav-chaningBg">
                                <div class="nav nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-home-train" role="tab" aria-controls="nav-home-train" aria-selected="true" style="border-radius:10px">Training Details</a>

                                    <!-- <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false" style="border-radius:10px">Staff Details</a> -->
                                </div>
                            </nav>
                        </div>
                        <div class="col-lg-5">

                        </div>
                        <div class="col-lg-3 py-3">
                            <button class="btn btn-outline--green font-13  btn-block" id="training-idid" data-toggle="modal" data-target="#training-modal"> Add new Training </button>
                            <!-- <button class="btn btn-outline--green font-13  btn-block" id="staff-idid" style="display: none;" data-toggle="modal" data-target="#staff-modal"> Add new Staff </button> -->
                        </div>
                    </div>

                    <hr>
                    <div class="row text-center mb-3">
                        <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                            <form action="" method="get">
                                <input name="s" type="text" placeholder="Search Training calender" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                            </form>
                        </div>
                    </div>
                </div>



                <div class="card--dashboard my-5">
                    <section id="tabs" class="project-tab">
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active px-3" id="nav-home-train" role="tabpanel" aria-labelledby="nav-home-tab">

                                <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">
                                    <thead class="border-top--0">
                                        <tr>

                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Course Title</th>
                                            <th class="text-dark select-filter">Mode of Training </th>
                                            <th class="text-dark">Course Instructor</th>
                                            <th class="text-dark">Extra - material link</th>
                                            <th class="text-dark">Classroom Venue</th>
                                            <th class="text-dark">Start - End Date </th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-tc-list">
                                        @foreach($training as $calender)
                                        @php

                                            $startDate = Carbon::parse($calender->start_date)->format('d, M Y');
                                            $endDate = Carbon::parse($calender->end_date)->format('d, M Y');
                                        @endphp
                                        <tr>

                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ $calender->title }}</td>
                                            <td class="">{{ $calender->type}}</td>
                                            <td class="">{{ $calender->instructor}}</td>
                                            <td class="">{{ $calender->extra_material_link}}</td>
                                            <td class="">{{ $calender->location}}</td>
                                            <td class="">{{ $startDate }} - {{ $endDate }}</td>
                                            <td class="">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Options <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item font-12 TrainingEditBtn" data-id="{{ $calender->id }}" data-title="{{$calender->title }}" data-end="{{ $calender->end_date }}" data-start="{{ $calender->start_date }}" data-type="{{ $calender->type }}" data-instructor="{{ $calender->instructor }}" data-location="{{ $calender->location }}" data-extra_material_link="{{ $calender->extra_material_link }}">Edit Details</a>
                                                    <a class="dropdown-item font-12 " href="{{ url('hr/training-calender/training/staffs/'.$calender->trainingcalender_id .'/'.$calender->id) }}">Add Staff</a>
                                                    @if($calender->type == 'In-person classroom' || $calender->type == 'Hybrid' || $calender->type == 'Classroom' || $calender->type == 'E-learning/ Classroom' )
                                                    <a class="dropdown-item font-12 " href="{{ url('hr/training-calender/training/attendance/'.$calender->trainingcalender_id .'/'.$calender->id) }}">Mark Attendance</a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $training->links() }}

                            </div>
                            <!-- staff table  -->
                            <!-- <div class="tab-pane fade  px-3" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

                                <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">
                                    <thead class="border-top--0">
                                        <tr>

                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Course Title</th>
                                            <th class="text-dark select-filter">No of Staffs </th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-tc-list">
                                        @foreach($training as $calender)
                                        @php

                                        $startDate = Carbon::parse($calender->start_date)->format('d, M Y');
                                        $endDate = Carbon::parse($calender->end_date)->format('d, M Y');
                                        @endphp
                                        <tr>

                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ $calender->title }}</td>
                                            <td class="">{{ $calender->type}}</td>
                                            <td class="">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Options <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item font-12 TrainingEditBtn" data-training="{{$calender->start_date}}">Edit</a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $training->links() }}

                            </div> -->
                        </div>
                    </section>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add new Training Modal  -->
<div class="modal fade" id="training-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add a New Training</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/add-training-calender') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/training-calender.svg') }}" alt="multiple staff upload" class="img-fluid">
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="title" class="form-control rounded-0" placeholder="Enter Course Title">
                                </div>

                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <select name="mode" class="custom-select   font-18 w-100">
                                        <option value="">Mode of Training</option>

                                        <option value="E-learning">E-learning</option>
                                        <option value="Classroom">Classroom</option>
                                        <option value="Hybrid">Hybrid</option>
                                        <!-- <option value="E-learning/ Classroom">E-learning/ Classroom</option> -->
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="instructor" class="form-control rounded-0" placeholder="Enter name of Instructor">
                                    <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="calendar_id" value="{{$trainingCalender->id}}">
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" required="required" name="material_link" class="form-control rounded-0" placeholder="Enter extra material link">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="location" class="form-control rounded-0" placeholder="Enter Classroom Venue">
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="">Start Date</label>
                                    <input type="datetime-local" required="required" name="start_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date" id="EditStartTraining">
                                </div>
                                <div class="col-md-6">
                                    <label for="">End Date</label>
                                    <input type="datetime-local" required="required" name="end_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date" id="EditEndTraining">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-12 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Add Course to Training Calendar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Update Training Modal  -->
<div class="modal fade" id="update-training-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Update Training</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/edit-training') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/training-calender.svg') }}" alt="multiple staff upload" class="img-fluid">
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="title" class="form-control rounded-0" placeholder="Enter Course Title" id="EditTitleTraining">
                                </div>

                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <select name="mode" class="custom-select  font-18 w-100" id="EditModeTraining">
                                        <option value="">Mode of Training</option>

                                        <option value="E-learning">E-learning</option>
                                        <option value="Classroom">Classroom</option>
                                        <option value="Hybrid">Hybrid</option>
                                        <!-- <option value="E-learning/ Classroom">E-learning/ Classroom</option> -->
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="instructor" class="form-control rounded-0" placeholder="Enter name of Instructor" id="EditInsTraining">
                                    <input type="hidden" required="required" name="training_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="EditTrainingIdTraining">
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="material_link" class="form-control rounded-0" placeholder="Enter extra material link" id="EditMatLinkTraining">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="location" class="form-control rounded-0" placeholder="Enter Classroom Venue" id="EditLocaTraining">
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="">Start Date</label>
                                    <input type="datetime-local" required="required" name="start_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date" id="EditStartTrainingE">
                                </div>
                                <div class="col-md-6">
                                    <label for="">End Date</label>
                                    <input type="datetime-local" required="required" name="end_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date" id="EditDateTraining">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-12 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Add Course to Training Calendar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection