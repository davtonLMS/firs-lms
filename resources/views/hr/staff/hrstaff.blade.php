@extends('layouts.Hr')
@section('content')
    <div id="content">

        <div class="position-relative">


            <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                <div class="container-fluid">
                    <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"  >
                        <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                    </button>
                </div>
            </nav>
            <div class="row mx-md-2 my-5">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-lg-3 my-2">
                            <p class="text-green text-uppercase mb-0">Staff</p>
                        </div>
                    </div>
                    <div class="card--dashboard">
                        <section id="tabs" class="project-tab">
                            <nav>
                                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link @if($staff_tab == true) active @endif text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Staff</a>
                                    <a class="nav-item nav-link text-uppercase @if($group_tab == true) active @endif weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Learning Group</a> </div>
                            </nav>
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade px-4 @if($staff_tab == true) show active @endif " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="row">
                                                <div class="col-lg-2 my-2">
                                                    <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                </div>

                                                <div class="col-lg-12">
                                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                    <form id="filters-area" class="row justify-content-end">

                                                        <div class="col-lg-2 col-md-4 mb-2">
                                                            <select name="gid" class="custom-select select2 filter font-18 w-100">
                                                                <option value="">Gender</option>
                                                                @foreach($gender as $gen)
                                                                    <option value="{{ $gen->id }}">{{ $gen->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="col-lg-2 col-md-4 mb-2">
                                                            <select class="custom-select select2 filter font-18 w-100" name="did">
                                                                <option value="">Department</option>
                                                                @foreach($departments as $dep)
                                                                    <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input  name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="From Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input  name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <div class="col-lg-2 my-4 text-right dropleft ml-auto">
                                            <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block"   id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Upload Staff </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal">Multiple Upload</button>
                                                <hr class="p-0 m-0">
                                                <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#single-modal">Single Upload</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-4 py-5 mt-5 text-center position-relative d-none">
                                        <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                        <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p>
                                        <img src="{{ asset('hr/img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                    </div>

                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="staff" class="staff_table data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%"> 

                                            <div class="row text-center mb-3">
                                                <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                                    <form action="" method="get">
                                                        <input name="s" type="text" placeholder="Search Staff Name" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                                    </form>
                                                </div>
                                            </div>

                                            <hr>

                                            <a href="{{ url('hr/export/staff') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" >
                                                <i class="fa fa-file-code mr-1"></i> Export Table
                                            </a>
                                            <thead class="border-top--0"> 
                                            <tr >
                                                <th class="text-dark text-center selectAll">
                                                    <input type="checkbox" name="selectAll" />
                                                </th>
                                                <th class="text-dark text-center">#</th>
                                                <th class="text-dark">Full Name</th>
                                                <th class="text-dark">Email</th>
                                                <th class="text-dark select-filter">Gender</th>
                                                <th class="text-dark select-filter">Job Title</th>
                                                <th class="text-dark select-filter">Office</th>
                                                <th class="text-dark">Registered On</th>
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                            </thead>
                                            <tbody id="staffArea">
                                            @foreach($staffs as $sta)
                                            <tr  data-uid = "{{ $sta->id }}">
                                                <td class="text-center">
                                                    <input type="checkbox" id="select-tick">
                                                </td>
                                                <td class="text-dark">{{ $i }}</td>
                                                <td class="text-dark">{{ $sta->firstname.' '.$sta->lastname }} {{ $sta->staffid }}</td>
                                                <td class="text-dark">{{ $sta->email }}</td>
                                                <td class="text-dark ">
                                                    @if(is_object($sta->gender))
                                                        {{ $sta->gender->name }}
                                                    @endif
                                                </td>
                                                <td class="text-dark ">
                                                    @if(is_object($sta->subsidiary))
                                                        {{ $sta->subsidiary->name }}
                                                    @endif
                                                </td>
                                                <td class="text-dark">
                                                    @if(is_object($sta->department))
                                                        {{ $sta->department->name }}
                                                    @endif
                                                </td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($sta->created_at)) }}</td>
                                                <td class="text-dark" style="min-width: 100px">
{{--                                                    <a href="#" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline" data-toggle="modal" data-target="#edit-single-staff">View Detail</a>--}}


                                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Options <i class="fa fa-caret-down"></i>
                                                    </a>


                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item font-12 editSingleStaff"
                                                                data-fname="{{ $sta->firstname }}"
                                                                data-lname="{{ $sta->lastname }}"
                                                                data-email="{{ $sta->email }}"
                                                                data-staff_id="{{ $sta->staffid }}"
                                                                data-staff_level="{{ $sta->stafflevel }}"
                                                                data-department_id="{{ $sta->department_id }}"
                                                                data-division_id="{{ $sta->division_id }}"
                                                                data-job_title="{{ $sta->job_title }}"
                                                                data-gender_id="{{ $sta->gender_id }}"
                                                                data-phone="{{ $sta->phone }}"
                                                                data-id="{{ $sta->id }}"
                                                        >Edit Detail</a>

                                                        <a class="dropdown-item font-12" href="{{ url('hr/staff/report/'.$sta->id) }}">View report</a>
                                                        <a class="dropdown-item font-12" href="{{ url('hr/staff/course/'.$sta->id) }}">View Courses</a>
                                                        <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_staff_to_group" data-id="{{ $sta->id }}">Assign Staff to Group</a>
                                                        <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_course_to_staff" data-id="{{ $sta->id }}">Assign Course</a>
                                                        <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#edit-single-staff">View Detail</a>
                                                        @if(is_object($sta->status))
                                                            @if($sta->status->slug == 'inactive')
                                                                <a class="dropdown-item font-12" href="{{ url('hr/staff/enable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Enable Staff </a>
                                                            @else
                                                                <a class="dropdown-item font-12" href="{{ url('hr/staff/disable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Disable Staff </a>
                                                            @endif
                                                        @endif
                                                        <a class="dropdown-item font-12" href="{{ url('delete/users/'.$sta->id) }}" onclick="return confirm('Are you sure')">Delete </a>
                                                    </div>
                                                </td>
                                            </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                            </tbody>


                                        </table>


                                        <nav aria-label="..." class="px-5">
                                            <ul class="pagination custom-flex">
                                                <div class="bulk_actions" id="bulk-delete" onclick="return confirm('Are you sure you want to delete?')">

                                                    <div class="delete-selected">
                                                        <img src="{{ asset('img/trash.svg') }}" alt="bulk delete action">
                                                    </div>

                                                    Delete

                                                </div>

                                                <div class="bulk_actions bulkDis" id="bulk-disable">

{{--                                                    <div class="delete-selected">--}}
{{--                                                        <img src="{{ asset('img/ban.svg') }}" alt="bulk delete action">--}}
{{--                                                    </div>--}}

{{--                                                    Disable--}}

                                                </div>
                                            </ul>
                                        </nav>
                                        {{ $staffs->links() }}
                                    </div>

                                </div>
                                <div class="tab-pane fade px-4 @if($group_tab == true) show active @endif" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="row">

                                                <div class="col-lg-2 my-2">
                                                    <input type="text" id="searchbox-group" placeholder="Search Group" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                </div>

                                                <div class="col-lg-12">
                                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                    <form id="filters-group" class="row justify-content-end">
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="To Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <div class="col-lg-2 my-4 text-center ml-auto">
                                            <button   class="btn btn-outline--green font-13 btn-sm bg-trans btn-block" data-toggle="modal" data-target="#staff_group-modal">+ New Group</button>
                                        </div>
                                    </div>

                                    @if(isset($groups) && $groups->count() == 0)
                                    <div class="px-4 py-5 mt-5 text-center position-relative d-nones">
                                        <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Learning Group at the moment</p>
                                        <p class="mb-0 font-weight-light font-13">Click “+ New Group” to create new Group.</p> <img src="{{ asset('hr/img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                    </div>
                                    @else
                                      <div class="card--dashboard mt-4 p-3">
                                        <table id="staff_group" class="staff_table data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                            <a href="{{ url('hr/export/group') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" >
                                                <i class="fa fa-file-code mr-1"></i> Export Table
                                            </a>
                                            <thead class="border-top--0">
                                            <tr>
                                                <th class="text-dark">#</th>
                                                <th class="text-dark">Group Name</th>
                                                <th class="text-dark group-filter">No. of Staff</th>
                                                <th class="text-dark group-filter">No. of Courses</th>
                                                <th class="text-dark">Date Created</th>
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($groups as $gro)
                                            <tr>
                                                <td class="text-dark">{{ $t }}</td>
                                                <td class="text-dark">{{ $gro->name }}</td>
                                                <td class="text-dark group-filter">
                                                    @if(is_object($gro->staff))
                                                        {{ $gro->staff->count() }}
                                                    @endif
                                                </td>
                                                <td class="text-dark group-filter">
                                                    @if(is_object($gro->course))
                                                        {{ $gro->course->count() }}
                                                    @endif
                                                </td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($gro->created_at)) }}</td>
                                                <td class="text-dark" style="min-width: 100px">
                                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Options <i class="fa fa-caret-down"></i>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item font-12 editLearningGroup" data-toggle="modal" data-name="{{ $gro->name }}" data-id="{{ $gro->id }}">Edit Detail</a>
                                                        <a class="dropdown-item font-12" href="{{ url('hr/group/report/'.$gro->id) }}">View report</a>
                                                        <a class="dropdown-item font-12" href="{{ url('hr/group/staff/'.$gro->id) }}">View Staff</a>
                                                        <a class="dropdown-item font-12 assignCourseToGroupModal" data-toggle="modal" data-id="{{ $gro->id }}">Assign Course</a>

                                                        @if(is_object($gro->status))
                                                            @if($gro->status->slug == 'inactive')
                                                                <a class="dropdown-item font-12" href="{{ url('hr/group/enable/'.$gro->id) }}" onclick="return confirm('Are you sure')">Enable Group </a>
                                                            @endif
                                                        @else
                                                            <a class="dropdown-item font-12" href="{{ url('hr/group/disable/'.$gro->id) }}" onclick="return confirm('Are you sure')">Disable </a>
                                                        @endif

                                                        <a class="dropdown-item font-12" href="{{ url('hr/group/delete/'.$gro->id) }}" onclick="return confirm('Are you sure')">Delete </a>
                                                    </div>
                                                </td>
                                            </tr>
                                                <?php $t++; ?>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Learning Group Modal -->
    <div class="modal fade" id="staff_group-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create New Group</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Enter a group name" name="group_name" class="form-control">
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="submit" class="btn btn-success font-14 btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Learning Group Modal End -->

    <!--Edit Learning Group Modal -->
    <div class="modal fade" id="edit-staff-group" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Learning Group</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/learninggroup/edit') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input type="text" placeholder="Enter a group name" id="groupName" name="group_name" class="form-control" value="">
                                <input type="hidden" id="groupId" name="group_id" value="">
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button class="btn btn-success font-14 btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Learning Group Modal End -->


    @if(345==3)
    <!-- Multiple staff upload Modal -->
    <div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document"> 
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add Multiple Members of Staff</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/uploadbatch') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="text-center mt-3">
                            <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid" >
                            <p class="font-13 text-dark mt-3">
                                <a href="{{ asset('template/firs_onnboarding_template.xlsx') }}" download="download" class="text-green">Download</a> and Upload edited xlsx file here to upload staffs</p>
                        </div>

                        <div class="custom-file my-2">
                            <input type="file" name="excel" class="custom-file-input" id="customFile">
                            <div class="dummy-label">

                            </div>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>



                        <div class="row mt-5">
{{--                            <div class="col-lg-9 ml-auto mx-0">--}}
{{--                                <p class="font-13 mt-2">Download our xlsx document.--}}
{{--                                    <a class="text-blue ml-3" href="{{ asset('template/davton_staff_onboard_template.xlsx') }}">Download</a>--}}
{{--                                </p>--}}
{{--                            </div>--}}

                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="submit" class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Multiple staff upload Modal End -->
    @endif

    <!-- Multiple staff upload Modal -->
    <div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add Multiple Member of Staff</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/uploadbatch') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="text-center mt-3">
                            <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid" >  
                            <p class="font-13 text-dark mt-3">
                                <a href="{{ asset('template/firs_onnboarding_template.xlsx') }}" class="text-green">Download</a> and Upload edited xlsx file here to upload staff</p>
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
                                <button   class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Multiple staff upload Modal End -->


    <!-- single staff upload Modal -->
    <div class="modal fade" id="single-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add a Staff</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/add') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-4">
                                <input type="text" required="required" name="firstname" class="form-control rounded-0" placeholder="First Name" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" required="required" name="lastname" class="form-control rounded-0" placeholder="Last Name" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" required="required" name="email" class="form-control rounded-0" placeholder="Email" >
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-lg-4">
                                <input type="text" required="required"  name="staff_id" class="form-control rounded-0" placeholder="Staff ID" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" name="staff_phone" class="form-control rounded-0" placeholder="Staff Tel No." >
                            </div>
                            <div class="form-group col-lg-4">
                                <select type="text" class="custom-select dim" name="department_id">
                                    <option>Office</option>
                                    @foreach($department as $dep)
                                        <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="text" class="form-control rounded-0" name="staff_level" placeholder="Staff Level/Grade e.g. Supervisor, Analyst e.t.c" >
                            </div>

                            <div class="form-group col-lg-6">
                                <select type="text" class="custom-select dim" required="required" name="gender_id">
                                    <option>Select Gender</option>
                                    @foreach($gender as $gen)
                                        <option value="{{ $gen->id }}">{{ $gen->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="text" name="job_title" class="form-control rounded-0" placeholder="Job Title " >
                            </div>
                            <div class="form-group col-lg-6">
                                <select type="text" class="custom-select dim">
                                    <option>Group</option>
                                    @foreach($division as $dep)
                                        <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-4 ml-auto mx-0">
                                <button class="btn btn-success font-14 btn-block" type="submit">Add User</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- single staff upload Modal End -->

    <!-- Edit single staff Modal -->
    <div class="modal fade" id="edit-single-staff" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Staff Detail</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/edit') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-4">
                                <input type="hidden" id="ess_id" name="user_id"  >
                                <input type="text" id="ess_fname" name="firstname" class="form-control " placeholder="First Name" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" id="ess_lname" name="lastname"  class="form-control " placeholder="Last Name" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" id="ess_email" name="email"  class="form-control" placeholder="Email" >
                            </div>
                        </div>


                        <div class="form-row">
                            <div class="form-group col-lg-4">
                                <input type="text" id="ess_sid" name="staff_id"   class="form-control " placeholder="Staff ID" >
                            </div>
                            <div class="form-group col-lg-4">
                                <input type="text" id="ess_phone" name="staff_phone"  class="form-control " placeholder="Staff Tel No." >
                            </div>
                            <div class="form-group col-lg-4">
                                <select name="department_id" type="text" id="ess_did" class="custom-select">
                                    <option>Staff Department</option>
                                    @foreach($department as $dep)
                                        <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="text" id="ess_stafflevel" name="staff_level" class="form-control" placeholder="Staff Level/Grade e.g. Supervisor, Analyst e.t.c" >
                            </div>

                            <div class="form-group col-lg-6">
                                <select type="text" name="gender_id" id="ess_gid" class="custom-select" required>
                                    <option>Select Gender</option>
                                    @foreach($gender as $gen)
                                        <option value="{{ $gen->id }}">{{ $gen->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="text" name="job_title" class="form-control rounded-0" placeholder="Job Title " id="ess_jtitle">
                            </div>
                            <div class="form-group col-lg-6">
                                <select type="text" class="custom-select dim" name="division_id" id="ess_dvid">
                                    <option>Group</option>
                                    @foreach($division as $dep)
                                        <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-4 ml-auto mx-0" id="submit">
                                <button type="submit" class="btn btn-success font-14 btn-block">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- single staff upload Modal End -->


    <!-- Assign Course to Staff Modal -->
    <div class="modal fade" id="assign_course_to_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                        </span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('/hr/assignstafftocourse') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-9">
                                <select class="custom-select select2" name="course_id" style="width: 100%; height: 40px !important">
                                    <option value="">Select Course</option>
                                    @foreach($company_courses as $coc)
                                        <option value="{{ $coc->course->id }}">{{ $coc->course->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-lg-3">
                                <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="submit">Assign</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Assign Course to Staff Modal End -->


    <!-- Assign Course to Learning Group Modal -->
    <div class="modal fade" id="assign_course_to_staff_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Assign Course to Learning Group</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/assigncoursegroup') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-9">
                                <input type="hidden" id="assignCourseGroupId" name="group_id" value="">
                                <select class="custom-select select2" name="course_id" style="width: 100%; height: 40px !important">
                                    <option value="">Select Course</option>
                                    @foreach($company_courses as $coc)
                                        <option value="{{ $coc->course_id }}">{{ $coc->course->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-lg-3">
                                <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="submit">Assign</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Assign Course to Learning Group Modal End -->


    <!-- Assign Staff to Group Modal -->
    <div class="modal fade" id="assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Assign Staff to Group</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/assignstafftogroup') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-9">
                                <select class="custom-select select2" name="group_id" style="width: 100%; height: 40px !important">
                                    <option value="">Select Learning Group</option>
                                    @foreach($company_groups as $cog)
                                        <option value="{{ $cog->id }}">{{ $cog->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-lg-3">
                                <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="submit">Assign</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Assign Staff to Group Modal End -->

@endsection
