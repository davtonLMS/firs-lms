@extends('layouts.Hr')
@section('content')
            <!-- Page Content  -->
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
                                    <a href="{{ url('hr/department') }}">
                                        <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses"  class="img-fluid" /> Back
                                    </a>
                                </p>
                            </div>
                        </div>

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

                            <div class="text-right">
                                <div class="col-lg-3 my-4 text-right ml-auto">
                                    <button class="text-white btn btn-green btn-sm font-13 btn-block"  data-toggle="modal" data-target="#assign_staff_to_group"> Add Staff to Department</button>
                                </div>
                            </div>


                            @if(isset($staff) && $staff->count() == 0)
                                <div class="px-4 py-5 mt-5 text-center position-relative d-nones">
                                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click Add Staff to Department to add new members.</p>
                                    <img src="{{ asset('hr/img/Arrow.png') }}" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                </div>
                            @else
                                <div class="card--dashboard mt-4 p-3">
                                <table id="staff" class="data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <a href="{{ url('hr/export/departmentstaff/'.$department_id) }}" onclick="return confirm('Are you sure')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Full Name</th>
                                            <th class="text-dark">Email</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($staff as $sta)
                                    <tr>
                                        <td class="text-dark">{{ $i }}</td>
                                        <td class="text-dark">{{ $sta->firstname.' '.$sta->lastname }}</td>
                                        <td class="text-dark">{{ $sta->email }}</td>
                                        <td class="text-dark" style="min-width: 100px">
                                            <a href="{{ url('hr/department/removestaff/' . $sta->id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline" onclick="return confirm('Are you sure')">Remove</a>
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif

                            {{ $staff->links() }}

                        </div>
                    </div>
                </div>
            </div>

            <!-- Assign Staff Modal -->
            <div class="modal fade" id="assign_staff_to_group" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add Staff to Department</h6>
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
                                        <select class="form-control custom-select select2 font-12" name="user_id" style="width: 100%; height: 50px !important">
                                            <option value="">Select Staff</option>
                                            @foreach($all_staffs as $staf)
                                                <option value="{{ $staf->id }}">{{ $staf->firstname.' '.$staf->lastname }}</option>
                                            @endforeach
                                            {{-- <option value="2">Two</option>--}}
                                            {{--<option value="3">Three</option>--}}
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-modal btn-block" type="submit">Add</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Staff Modal End -->

            <!--Notification Modal-->
            <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-left text-green">Notifications</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>

                        <div class="onboarding-content with-radient px-3 pt-3">

                            <div class="row">
                                <div class="col-lg-2">
                                    <img src="img/notify.png" alt="notify" />
                                </div>

                                <div class="col-lg-9">
                                    <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                    <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                    <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                                </div>
                            </div>
                            <hr class="mb-3 mt-0" />
                            <div class="row">
                                <div class="col-lg-2">
                                    <img src="img/notify.png" alt="notify" />
                                </div>

                                <div class="col-lg-9">
                                    <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                    <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                    <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
