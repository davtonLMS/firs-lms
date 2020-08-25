@extends('layouts.Admin')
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

                    <div class="row mx-md-2 my-4">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-lg-12 px-0 my-4">
                                    <span class="text-green text-uppercase">Companies</span>
                                </div>

{{--                                <div class="col-lg-2 my-2">--}}
{{--                                    <input type="text" id="searchbox" placeholder="Search Companies" class="form-control form-control-sm font-13 form-border-default bg-trans" />--}}
{{--                                </div>--}}

                                <div class="col-lg-12 px-lg-0 my-2 d-md-flex d-block align-items-center ml-auto">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                    <form id="filters-area" class="row ml-auto">
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px">
                                                <i class="fa fa-search mr-1"></i> Search</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="card--dashboard">
                                <div class="px-4 py-5 mt-5 text-center d-none">
                                    <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no department at the moments.</p>
                                    <p class="mb-0 font-weight-light font-13">Click “Add New Company to create new departments.</p>
                                </div>
                            </div>

                            <div class="text-right">
                                <button type="button" class="btn btn-green mt-3 mb-0 font-13" data-toggle="modal" data-target="#dept-modal">Add New Company</button>
                            </div>

                            <div class="card--dashboard mt-4 p-3">
                                <table id="leaders_" class="table-responsive-lg leaders data_table dataTables_wrapper table table-striped" style="width:100%">
                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Company</th>
                                            <th class="text-dark select-filter">Staff</th>
                                            <th class="text-dark">Departments</th>
                                            <th class="text-dark select-filter">Courses</th>
                                            <th class="text-dark select-filter">Status</th>
                                            <th class="text-dark select-filter"> Location</th>
                                            <th class="text-dark">Date Joined</th>
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($companies as $com)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $com->name }}</td>
                                            <td>
                                                @if(is_object($com->staffs))
                                                    {{ $com->staffs->count() }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(is_object($com->departments))
                                                    {{ $com->departments->count() }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(is_object($com->courses))
                                                    {{ $com->courses->count() }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(is_object($com->status))
                                                    {{ $com->status->name }}
                                                @endif
                                            </td>
                                            <td>61</td>
                                            <td>{{ date('Y-m-d', strtotime($com->created_at)) }}</td>
                                        <td>
                                            <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline" data-toggle="modal" data-target="#edit-company">View Detail</button>
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#edit-company">View</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/reports/'.$com->id) }}">Company Report</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/leaderboard/'.$com->id) }}">Leaderboard</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/staff/'.$com->id) }}">Staff</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/department/'.$com->id) }}">Departments</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/courses/'.$com->id) }}">Courses</a>
                                                <a class="dropdown-item font-12" href="#">Disable</a>
                                                <a class="dropdown-item font-12" href="#">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                    </tbody>
                                </table>

                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="acc_details" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-right" role="document">
                    <div class="modal-content text-center">
                        <button aria-label="Close" class="close text-right pr-2" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                        <div class="onboarding-content with-radient px-3">

                            <ul class="list-unstyled">
                                <li class="font-weight-bold text-left text-green my-2"><a href="#">Sign Out</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comapny Modal -->
            <div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add New Comapny</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close"/></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="" method="post" >
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Company Name" name="name" class="form-control" required>
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Comapny Email" name="email" class="form-control" required>
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Contact No" name="phone" class="form-control" required>
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Sub Domain" name="domain" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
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
            <!-- Company Modal End -->

            <!-- Edit Company Modal -->
            <div class="modal fade" id="edit-company" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Company Detail</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>

                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Name</label>
                                    <input id="departmentModalInput" type="text" placeholder="Company Name" class="form-control view font-12" value="Company Name">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Email</label>
                                    <input id="departmentModalInput" type="text" placeholder="Company Email" class="form-control view font-12" value="Company Email">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Contact No</label>
                                    <input id="departmentModalInput" type="text" placeholder="Contact No" class="form-control view font-12" value="Contact No">
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0" id="edit">
                                        <button type="button" class="btn btn-success btn-block">Edit</button>
                                    </div>
                                    <div class="col-lg-3 ml-auto mx-0" id="submit" style="display: none;">
                                        <button type="button" class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Department Modal End -->


            <!--Notification Modal-->
            <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-left text-green">Notifications</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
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

