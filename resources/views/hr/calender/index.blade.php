@extends('layouts.Hr')
@section('content')
@php
use Carbon\Carbon;
$today = now()->format('Y-m-d');
@endphp
<div id="content">

    <div class="position-relative">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"> <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
            </div>
        </nav>
        <div class="row mx-md-2 my-5 ">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-12 my-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <p class="text-green text-uppercase mb-0">Training Calendar</p>
                            </div>
                            <div class="col-lg-3">

                            </div>
                            <div class="col-lg-3">
                                <button class="btn btn-outline--green font-13  btn-block" data-toggle="modal" data-target="#calender-modal"> Upload a Calender </button>
                            </div>
                        </div>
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
                <div class="card--dashboard my-5">
                    <section id="tabs" class="project-tab">
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">
                                    <thead class="border-top--0">
                                        <tr>

                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Calender Title</th>
                                            <th class="text-dark select-filter">No of Courses </th>
                                            <th class="text-dark">No of Staff</th>
                                            <th class="text-dark">Start - End Month </th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-tc-list">
                                        @foreach($trainingCalender as $calender)
                                        @php

                                        $startDate = Carbon::parse($calender->start_date)->format('d, M Y');
                                        $endDate = Carbon::parse($calender->end_date)->format('d, M Y');
                                        @endphp
                                        <tr>

                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ $calender->title }}</td>
                                            <td class="">{{ $calender->training_count}}</td>
                                            <td class="">{{ $calender->calender_staffs_count}}</td>
                                            <td class="">{{ $startDate }} - {{ $endDate }}</td>
                                            <td class="">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Options <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <!-- <a class="dropdown-item font-12" href="">Download as CSV</a> -->
                                                    <a class="dropdown-item font-12 modifyCalenderBtn" href="{{ url('hr/training-calender/modify/'.$calender->id) }}">Modify Calender</a>
                                                    <!-- <a class="dropdown-item font-12 modifyCalenderBtn"  data-id="{{ $calender->id }}" data-training="{{ json_encode($calender->training) }}" data-staffs="{{ json_encode($calender->calender_staffs) }}" data-title="{{ $calender->title }}">Modify Calender Old</a> -->
                                                    <!-- data-toggle="modal" data-target="#modify-calender-modal" --> 
                                                   
                                                    <a class="dropdown-item font-12 editCalenderBtn" data-id="{{ $calender->id }}" data-title="{{$calender->title }}" data-end="{{ $calender->end_date }}" data-start="{{ $calender->start_date }}">Edit Training Calender</a>
                                                    <a class="dropdown-item font-12 text-danger DeleteTC" data-id="{{ $calender->id }}">Delete </a>
                                                </div>

                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $trainingCalender->links() }}

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Calender Modal  -->
<div class="modal fade" id="calender-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Upload Training Calender</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/upload-training-calender') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid">
                        <p class="font-13 text-dark mt-3">
                            <a href="{{ asset('template/training_management_calander.xlsx') }}" download="training_management_calendar.xlsx" class="text-green">Download</a> and Upload edited xlsx file here to upload training calender
                        </p>
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto col-4 my-2 upload-btn-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="training" id="" placeholder="No file selected (XLSX format Only)" class="form-control rounded-0">

                                </div>
                                <div class="col-md-4">
                                    <button for="xlsx-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <input id="xlsx-upload" name='excel' type="file" accept=".xls,.xlsx" required="">
                            <span id="xlsx-chosen">No file chosen</span>
                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="title" class="form-control rounded-0" placeholder="Enter training calendar title">
                                </div>

                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto col-4 my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="">Start Date</label>
                                    <input type="date" required="required" name="start_date" id="start_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date">
                                </div>
                                <div class="col-md-6">
                                    <label for="">End Date</label>
                                    <input type="date" required="required" name="end_date" id="end_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-12 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Upload Training Calender</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Edit Calender Modal  -->
<div class="modal fade" id="edit-calender-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h6 class="modal-title text-center mx-auto">Edit Training Calender</h6>
                 
             </div>
             <div class="modal-body">
                 <form action="{{ url('hr/edit-training-calender') }}" method="post" enctype="multipart/form-data">
                     @csrf
                     <div class="form-group row mt-4">
                         <div class="col-lg-12 mx-auto col-12 my-2">
                             <div class="row">
                                 <div class="col-md-12">
                                     <input type="text" required="required" name="title" id="edit_title" class="form-control rounded-0" placeholder="Edit training calendar title">
                                     <input type="hidden" required="required" name="id" id="edit_id" class="form-control rounded-0" placeholder="Edit training calendar title">
                                 </div>
 
                             </div>
 
                         </div>
                         <div class="col-lg-12 mx-auto col-12 my-2">
                             <div class="row">
                                 <div class="col-md-12">
                                     <label for="">Edit Start Date</label>
                                     <input type="date" required="required" name="start_date" id="start_date_edit" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date">
                                 </div>
                                 <div class="col-md-12">
                                     <label for="">Edit End Date</label>
                                     <input type="date" required="required" name="end_date" id="end_date_edit" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date">
                                 </div>
                             </div>
 
                         </div>
                     </div>
 
                     <div class="row mt-5">
                         <div class="col-lg-12 ml-auto mx-0">
                             <button class="btn btn-success btn-block">Update Training Calender</button>
                         </div>
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>

<!-- Display Calender Modal  -->
<div class="modal fade" id="modify-calender-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-new " role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-left mx-auto text-green" id="TrainingCalTitle">Tech team “24 Training Calendar</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4">
                            <nav class="nav-chaningBg">
                                <div class="nav nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-home-train" role="tab" aria-controls="nav-home-train" aria-selected="true" style="border-radius:10px">Training Details</a>

                                    <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false" style="border-radius:10px">Staff Details</a>
                                </div>
                            </nav>
                        </div>
                        <div class="col-lg-5">

                        </div>
                        <div class="col-lg-3 py-3">
                            <button class="btn btn-outline--green font-13  btn-block" id="training-idid" data-toggle="modal" data-target="#training-modal"> Add new Training </button>
                            <button class="btn btn-outline--green font-13  btn-block" id="staff-idid" style="display: none;" data-toggle="modal" data-target="#staff-modal"> Add new Staff </button>
                        </div>
                    </div>


                </div>
                <div class="">
                    <div class="tab-content my-3" id="nav-tabContent">
                        <div class="tab-pane fade show active px-3" id="nav-home-train" role="tabpanel" aria-labelledby="nav-home-train-tab">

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
                                <tbody id="modal-trainings-list">
                                    <tr>
                                        <td class="">1</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12" href="">Edit</a>


                                            </div>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>
                        <!-- staff table  -->
                        <div class="tab-pane fade  px-3" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

                            <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">
                                <thead class="border-top--0">
                                    <tr>
                                        <th class="text-dark text-center">#</th>
                                        <th class="text-dark">Staff First Name</th>
                                        <th class="text-dark select-filter">Staff Last Name </th>
                                        <th class="text-dark">Email Address</th>
                                        <!-- <th class="text-dark">Gender</th> -->
                                        <th class="text-dark" style="min-width: 100px">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-staff-list">
                                    <tr>
                                        <td class="">1</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">Tech Team</td>
                                        <td class="">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 text-danger" href="">Delete Staff</a>

                                            </div>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>
                    </div>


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
                                        <option value="E-learning/ Classroom">E-learning/ Classroom</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="instructor" class="form-control rounded-0" placeholder="Enter name of Instructor">
                                    <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="calendar_id">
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
                                    <input type="datetime-local" required="required" name="start_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date">
                                </div>
                                <div class="col-md-6">
                                    <label for="">End Date</label>
                                    <input type="datetime-local" required="required" name="end_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date">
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
                                        <option value="E-learning/ Classroom">E-learning/ Classroom</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="instructor" class="form-control rounded-0" placeholder="Enter name of Instructor">
                                    <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="calendar_id">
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
                                    <input type="date" required="required" name="start_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select Start Date">
                                </div>
                                <div class="col-md-6">
                                    <label for="">End Date</label>
                                    <input type="date" required="required" name="end_date" min="{{ $today }}" class="form-control rounded-0" placeholder="Select End Date">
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


<!-- Add new staff Modal  -->
<div class="modal fade" id="staff-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add Staff to Calender</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="">
                    <div class="text-center m-3">
                        <img src="{{ asset('hr/img/staffstc.svg') }}" alt="multiple staff upload" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <nav class="nav-chaningBg">
                                <div class="nav nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-single-staff" role="tab" aria-controls="nav-single-staff" aria-selected="true" style="border-radius:10px">Add a single staff</a>

                                    <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-category" role="tab" aria-controls="nav-category" aria-selected="false" style="border-radius:10px">Add Staff by Category</a>
                                </div>
                            </nav>
                        </div>

                    </div>
                </div>

                <div class="">
                    <div class="tab-content my-3" id="nav-tabContent">
                        <div class="tab-pane fade show active px-3" id="nav-single-staff" role="tabpanel" aria-labelledby="nav-single-staff-tab">
                            <form action="{{ url('hr/add-staff-calender') }}" method="post" enctype="multipart/form-data">
                                @csrf


                                <div class="form-group row mt-4">
                                    <div class="form-group col-lg-12">
                                        <select multiple class="custom-select select2" name="user_id[]" style="width: 100%; height: 40px !important">
                                            <option value="">Select Staff</option>
                                            @foreach($all_staffs as $user)
                                            <option value="{{ $user->id }}">{{ $user->firstname.' '.$user->lastname }} {{ $user->staffid }}</option>
                                            @endforeach
                                        </select>

                                        <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="calendar_id">
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-12 ml-auto mx-0">
                                        <button type="submit" class="btn btn-success btn-block">Add Staff to Training Calendar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade  px-3" id="nav-category" role="tabpanel" aria-labelledby="nav-category-tab">
                            <div class="">
                                <form action="{{ url('hr/add-staff-calender') }}" method="post" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group row mt-4">
                                        <div class="form-group col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span>Category</span>
                                                    <input type="checkbox" id="select-tick"  class="">
                                                </div>
                                                <div class="col-lg-4">
                                                    <span>Subsidiary</span>
                                                    <input type="checkbox" id="select-tick"  class="">
                                                </div>
                                                <div class="col-lg-4">
                                                    <span>Division</span>
                                                    <input type="checkbox" id="select-tick"  class="">
                                                </div>
                                               
                                            </div>

                                            <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" placeholder="Enter name of Instructor" id="calendar_id">
                                        </div>
                                    </div>

                                    <div class="row mt-5">
                                        <div class="col-lg-12 ml-auto mx-0">
                                            <button type="submit" class="btn btn-success btn-block">Add Staff to Training Calendar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection