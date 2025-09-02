@extends('layouts.Hr')
@section('content')
<!-- Page Content  -->
<div id="content">

    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>

    <div class="row mx-md-2 my-5">
        <div class="col-md-12">

            <div class="card--dashboard">

                <section id="tabs" class="project-tab">
                    <div class="tab-content my-3 px-3" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-lg-2 my-2">
                                        <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                    </div>

                                    <div class="col-lg-12">
                                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                        <form id="filters-area" class="row justify-content-end">
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="text-right">
                                <div class="col-lg-3 my-4 text-right ml-auto">
                                    <button class="text-white btn btn-green btn-sm font-13 btn-block" data-toggle="modal" data-target="#assign_staff"> Assign New Staff</button>
                                </div>
                            </div> -->
                            <div class="text-right">
                                <div class="col-lg-2 my-4 text-right dropleft ml-auto">
                                    <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Upload Staff </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal"> Upload Staff List</button>
                                        <hr class="p-0 m-0">

                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#assign_staff"> Assign New Staff</button>

                                    </div>
                                </div>
                            </div>

                            <div class="card--dashboard mt-4 p-3">
                                <table id="staff" class="staff_table data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                                    <div class="float-right mb-3" style="width: 40%;">
                                        <form action="" method="get">
                                            <input name="s" type="text" placeholder="Search Staff Name" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px; width: 50%;display:inline;" />
                                        </form>
                                        <!-- <a href="{{ url('hr/export/staff') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary font-14 ml-3 export-table">
                                                <i class="fa fa-file-code mr-1"></i> Export Table
                                            </a> -->
                                    </div>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Full Name</th>
                                            <th class="text-dark select-filter">Department</th>
                                            <th class="text-dark">Email</th>
                                            <th class="text-dark" style="min-width: 100px" data-name="action">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($learning_staffs as $staff)
                                        <tr>
                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ ($staff->user->firstname ?? '') . ' ' . ($staff->user->lastname ?? '') }}</td>

                                            <td class="">{{ ($staff->user->department->name ?? '') }}</td>
                                            <td class="">{{ ($staff->user->email ?? '') }}</td>
                                            <td class="" style="min-width: 100px">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item font-12" href="{{ url('delete/learning_path_staff/' . $staff->id) }}" onclick="return confirm('Are you sure')">Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $learning_staffs->links() }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>
            </div>

        </div>
    </div>
</div>


<!-- Assign Staff Modal -->
<div class="modal fade" id="assign_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Assign Staff To Learning Path</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/learningpath/assignstaff/'.$learning_path_id) }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-lg-12">
                            <!-- <select class="custom-select select2" name="user_id" style="width: 100%; height: 50px !important">
                                <option value="">Select Staff</option>
                                @foreach($staffs as $sta)
                                <option value="{{ $sta->id }}">{{ $sta->firstname.' '.$sta->lastname }}</option>
                                @endforeach
                            </select> -->

                            <select class="select-search-staff-user" name="user_id[]" multiple="multiple" style="width: 100%; height: 50px !important" required>
                                <!-- <option value="">Select Staff</option> -->
                                <!-- @foreach($staffs as $sta)
                                <option value="{{ $sta->id }}">{{ $sta->firstname.' '.$sta->lastname }}</option>
                                @endforeach -->
                            </select>
                        </div>
                    </div>
                    <div class="form-row" id="departmentModalItems"></div>
                    <div class="row mt-5">
                        <div class="col-lg-3 ml-auto mx-0">
                            <button type="submit" class="btn btn-success btn-block mt-5">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Assign Staff Modal End -->

<!-- Multiple staff upload Modal -->
<div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add Multiple Member of Staff</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/learningpath/uploadbatch/'.$learning_path_id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid">
                        <p class="font-13 text-dark mt-3">
                            <a href="{{ asset('template/davton_staff_onboard_template.xlsx') }}" class="text-green">Download</a> and Upload edited xlsx file here to upload staff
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
<!-- Multiple staff upload Modal End -->
@endsection