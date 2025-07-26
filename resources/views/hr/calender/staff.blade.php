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
                    <h6 class="modal-title text-left mx-auto text-green">Manage Staff </h6>
                </div>
                <div class="col-lg-6">

                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row">
                        <!-- <div class="col-lg-12 py-1">
                            <div class="card--dashboard p-4">
                                <div class="row">

                                    <div class="col-lg-6">
                                        <nav class="nav-chaningBg">
                                            <div class="nav nav-fill" id="nav-tab" role="tablist">
                                                <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-single-staff" role="tab" aria-controls="nav-single-staff" aria-selected="true" style="border-radius:10px">Add a single staff</a>

                                                <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-category" role="tab" aria-controls="nav-category" aria-selected="false" style="border-radius:10px">Add Staff by Category</a>
                                            </div>
                                        </nav>
                                    </div>
                                    <div class="col-lg-6">

                                    </div>
                                    <div class="col-lg-12 py-3">
                                        <div class="tab-content my-3" id="nav-tabContent">

                                            <div class="tab-pane fade show active px-3" id="nav-single-staff" role="tabpanel" aria-labelledby="nav-single-staff-tab">
                                                <form action="{{ url('hr/add-staff-calender') }}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group row mt-4">
                                                        <div class="col-lg-4"></div>
                                                        <div class="form-group col-lg-4">
                                                            <select multiple class="custom-select select-search-staff-user" name="user_id[]" style="width: 100%; height: 40px !important">
                                                              
                                                            </select>

                                                            <input type="hidden" required="required" name="tcalender_id" class="form-control rounded-0 calendar_id" value="{{ $training->trainingcalender_id }}">

                                                            <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" value="{{ $training->id }}">
                                                        </div>
                                                        <div class="col-lg-4"></div>
                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="col-lg-4"></div>
                                                        <div class="col-lg-4 ml-auto mx-0">
                                                            <button type="submit" class="btn btn-success btn-block">Add Staff to Training</button>
                                                        </div>
                                                        <div class="col-lg-4"></div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="tab-pane fade  px-3" id="nav-category" role="tabpanel" aria-labelledby="nav-category-tab">
                                                <div class="">
                                                    <form action="{{ url('hr/add-staff-calender') }}" method="post" enctype="multipart/form-data">
                                                        @csrf

                                                        <div class="form-group row mt-4">
                                                            <div class="form-group col-lg-10">
                                                                <div class="row">
                                                                    <div class="col-lg-4 col-4">
                                                                        <div class="custom-checkky m-1" data-target="#category-view">
                                                                            <span>Department</span>
                                                                            <input type="checkbox" class="select-tick">
                                                                        </div>



                                                                        <div class="mt-3" id="category-view" class="toggle-view" style="display: none;">
                                                                            <select multiple class="custom-select select2" name="department[]" style="width: 100%; height: 40px !important">
                                                                                <option value="">Select Department</option>
                                                                                @foreach($department as $dept)
                                                                                <option value="{{ $dept->id }}">{{ $dept->name }}
                                                                                    @if(is_object($dept->staff))
                                                                                    ({{ $dept->staff->count() }})
                                                                                    @endif
                                                                                </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-4 col-4">
                                                                        <div class="custom-checkky m-1" data-target="#subsidiary-view">
                                                                            <span>Subsidiary</span>
                                                                            <input type="checkbox" class="select-tick">
                                                                        </div>

                                                                        <div class="mt-3" id="subsidiary-view" class="toggle-view" style="display: none;">
                                                                            <select multiple class="custom-select select2" name="subsidiary[]" style="width: 100%; height: 40px !important">
                                                                                <option value="">Select Subsidiary</option>
                                                                                @foreach($subsidiary as $subs)
                                                                                <option value="{{ $subs->id }}">{{ $subs->name }}
                                                                                    @if(is_object($subs->staff))
                                                                                    ({{ $subs->staff->count() }})
                                                                                    @endif
                                                                                </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-4 col-4 ">
                                                                        <div class="custom-checkky m-1" data-target="#division-view">
                                                                            <span>Division</span>
                                                                            <input type="checkbox" class="select-tick">
                                                                        </div>

                                                                        <div class="mt-3" id="division-view" class="toggle-view" style="display: none;"> <select multiple class="custom-select select2" name="division[]" style="width: 100%; height: 40px !important">
                                                                                <option value="">Select Division</option>
                                                                                @foreach($division as $div)
                                                                                <option value="{{ $div->id }}">{{ $div->name }}
                                                                                    @if(is_object($div->staff))
                                                                                    ({{ $div->staff->count() }})
                                                                                    @endif
                                                                                </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" required="required" name="tcalender_id" class="form-control rounded-0 calendar_id" value="{{ $training->trainingcalender_id }}">

                                                                    <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" value="{{ $training->id }}">

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="row mt-5">
                                                            <div class="col-lg-4 ml-auto mx-0">
                                                                <button type="submit" class="btn btn-success btn-block">Add staffs in Selected Item to Training </button>
                                                            </div>
                                                            <div class="col-lg-8"></div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr> -->
                        <div class="col-lg-12 py-3">
                            <div class="text-right">
                                <div class="col-lg-3 my-4 text-right ml-auto">
                                    <!-- <button class="text-white btn btn-green btn-sm font-13 btn-block" data-toggle="modal" data-target="#assign_staff_to_group"> Add Staff to Course</button> -->

                                    <button class="text-white btn btn-green btn-sm font-13 btn-block dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Add Staff to Training </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal">Upload File</button>
                                        <hr class="p-0 m-0">
                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#category-modal">By Category</button>
                                        <hr class="p-0 m-0">
                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#assign_staff_to_group">Single Upload</button>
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
                                                        <th class="text-dark">Staff First Name </th>
                                                        <th class="text-dark select-filter">Staff Last Name </th>
                                                        <th class="text-dark">Email Address</th>
                                                        <th class="text-dark">Gender</th>
                                                        <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="modal-tc-list">
                                                    @foreach($staffs as $staff)
                                                    <tr>

                                                        <td class="">{{ $i }}</td>
                                                        <td class="">{{ $staff->users?->firstname ?  $staff->users->firstname : ""}}</td>
                                                        <td class="">{{ $staff->users->lastname }}</td>
                                                        <td class="">{{ $staff->users->email }}</td>
                                                        <td class="">{{ $staff->users->gender->name }}</td>
                                                        <td class="">
                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Options <i class="fa fa-caret-down"></i>
                                                            </a>
                                                            <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item font-12 text-danger DeleteStafftrain" data-staff-train="{{$staff->id}}"
                                                                    data-calender="{{$staff->trainingcalender_id}}"
                                                                    data-training="{{$staff->training_id}}">Delete Staff</a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            {{ $staffs->links() }}
                                        </div>

                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>

<!-- by selection -->
<div class="modal fade" id="assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Assign Staff</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/add-staff-calender') }}" method="post" id="assignForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <select multiple class="custom-select select-search-staff-user" name="user_id[]" id="user_id" style="width: 100%; height: 40px !important">
                            </select>

                            <input type="hidden" required="required" name="tcalender_id" class="form-control rounded-0 calendar_id" value="{{ $training->trainingcalender_id }}">
                            <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" value="{{ $training->id }}">
                        </div>


                        <div class="form-group mt-3 text-right">
                            <button id="assignSubmit" class="btn btn-success btn-modal" type="submit">Assign</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- By file upload -->
<div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Upload Staff Emails for Training</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/upload-training-calender-staff') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" required="required" name="tcalender_id" class="form-control rounded-0 calendar_id" value="{{ $training->trainingcalender_id }}">
                    <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" value="{{ $training->id }}">

                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/xls.svg') }}" alt="staff upload" class="img-fluid">
                        <p class="font-13 text-dark mt-3">
                            <a href="{{ asset('template/davton_assign_multiple_user_to_course_via_email_template.xlsx') }}" download="download" class="text-green">Download</a> and Upload edited xlsx file here to upload staffs
                        </p>
                    </div>

                    <div class="custom-file my-2">
                        <input type="file" name="excel" class="custom-file-input" id="customFile">
                        <div class="dummy-label">

                        </div>
                        <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>



                    <div class="row mt-5">
                        <div class="col-lg-3 ml-auto mx-0">
                            <button type="submit" class="btn btn-success btn-block">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- By category -->
<div class="modal fade" id="category-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add Staff by Category</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/add-staff-calender') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row mt-4">
                        <!-- <div class="form-group col-lg-10">
                            <div class="row"> -->
                                <div class="col-lg-12 col-12">
                                    <div class="custom-checkky m-1" data-target="#category-view">
                                        <span>Department</span>
                                        <input type="checkbox" class="select-tick">
                                    </div>

                                    <div class="mt-3" id="category-view" class="toggle-view" style="display: none;">
                                        <select multiple class="custom-select select2" name="department[]" style="width: 100%; height: 40px !important">
                                            <option value="">Select Department</option>
                                            @foreach($department as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->name }}
                                                @if(is_object($dept->staff))
                                                ({{ $dept->staff->count() }})
                                                @endif
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-12">
                                    <div class="custom-checkky m-1" data-target="#subsidiary-view">
                                        <span>Subsidiary</span>
                                        <input type="checkbox" class="select-tick">
                                    </div>

                                    <div class="mt-3" id="subsidiary-view" class="toggle-view" style="display: none;">
                                        <select multiple class="custom-select select2" name="subsidiary[]" style="width: 100%; height: 40px !important">
                                            <option value="">Select Subsidiary</option>
                                            @foreach($subsidiary as $subs)
                                            <option value="{{ $subs->id }}">{{ $subs->name }}
                                                @if(is_object($subs->staff))
                                                ({{ $subs->staff->count() }})
                                                @endif
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-12 ">
                                    <div class="custom-checkky m-1" data-target="#division-view">
                                        <span>Division</span>
                                        <input type="checkbox" class="select-tick">
                                    </div>

                                    <div class="mt-3" id="division-view" class="toggle-view" style="display: none;"> <select multiple class="custom-select select2" name="division[]" style="width: 100%; height: 40px !important">
                                            <option value="">Select Division</option>
                                            @foreach($division as $div)
                                            <option value="{{ $div->id }}">{{ $div->name }}
                                                @if(is_object($div->staff))
                                                ({{ $div->staff->count() }})
                                                @endif
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" required="required" name="tcalender_id" class="form-control rounded-0 calendar_id" value="{{ $training->trainingcalender_id }}">

                                <input type="hidden" required="required" name="calendar_id" class="form-control rounded-0 calendar_id" value="{{ $training->id }}">

                            <!-- </div>

                        </div> -->

                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-10 mx-auto">
                            <button type="submit" class="btn btn-success btn-block">Add staffs in Selected Item to Training </button>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection