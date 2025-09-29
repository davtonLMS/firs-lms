@extends('layouts.Hr')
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
                <div class="col-8">
                    <p class="text-grey text-uppercase font-13">
                        <a href="{{ url()->previous() }}">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses" class="img-fluid" /> Back
                        </a>
                    </p>
                </div>
            </div>

            <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">

                            <div class="col-lg-12 px-3 my-4">
                                <span class="text-green text-uppercase mb-0">{{ $course->name }} Staff</span>
                            </div>

                            <div class="col-lg-2 my-2">
                                <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                            </div>

                            <div class="col-lg-12">
                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                <form id="filters-area" class="row justify-content-end">

                                    <div class="col-lg-2 col-md-4 mb-2">
                                        <select name="score" class="custom-select select2 filter font-18 w-100" name="department_filter">
                                            <option value="">Score</option>
                                            <option value="1">0 -49</option>
                                            <!-- <option value="1">1 - 49</option> -->
                                            <option value="2">50 - 59</option>
                                            <option value="3">60 - 69</option>
                                            <option value="4">70 - 79</option>
                                            <option value="5">80 - 100</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <input name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <input name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Filter</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <div class="col-lg-3 my-4 text-right ml-auto">
                        <!-- <button class="text-white btn btn-green btn-sm font-13 btn-block" data-toggle="modal" data-target="#assign_staff_to_group"> Add Staff to Course</button> -->

                        <button class="text-white btn btn-green btn-sm font-13 btn-block dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Add Staff to Course </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal">Multiple Upload</button>
                            <hr class="p-0 m-0">
                            <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#assign_staff_to_group">Single Upload</button>
                        </div>

                    </div>
                </div>


                @if(isset($staffs) && $staffs->count() == 0)
                <div class="px-4 py-5 mt-5 text-center position-relative d-nonex">
                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                    <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p>
                    <img src="{{ asset('hr/img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                </div>
                @else
                <div class="card--dashboard mt-4 p-3">
                    <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                        <div class="float-right mb-3" style="display:flex; align-items: center;">
                            <!-- <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2"> -->
                                <form method="get">
                                    <input type="text" name='s' placeholder="Search Staff Name" class="searchitems font-13 form-border-default bg-trans px-2" style="height: 35px;" />
                                </form>
                            <!-- </div> -->
                            <a href="{{ $exportUrl }}" class="btn btn-primary float-right font-14 export-table ml-3"><i class="fa fa-file-code mr-1"></i> Export Table</a>
                        </div>

                        <!-- <hr> -->

                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center"><input id="selectall" type="checkbox" /></th>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Full Name</th>
                                <th class="text-dark select-filter">Department</th>
                                <th class="text-dark select-filter">Gender</th>
                                <th class="text-dark">Score(100%)</th>
                                <th class="text-dark select-filter">Status</th>
                                <th class="text-dark select-filter">Certificate</th>
                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i=0; $i<count($courseStaffs); $i++)
                                <?php $item = $courseStaffs[$i]; ?>
                                <tr>
                                <td class="text-dark text-center"><input class="row-checkbox" name="id" data-incompleteid="{{$incomplete_status_id}}" data-statusid="{{$item['status_id']}}" data-userid="{{ $item['id'] }}" type="checkbox" /></td>
                                <td class="text-dark text-center">{{ $item['i'] }}</td>
                                <td class="text-dark" data-fullname="{{ $item['user_name'] }}">{{ $item['user_name'] }} {{ $item['staffid'] }}</td>
                                <td class="text-dark">{{ $item['department'] }}</td>
                                <td class="text-dark">{{ $item['gender'] }}</td>
                                <td class="text-dark">{{ $item['aggregate_score'] }}</td>
                                <td class="text-dark">{{ $item['status'] }}</td>
                                <td class="text-dark">{{ $item['status'] }}</td>
                                <td class="text-dark" style="min-width: 100px">
                                    <?php

                                    $start_date = date('Y-m-d', strtotime($item['created_at']));
                                    //get number of days between assigned date and today
                                    $daysElapsed = days_between($start_date, $today);

                                    if ($incomplete_status_id == $item['status_id']) {
                                        $url = url('hr/reassign/course_user/' . $item['id']);
                                        //                                            $modalCallUp = 'data-toggle="modal"';
                                        //                                            $modalCallUpClass = 'getCalendarForAssignmentModal';
                                        $title = "Re-assign";
                                        $hexValue = "#FFC200";
                                        $styleColor = `target='_blank'`;
                                        //                                            $fullLink = "<a ".$styleColor." target='_blank'   href='".$url."' class='btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline'>Re-assign</a>";
                                        //                                            $fullLink = "<a style='color:".$hexValue."'  data-toggle='modal'  data-url='".$url."' class='getCalendarForAssignmentModal btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline'>Re-assign</a>";
                                    } else {
                                        $url = url('hr/unassign/course_user/' . $item['id']);
                                        $title = "Un-assign";
                                        $hexValue = "";
                                        $styleColor = "";
                                        //                                            $modalCallUp = "";
                                        //                                            $modalCallUpClass = "";
                                        //                                            $areYouSure = 'return confirm("Are you sure!")';
                                        //                                            $fullLink = "<a href='".$url."' onclick='".$areYouSure."' class='btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline'>Un-assign</a>";

                                    }

                                    //                                        echo $fullLink;
                                    ?>

                                    <a style="color: {{ $hexValue }}" {{ $styleColor }} href="{{ $url }}" data-action-name="{{ $title }}" data-id="{{ $item['id'] }}" onclick="return confirm('Are you sure!')" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline">{{ $title }}</a>
                                </td>
                                </tr>
                                @endfor
                        </tbody>
                    </table>

                    <div class="inline-flex items-center none" id="showaction">
                        <button class="btn btn-outline-warning btn-sm font-12 reassign" data-action="reassign">Re-assign</button>
                        <button class="btn btn-outline-success btn-sm ml-1 font-12 unassign" data-action="unassign">Un-assign</button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Assign Staff to Group Modal -->
<div class="modal fade" id="assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/staff/course/assign/'.$course_id) }}" method="post" id="assignForm">
                    @csrf
                    <div class="modal-body">
                        <!-- <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-via-email-tab" data-toggle="tab" data-target="#nav-via-email" type="button" role="tab" aria-controls="nav-via-email" aria-selected="true">Via Email</button>
                                <button class="nav-link" id="nav-user-select-tab" data-toggle="tab" data-target="#nav-user-select" type="button" role="tab" aria-controls="nav-user-select" aria-selected="false">Via User Selection</button>
                            </div>
                        </nav> -->

                        <!-- <div class="tab-content pt-3" id="nav-tabContent"> -->
                        <!-- Via Email -->
                        <!-- <div class="tab-pane fade show active" id="nav-via-email" role="tabpanel" aria-labelledby="nav-via-email-tab">
                                <div class="form-group">
                                    <label for="emails">Enter Email(s) (comma separated)</label>
                                    <textarea name="emails" id="emails" class="form-control" rows="3" placeholder="e.g. user1@example.com, user2@example.com"></textarea>
                                </div>
                            </div> -->

                        <!-- Via User Selection -->
                        <!-- <div class="tab-pane fade" id="nav-user-select" role="tabpanel" aria-labelledby="nav-user-select-tab"> -->
                        <div class="form-group">
                            <!-- <label for="user_id">Select Staff</label> -->
                            <select multiple class="custom-select select-search-staff-user" name="user_id[]" id="user_id" style="width: 100%; height: 40px !important">
                                <!-- @foreach($all_staffs as $user)
                                        <option value="{{ $user->id }}">{{ $user->firstname.' '.$user->lastname }} ({{ $user->staffid }})</option>
                                        @endforeach -->
                            </select>
                        </div>
                        <!-- </div> -->
                        <!-- </div> -->

                        <div class="form-group mt-3 text-right">
                            <button id="assignSubmit" class="btn btn-success btn-modal" type="submit">Assign</button>
                        </div>
                    </div>
                </form>
                <!-- <form action="{{ url('hr/staff/course/assign/'.$course_id) }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-lg-9">
                            <select id="staff-select" multiple class="custom-select select2" name="user_id[]" style="width: 100%; height: 40px !important">
                                <option value="">Select Staff</option>
                                @foreach($all_staffs as $user)
                                <option value="{{ $user->id }}">{{ $user->firstname.' '.$user->lastname }} {{ $user->staffid }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-lg-3">
                            <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="submit">Assign</button>
                        </div>
                    </div>
                </form> -->
            </div>
        </div>
    </div>
</div>
<!-- Assign Staff to Group Modal End -->

<!-- upload -->
<div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Assign Multiple Staff to Course</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/staff/course/assignviaemail/'.$course_id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid">
                        <p class="font-13 text-dark mt-3">
                            <a href="{{ asset('template/davton_assign_multiple_user_to_course_via_email_template.xlsx') }}" class="text-green">Download</a> and Upload edited xlsx file here to upload staff
                        </p>
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto col-4 my-2 upload-btn-wrapper">
                            <label for="xlsx-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                Browse File (XLSX Only)
                            </label>
                            <input id="xlsx-upload" name='excel' type="file" accept=".xls,.xlsx" required="">
                            <span id="xlsx-chosen">No file chosen</span>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-3 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Assign Course to Staff Modal -->
<div class="modal fade" id="getCalendarForAssignment" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Re-assign Course</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                        <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                    </span> </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="getCalendarForAssignmentForm">
                    @csrf
                    <div class="form-row">
                        <div class="col-lg-12 my-2">
                            <div class="px-3 py-2">

                                {{-- <p>Current Start Date: {{ date('Y-m-d', strtotime(@$previous_duration->start)) }}</p>--}}
                                {{-- <p>Current Start Date: {{ date('Y-m-d', strtotime(@$previous_duration->end)) }}</p>--}}


                                <div class="form-group row">
                                    <div class="form-group col-lg-12">
                                        <p class="weight-semi-bold">Start Date and Time</p>
                                        <input name="start" type="datetime-local" id="startDateTimePicker" class="form-control datepicker" value="" data-zdp_readonly_element="false">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="form-group col-lg-12">
                                        <p class="weight-semi-bold">End Date and Time</p>
                                        <input name="end" type="datetime-local" class="form-control datepicker" id="endDateTimePicker" value="" data-zdp_readonly_element="false">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row mt-1 text-center">
                                <div class="form-group col-lg-8 mx-auto">
                                    <div class="px-3 py-2">
                                        <button type="submit" class="font-13 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Assign Course to Staff Modal End -->
<script>
    document.getElementById('assignForm').addEventListener('submit', function(e) {
        // Determine active tab
        const activeTab = document.querySelector('.nav-link.active').id;

        if (activeTab === 'nav-via-email-tab') {
            // Disable user_id selection so it doesn't submit
            document.getElementById('user_id').disabled = true;
        } else {
            // Disable email textarea
            document.getElementById('emails').disabled = true;
        }
    });
</script>


<!-- select start and end date -->
<div class="modal fade" id="select-calendar" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Select Calendar to Re-assign Course</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                        <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                    </span> </button>
            </div>
            <div class="modal-body">
                <form action="{{url('/hr/reassign/course_users')}}" method="post" id="set-calendar-to-reassign">
                    @csrf
                    <div class="form-row">
                        <div class="col-lg-12 my-2">
                            <div class="px-3 py-2">
                                <input type="hidden" name="userIds[]" class="none">
                                <input type="hidden" name="courseId" value="{{$course_id}}" class="none">

                                <div class="form-group row">
                                    <div class="form-group col-lg-12">
                                        <p class="weight-semi-bold">Start Date and Time</p>
                                        <input name="start" type="datetime-local" id="startDateTimePicker" class="form-control datepicker" value="" data-zdp_readonly_element="false">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="form-group col-lg-12">
                                        <p class="weight-semi-bold">End Date and Time</p>
                                        <input name="end" type="datetime-local" class="form-control datepicker" id="endDateTimePicker" value="" data-zdp_readonly_element="false">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row mt-1 text-center">
                                <div class="form-group col-lg-8 mx-auto">
                                    <div class="px-3 py-2">
                                        <button type="submit" class="font-13 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection