@extends('layouts.Hr')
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


            <div class="row mx-md-2 my-5">
                <div class="col-md-12">

                    <div class="row">
                        <div class="col-lg-12 my-2">
                            <p class="text-green text-uppercase mb-0">Group</p>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search Division" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                        </div>

                        <div class="col-lg-12">
                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                            <form id="filters-area" class="row justify-content-end">
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <button class="btn btn-green py-1 font-13" type="button" data-toggle="modal" data-target="#dept-modal">Add Group</button>
                    </div>

                    <div class="row text-center mb-3">
                            <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                <form action="" method="get">
                                    <input name="s" type="text" placeholder="Search Group" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                </form>
                            </div>
                        </div>

                        <hr>

                    @if(isset($division) && $division->count() == 0)
                    <div class="card--dashboard d-nones ">
                        <div class="px-4 py-5 mt-5 text-center">
                            <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no department at the moment.</p>
                            <p class="mb-0 font-weight-light font-13">Click “Add Division” to create a new division.</p>

                            <button type="button" class="btn btn-green my-4" data-toggle="modal" data-target="#dept-modal">Add Division</button>
                        </div>
                    </div>
                    @else
                        <div class="card--dashboard p-3 mt-5">
                        <table id="leaders" class="data_table table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                            <a onclick="return confirm('Are you sure?')" href="{{ url('hr/export/division') }}" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                            <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
{{--                                <th class="text-dark">Subsidiary</th>--}}
                                <th class="text-dark">Division</th>
                                <th class="text-dark select-filter">Staff</th>
                                <th class="text-dark">Date Created</th>
                                <th class="text-dark" style="min-width: 100px">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($division as $dep)
                            <tr>
                                <td class="text-dark text-center">{{ $i }}</td>
{{--                                <td class="text-dark ">--}}
{{--                                    @if(is_object($dep->subsidiary))--}}
{{--                                        {{ $dep->subsidiary->name }}--}}
{{--                                    @endif--}}
{{--                                </td>--}}
                                <td class="text-dark">{{ $dep->name }}</td>
                                <td class="text-dark ">
                                    @if(is_object($dep->staff))
                                        {{ $dep->staff->count() }}
                                    @endif
                                </td>
                                <td class="text-dark">{{ date('Y-m-d', strtotime($dep->created_at)) }}</td>
                                <td class="text-dark" style="min-width: 100px">
                                    <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline editDept" data-toggle="modal" data-name="{{ $dep->name }}" data-id="{{ $dep->id }}">Edit Detail</button>
                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-caret-down"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item font-12" href="{{ url('hr/division/staff/'.$dep->id) }}">View Staff</a>
                                        <a class="dropdown-item font-12 assignToDivision" href="#" data-id="{{ $dep->id }}">Assign Course</a>
                                        <a class="dropdown-item font-12" href="{{ url('hr/division/delete/'.$dep->id) }}" onclick="return confirm('Are you sure')"> Delete</a>
                                    </div>
                                </td>
                            </tr>
                                <?php $i++; ?>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>


    <!-- Department Modal -->
    <div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add Division</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/division/save') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" required placeholder="division name" name="name" class="form-control">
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
    <!-- Department Modal End -->

    <!-- Edit Department Modal -->
    <div class="modal fade" id="edit-department" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Division</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/division/edit') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="edit_dept_name" type="text" name="name" placeholder="Subsidiary" class="form-control font-14" value="">
                                <input id="edit_dept_id" type="hidden" name="id">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="submit" class="btn btn-success font-14 btn-block">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Department Modal End -->

    <!-- Assign Course to Division -->
    <div class="modal fade" id="assign_course_to_divs" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Assign Course to Division</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/assigncourse/division') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-9">
                                <input type="hidden" id="ass_dept_id" name="ass_dept_id" value="" >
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
    <!-- Assign Course to Division Modal End -->
@endsection
