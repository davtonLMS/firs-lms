@extends('layouts.CompanyAdmin')
@section('content')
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
                                <div class="col px-0 my-3">
                                    <a href="{{ url()->previous() }}" class="text-grey" class="fkont-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 my-2">
                                    <p class="text-green text-uppercase mb-0">Staff</p>
                                </div>



                            </div>
                            <div class="card--dashboard">
                                <section id="tabs" class="project-tab">
                                    <nav>
                                        <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist"> <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Staff</a> <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Learning Group</a> </div>
                                    </nav>
                                    <div class="tab-content my-3" id="nav-tabContent">
                                        <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                   <div class="row">
                                                        <div class="col-lg-2 my-2">
                                                            <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                            <form id="filters-area" class="row justify-content-end">
                                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                    <input name="sd" class="datepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="From Date:">
                                                                </div>
                                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                    <input name="ed" class="datepicker w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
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
                                                <img src="{{ asset('img/sad.png') }}" class="img-fluid mt-5" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                                <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p>
                                                <img src="{{ asset('img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                            </div>

                                            <div class="card--dashboard mt-4 p-3">
                                                <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                                                    <thead class="border-top--0">
                                                        <tr>
                                                            <th class="text-dark text-center">#</th>
                                                            <th class="text-dark">Full Name</th>
                                                            <th class="text-dark">Email</th>
                                                            <th class="text-dark select-filter">Gender</th>
                                                            <th class="text-dark select-filter">Department</th>
                                                            <th class="text-dark">Registered On</th>
                                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($staffs as $sta)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $i }}</td>
                                                        <td class="text-dark">{{ $sta->firstname. ' ' . $sta->lastname }}</td>
                                                        <td class="text-dark">{{ $sta->email }}</td>
                                                        <td class="text-dark select-filter">
                                                            @if(is_object($sta->gender))
                                                                {{ $sta->gender->name }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark select-filter">
                                                            @if(is_object($sta->department))
                                                                {{ $sta->department->name }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark">{{ $sta->created_at }}</td>
                                                        <td class="text-dark" style="min-width: 100px">

                                                            <a href="#" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline adminEditStaff"  data-uid="{{ $sta->id }}" data-cid="{{ $sta->company_id }}" data-gid="{{ $sta->gender_id }}">View Detail</a>
                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-caret-down"></i>
                                                            </a>


                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item font-12" href="{{ url('staff/report/'.$sta->id) }}">View report</a>

                                                                <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_staff_to_group" data-id="{{ $sta->id }}">Assign Staff to Group</a>
                                                                <a class="dropdown-item font-12 get_id adminAssignCourseToStaff" href="#" data-uid="{{ $sta->id }}"  data-id="{{ $sta->id }}">Assign Course</a>


                                                                @if(is_object($sta->status))
                                                                    @if($sta->status->slug == 'inactive')
                                                                        <a class="dropdown-item font-12" href="{{ url('staff/enable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Enable Staff </a>
                                                                    @else
                                                                        <a class="dropdown-item font-12" href="{{ url('staff/disable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Disable Staff </a>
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
                                                {{ $staffs->links() }}
                                            </div>

                                        </div>



                                        <div class="tab-pane fade px-4" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="">

                                                        <div class="col-lg-2 my-2">
                                                            <input type="text" id="searchbox-group" placeholder="Search Group" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                            <form id="filters-group" class="row justify-content-end">
                                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                    <input name="sd" class="datepicker w-100 form-control font-13 form-border-default" id="min-group" type="text" placeholder="From Date:">
                                                                </div>
                                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                    <input name="ed" class="datepicker w-100 form-control font-13 form-border-default" id="max-group" type="text" placeholder="To Date:">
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

                                            <div class="px-4 py-5 mt-5 text-center position-relative d-none"> <img src="img/sad.png" class="img-fluid mt-5" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of Learning Group at the</p>
                                                <p class="mb-0 font-weight-light font-13">Click “+ New Group” to create new Group.</p> <img src="img/Arrow.png" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                            </div>

                                            <div class="card--dashboard mt-4 p-3">
                                                <table id="staff_group" class="data_table table-responsive-lg text-center leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                                                    <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark">#</th>
                                                        <th class="text-dark">Group Name</th>
                                                        <th class="text-dark group-filter">No. of Staff</th>
                                                        <th class="text-dark group-filter">Company</th>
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
                                                                @if(is_object($gro->company))
                                                                    {{ $gro->company->name }}
                                                                @endif
                                                            </td>
                                                            <td class="text-dark">{{ date('Y-m-d', strtotime($gro->created_at)) }}</td>
                                                            <td class="text-dark" style="min-width: 100px">
{{--                                                                <a href="#" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline adminEditGroup" data-id="{{ $gro->id }}" data-groupname="{{ $gro->name }}">Edit Detail</a>--}}
{{--                                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
{{--                                                                    <i class="fa fa-caret-down"></i>--}}
{{--                                                                </a>--}}

                                                                <button class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline adminEditGroup" data-toggle="modal" data-name="{{ $gro->name }}" data-id="{{ $gro->id }}">Edit Detail</button>
                                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-caret-down"></i>
                                                                </a>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a class="dropdown-item font-12" href="{{ url('group/report/'.$gro->id) }}">View report</a>
                                                                    <a class="dropdown-item font-12" href="{{ url('group/staff/'.$gro->id) }}">View Staff</a>
{{--                                                                    <a class="dropdown-item font-12 get_id adminGroupAssignCourse" href="#" data-id="{{ $gro->id }}">Assign Course</a>--}}

                                                                    <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_course_to_staff_group" data-id="{{ $gro->id }}">Assign Course</a>

                                                                @if(is_object($gro->status))
                                                                        @if($gro->status->slug == 'inactive')
                                                                            <a class="dropdown-item font-12" href="{{ url('group/enable/'.$gro->id) }}" onclick="return confirm('Are you sure')">Enable Group </a>
                                                                        @endif
                                                                    @else
                                                                        <a class="dropdown-item font-12" href="{{ url('group/disable/'.$gro->id) }}" onclick="return confirm('Are you sure')">Disable </a>
                                                                    @endif

                                                                    <a class="dropdown-item font-12" href="#">Delete </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php $t++; ?>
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



            <!-- Assign Staff to Group Modal -->
            <div class="modal fade" id="assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Staff to Group</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('assignstafftogroup') }}" method="post">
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

            <!-- Assign Course to Staff Modal -->
            <div class="modal fade" id="assign_course_to_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('assignstafftocourse') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <input type="hidden" name="company_id" value="{{ $company_id }}">
                                        <input type="hidden" id="uid" name="user_id" value="">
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

            <!--Edit Learning Group Modal -->
            <div class="modal fade" id="edit-staff-group" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Learning Group</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('learninggroup/edit') }}" method="post">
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
                            <form action="{{ url('assigncoursegroup') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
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













            <!-- Learning Group Modal -->
            <div class="modal fade" id="staff_group-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create New Group</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Enter a group name" class="form-control">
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

            <!--Edit Learning Group Modal -->
            <div class="modal fade" id="edit-staff-group" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Learning Group</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Enter a group name" class="form-control">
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


            <!-- Multiple staff upload Modal -->
            <div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add Multiple Member of Staff</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ $upload_staffs_url }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="text-center mt-3">
                                    <img src="{{ asset('admin/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid" >
                                    <p class="font-13 text-dark mt-3">
                                        <a download="" href="{{ asset('template/davton_staff_onboard_template.xlsx') }}" class="text-green">Download</a> our spreadsheet template here
                                    </p>
                                </div>

                                <div class="custom-file my-2">
                                    <input type="file" class="custom-file-input" name="excel" id="customFile">
                                    <div class="dummy-label">

                                    </div>
                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>



                                <div class="row">
{{--                                    <div class="col-lg-9 ml-auto mx-0">--}}
{{--                                        <p class="font-13 mt-2">Download our xlsx document.--}}
{{--                                            <a class="text-blue ml-3" download="download" href="{{ asset('template/davton_staff_onboard_template.xlsx') }}">Download</a>--}}
{{--                                        </p>--}}
{{--                                    </div>--}}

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


            <!-- single staff upload Modal -->
            <div class="modal fade" id="single-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add a Single Staff Member</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ $add_staff_url }}" method="post" enctype="multipart/form-data" >
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="firstname" class="form-control rounded-0" placeholder="First Name" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="lastname" class="form-control rounded-0" placeholder="Last Name" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="email" name="email" class="form-control rounded-0" placeholder="Email" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="staff_id" class="form-control rounded-0" placeholder="Staff ID" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="staff_phone" class="form-control rounded-0" placeholder="Staff Tel No." >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <select type="text" name="department_id" class="custom-select dim ">
                                            <option>Staff Department</option>
                                            @foreach($department as $dep)
                                            <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-6">
                                        <input type="text" name="staff_level" class="form-control rounded-0 " placeholder="Staff Level/Grade e.g. Supervisor, Analyst e.t.c" >
                                    </div>

                                    <div class="form-group col-lg-6">
                                        <select type="text" name="gender_id" class="custom-select dim">
                                            <option>Select Gender</option>
                                            @foreach($gender as $gen)
                                            <option value="{{ $gen->id }}">{{ $gen->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-4 ml-auto mx-0">
                                        <button name="submit" class="btn btn-success font-14 btn-block">Submit User</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single staff upload Modal End -->


            <!-- Add Staff to Company Modal -->
            <div class="modal fade" id="add_staff_to_company" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add Staff to Company</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <select class="custom-select select2" name="course_name" style="width: 100%; height: 40px !important">
                                            <option value="">Select Company</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="button">Add</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Add Staff to Company Modal End -->

            @if(848484==33)
            <!-- Assign Course to Staff Modal -->
            <div class="modal fade" id="old_assign_course_to_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <select class="custom-select select2" name="course_name" style="width: 100%; height: 40px !important">
                                            <option value="">Select Course</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="button">Assign</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Course to Staff Modal End -->

            <!-- Assign Staff to Group Modal -->
            <div class="modal fade" id="old_assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Staff to Group</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <select class="custom-select select2" name="course_name" style="width: 100%; height: 40px !important">
                                            <option value="">Select Learning Group</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="button">Assign</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Staff to Group Modal End -->
            @endif

            <!-- Assign Staff to Group Modal -->
            <div class="modal fade" id="assign_staff_to_group" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Staff to Group</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <select class="custom-select select2" name="course_name" style="width: 100%; height: 40px !important">
                                            <option value="">Select Learning Group</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="button">Assign</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Staff to Group Modal End -->


            <!-- Edit single staff Modal -->
            <div class="modal fade" id="edit-single-staff" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Staff Detail</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('staff/edit') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="firstname" id="fname" class="form-control rounded-0 view" placeholder="First Name" >
                                        <input type="hidden" name="user_id" id="uid">
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="lastname" id="lname" class="form-control rounded-0 view" placeholder="Last Name" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="email" id="email" class="form-control rounded-0 view" placeholder="Email" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="staff_id" id="sid" class="form-control rounded-0 view" placeholder="Staff ID" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" name="staff_phone" id="sph" class="form-control rounded-0 view" placeholder="Staff Tel No." >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <select type="text" name="department_id" class="custom-select dim view" id="departments">
                                            <option>Staff Department</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-6">
                                        <input type="text" name="staff_level" id="staff_level" class="form-control rounded-0 view" placeholder="Staff Level/Grade e.g. Supervisor, Analyst e.t.c" >
                                    </div>

                                    <div class="form-group col-lg-6">
                                        <select type="text" name="gender_id" id="genders" class="custom-select dim view">
                                            <option>Select Gender</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0" id="edit">
                                        <button type="submit" class="btn btn-success font-14 btn-block">Edit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single staff upload Modal End -->
@endsection
