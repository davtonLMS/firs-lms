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
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses"  class="img-fluid" /> Back
                            </a>
                        </p>
                    </div>
                </div>

                <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="row">

                                <div class="col-lg-12 px-3 my-4">
                                    <span class="text-green text-uppercase mb-0">Course Assignment History</span>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                </div>

                                <div class="col-lg-12">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="card--dashboard mt-4 p-3">
                        <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                            <div class="row text-center mb-3">
                                <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                    <input type="text" placeholder="Search Staff Name" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                </div>
                            </div>

                            <hr>

{{--                            <a href="{{ @$exportUrl }}" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>--}}
                            <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Course Name</th>
                                <th class="text-dark select-filter">Reference</th>
                                <th class="text-dark select-filter">Staffs Assigned</th>
                                <th class="text-dark select-filter">Section</th>
                                <th class="text-dark select-filter">Assigned Date</th>
                                <th class="text-dark select-filter">Course Start Date</th>
                                <th class="text-dark select-filter">Course End Date</th>
                                <th class="text-dark select-filter">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($history as $item)
                                <tr>
                                    <td class="text-dark text-center">{{ $item->id }}</td>
                                    <td class="text-dark">{{ @$item->course->name  }}</td>
                                    <td class="text-dark">{{ $item->reference }}</td>
                                    <td class="text-dark">{{ $item->staff_count }}</td>
                                    <td class="text-dark">{{ $item->section }}</td>
                                    <td class="text-dark">{{ date('Y-m-d', strtotime($item->created_at)) }}</td>
                                    <td class="text-dark">{{  date('Y-m-d', strtotime($item->duration_start)) }}</td>
                                    <td class="text-dark">{{  date('Y-m-d', strtotime($item->duration_end)) }}</td>
                                    <td class="text-dark" style="min-width: 100px">

                                        <a href="#" class="dropdown-togger btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Options <i class="fa fa-caret-down"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item font-12" href="{{ url('hr/course/seteditduration/'.$item->id) }}">Edit Duration</a>
                                            <a class="dropdown-item font-12" href="{{ url('hr/course/assignment/staffs/'.$item->reference) }}">View Staffs</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        {{ $history->links() }}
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
                    <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/course/assign/'.@$course_id) }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-9">
                                <select multiple class="custom-select select2" name="user_id[]" style="width: 100%; height: 40px !important">
                                    <option value="">Select Staff</option>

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

