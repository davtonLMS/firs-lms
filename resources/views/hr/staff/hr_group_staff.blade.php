@extends('layouts.Hr')
@section('content')

<div id="content">

    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button"> <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
        </div>
    </nav>
    <div class="row mx-md-2 my-5">
        <div class="col-md-12">
            <div class="d-flex">
                <div class="col-8">
                    <p class="text-grey text-uppercase font-13">
                        <a href="{{ url('hr/staff') }}">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses" class="img-fluid" /> Back
                        </a>
                    </p>
                </div>
            </div>
            {{-- <div class="d-flex flex-column flex-lg-row mb-5">--}}
            {{-- <div class="col-lg-2 px-0">--}}
            {{-- <p class="text-green text-uppercase mb-0 mt-2">--}}
            {{-- Group Staffs</p>--}}
            {{-- </div>--}}
            {{-- </div>--}}

            <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-lg-2 px-0">
                                <p class="text-green  mb-0 mt-2">
                                    {{ $group->name }} Staff
                                </p>
                            </div>
                            <div class="col-lg-2 my-2">
                                <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                </div>

                {{-- <div class="text-right">--}}
                {{-- <div class="col-lg-3 my-4 text-right ml-auto">--}}
                {{-- <button class="text-white btn btn-green btn-sm font-13 btn-block"  data-toggle="modal" data-target="#assign_staff_to_group"> Add Staff to Group</button>--}}
                {{-- </div>--}}
                {{-- </div>--}}


                <div class="text-right">
                    <div class="col-lg-2 my-4 text-right dropleft ml-auto">
                        <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Onboard Staff </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal">Multiple Upload</button>
                            <hr class="p-0 m-0">
                            <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#assign_staff_to_group">Single Upload</button>
                        </div>
                    </div>
                </div>



                @if(isset($staff) && $staff->count() == 0)
                <div class="px-4 py-5 mt-5 text-center position-relative d-nones">
                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                    <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p>
                    <img src="{{ asset('hr/img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                </div>
                @else
                <div class="card--dashboard mt-4 p-3">
                    <table id="staff" class="staff_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                        <div class="mb-3 float-right" style="display:flex; align-items: center;">
                            <!-- <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2"> -->
                            <!-- <form action="" method="get"> -->
                            <input name="s" type="text" placeholder="Search Staff Name" class="px-2 searchitems font-13 form-border-default bg-trans" style="height: 35px;" />
                            <!-- </form> -->
                            <!-- </div> -->
                            <a href="{{ url('hr/export/groupstaff/'.$group_id) }}" onclick="return confirm('Are you sure?')" class="btn btn-primary font-14 ml-2 export-table">
                                <i class="fa fa-file-code mr-1"></i> Export Table
                            </a>
                        </div>

                        <!-- <a href="{{ url('hr/export/groupstaff/'.$group_id) }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a> -->
                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Full Name</th>
                                <th class="text-dark select-filter">Department</th>
                                <th class="text-dark">Email</th>
                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($staff as $sta)
                            @if(is_object($sta->user))
                            <tr>
                                <td class="text-dark text-center">{{ $i }}</td>
                                <td class="text-dark">{{ $sta->user->firstname.' '.$sta->user->lastname.' '.$sta->user->staffid}}</td>
                                <td class="text-dark select-filter">
                                    @if(is_object($sta->user->department))
                                    {{ $sta->user->department->name }}
                                    @endif
                                </td>
                                <td class="text-dark">{{ $sta->user->email }}</td>
                                <td class="text-dark" style="min-width: 100px">
                                    <a href="{{ url('delete/group_staff/'.$sta->id) }}"
                                        class="btn btn-outline--green py-1 font-11 bg-transparent d-lg-inline"
                                        onclick="return confirm('are you sure?')">Delete</a>
                                </td>
                            </tr>
                            @endif
                            <?php $i++; ?>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $staff->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>



<!-- Multiple staff upload Modal -->
<div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Onboard Multiple Members</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/group/uploadbatch') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/xls.svg') }}" alt="multiple staff upload" class="img-fluid">
                        <p class="font-13 text-dark mt-3">
                            <a href="{{ asset('template/learning_group_onboarding_template.xlsx') }}" class="text-green">Download</a> and Upload edited xlsx file here to upload staff
                        </p>
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto col-4 my-2 upload-btn-wrapper">
                            <label for="xlsx-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                Browse File (XLSX Only)
                            </label>
                            <input id="xlsx-upload" name='excel' type="file" accept=".xls,.xlsx" required="">
                            <input name='group_id' type="hidden" value="{{ $group->id }}" required="">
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




<!-- Assign Staff Modal -->
<div class="modal fade" id="assign_staff_to_group" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add Staff to Group</h6>
                <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-lg-9">
                            <select id="staff-select" class="form-control custom-select select2 font-12" name="user_id[]" multiple="multiple" style="width: 100%; height: 50px !important" required>
                                <option value="">Select Staff</option>
                                @foreach($allstaff as $all)
                                <option value="{{ $all->id }}">{{ $all->firstname.' '.$all->lastname.' '.$all->staffid }}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group col-lg-3">
                            <button class="btn btn-success btn-modal btn-block" type="submit">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Assign Staff Modal End -->

@endsection