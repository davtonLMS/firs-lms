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
                                    <form id="filters-areas" class="row ml-auto">
{{--                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                            <select name="cid" class="col-lg-12 mr-2 custom-select my-2 font-12" style="border: 1px solid #4F4F4F; background-color: #fff0;">--}}
{{--                                                <option disabled selected>All Locations</option>--}}
{{--                                                @foreach($country as $cou)--}}
{{--                                                <option value="{{ $cou->id }}">{{ $cou->name }}</option>--}}
{{--                                                @endforeach--}}
{{--                                            </select>--}}
{{--                                        </div>--}}

                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <select name="sid" class="col-lg-12 mr-2 custom-select my-2 font-12" style="border: 1px solid #4F4F4F; background-color: #fff0;">
                                                <option disabled selected>Status</option>
                                                @foreach($status as $st)
                                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <input name="sd" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <input name="ed" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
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
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no department at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click “Add New Company" to create a new company.</p>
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
{{--                                            <th class="text-dark select-filter"> Location</th>--}}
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
{{--                                            <td>--}}
{{--                                                @if(is_object($com->location))--}}
{{--                                                    {{ $com->location->name }}--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
                                            <td>{{ date('Y-m-d', strtotime($com->created_at)) }}</td>
                                        <td>
                                            <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline adminEditCompany" data-name="{{ $com->name }}" data-id="{{ $com->id }}" data-email="{{ $com->email }}" data-phone="{{ $com->phone }}">View Detail</button>
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
{{--                                                <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#edit-company">View</a>--}}
                                                <a class="dropdown-item font-12" href="{{ url('company/reports/'.$com->id) }}">Company Report</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/leaderboard/'.$com->id) }}">Leaderboard</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/staff/'.$com->id) }}">Staff</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/department/'.$com->id) }}">Departments</a>
                                                <a class="dropdown-item font-12" href="{{ url('company/courses/'.$com->id) }}">Courses</a>
                                                @if(is_object($com->status))
                                                    @if($com->status->slug == 'inactive')
                                                        <a class="dropdown-item font-12" href="{{ url('company/enable/'.$com->id) }}" onclick="return confirm('Are you sure')">Activate</a>
                                                    @else
                                                        <a class="dropdown-item font-12" href="{{ url('company/disable/'.$com->id) }}" onclick="return confirm('Are you sure')">Disable</a>
                                                    @endif
                                                @else
                                                    <a class="dropdown-item font-12" href="{{ url('company/disable/'.$com->id) }}" onclick="return confirm('Are you sure')">Disable</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                    </tbody>
                                </table>
                            {{ $companies->links() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <!-- Comapny Modal -->
            <div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add New Company</h6>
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
                                        <input id="departmentModalInput" type="text" placeholder="Company Email" name="email" class="form-control" required>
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
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('company/edit') }}" method="post">
                                @csrf
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Name</label>
                                    <input id="com_id" name="company_id" type="hidden"  value="">
                                    <input id="com_name" name="name" type="text" class="form-control view font-12" value="">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Email</label>
                                    <input id="com_email" name="email" type="text" class="form-control view font-12" value="">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Contact No</label>
                                    <input id="com_phone" name="phone" type="text" class="form-control view font-12" value="">
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0" id="edit">
                                        <button type="submit" class="btn btn-success btn-block">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Department Modal End -->

@endsection

