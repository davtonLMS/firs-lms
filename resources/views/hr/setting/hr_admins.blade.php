@extends('layouts.Hr')
@section('content')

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
                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-green text-uppercase">ADMINS</p>
                        </div>
                    </div>

                    <div class="card--dashboard">
                        <div class="px-4 pt-4">
                            <div class="row">
                                <div class="col-lg-8">
                                    <h5 class="font-weight-bold">
                                        {{ Auth::user()->firstname . ' ' . Auth::user()->lastname }}
                                    </h5>
                                    <p class="small">You can invite a new user to access your Davton Admin account. Only
                                        give access to people you trust, since users can see your information and other
                                        users data. Learn more about all user types and what they can do.</p>
                                </div>

                                <div class="col-lg-4 my-2 my-md-0">
                                    <a href="{{ url('hr/admins/add') }}"
                                        class="btn btn-outline--green font-12 float-right">+ Add New Admin</a>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0" />
                        <div class="p-4 row">
                            <div class="col-lg-8">
                                <div class="border border-bottom-0 rounded">

                                    <div class="p-3 border-bottom d-flex flex-column flex-lg-row">

                                        <div class="col-lg-8 px-0">
                                            <p class="small mb-0">{{ $user->firstname . ' • ' . $user->email }}</p>
                                        </div>
                                        <div class="col-lg-4 px-0">
                                            <a href="{{ url('hr/admin/profile') }}"
                                                class="btn btn- btn-outline-dark float-md-right font-12"
                                                type="button">Manage Profile </a>
                                        </div>
                                    </div>
                                    <table id="staff"
                                        class="staff_table data_table table-responsive-lg table table-striped">

                                        <div class="mb-3 float-right" style="display:flex; align-items: center;">
                                            <!-- <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2"> -->
                                            <form action="" method="get">
                                                <input name="s" type="text" placeholder="Search name"
                                                    class="px-2 searchitems font-13 form-border-default bg-trans"
                                                    style="height: 35px;" />
                                            </form>
                                            <!-- </div> -->

                                        </div>
                                        <thead class="border-top--0">
                                            <tr>
                                                <th class="text-dark">#</th>
                                                <th class="text-dark">Name</th>
                                                <th class="text-dark group-filter">Status</th>
                                                <th class="text-dark">Date Created</th>
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($admins as $key => $adm)
                                                <tr>
                                                    <td class="text-dark">{{ $key + 1}}</td>
                                                    <td class="text-dark">
                                                        <h6 class="small">{{ $adm->firstname . ' • ' . $adm->lastname }}</h6>
                                                        <span class="small">{{ $adm->email }}</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-success font-12 py-0 admin--btn"
                                                            type="button">Approved</button>
                                                    </td>
                                                    <td class="text-dark">{{ date('Y-m-d', strtotime($adm->created_at)) }}</td>

                                                    <td class="text-dark" style="min-width: 100px">
                                                        <a href="#"
                                                            class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent"
                                                            id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            Options <i class="fa fa-caret-down"></i>
                                                        </a>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item font-12 editAdminUser" data-toggle="modal"
                                                                data-name="{{ $adm->name }}" data-id="{{ $adm->id }}"
                                                                data-fname="{{$adm->firstname }}"
                                                                data-access="{{ $adm->accessPaths->pluck("access_id") }}">Edit
                                                                Detail</a>

                                                            <a class="dropdown-item font-12"
                                                                href="{{ url('delete/users/' . $adm->id) }}"
                                                                onclick="return confirm('Are you sure')">Delete </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{-- @foreach($admins as $adm)
                                    <div class="p-3 border-bottom d-flex flex-column flex-lg-row">
                                        <div class="col-lg-8 px-0">
                                            <p class="small mb-0">{{ $adm->firstname . ' • ' . $adm->email }}</p>
                                        </div>
                                        <div class="col-lg-2 px-0 position-relative">
                                            <button class="btn btn-sm btn-success font-12 py-0 position-absolute admin--btn"
                                                type="button">Approved</button>
                                        </div>
                                        <div class="col-lg-2 px-0">
                                            <a href="{{ url('delete/users/' . $adm->id) }}"
                                                onclick="return confirm('are you sure')">
                                                <img src="img/delete.svg" class="img-fluid mt-1" alt="delete user"
                                                    width="20" />
                                            </a>
                                            <button class="btn btn- btn-outline-dark float-right font-12"
                                                type="button">Edit</button>
                                        </div>

                                    </div>
                                    @endforeach--}}

                                    {{ $admins->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="acc_details" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content text-center">
                <button aria-label="Close" class="close text-right pr-2" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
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
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span
                            aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}"
                                alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Company Name"
                                    class="form-control">
                            </div>
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Comapny Email"
                                    class="form-control">
                            </div>
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Contact No" class="form-control">
                            </div>
                        </div>
                        <div class="form-row" id="departmentModalItems"></div>
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="button" class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Company Modal End -->

    <!-- Edit Company Modal -->
    <div class="modal fade" id="edit-department" tabindex="-1" role="dialog" aria-labelledby="dept-Modal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Company</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span
                            aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}"
                                alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="" type="text" placeholder="" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="button" class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Department Modal End -->


    <!-- Edit admin Modal -->
    <div class="modal fade" id="editAdminstaff" tabindex="-1" role="dialog" aria-labelledby="editSingleStaff"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Staff Detail</h6>
                    <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                        </span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/admins/edit') }}" method="post">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="ess_id" name="user_id">
                        <div class="form-row">
                           
                            <div class="form-group col-lg-10">
                                <select name="access_id[]" id="ess_access" class="select2" multiple style="width:100%"
                                    data-placeholder="Assign access points here">
                                    <option value="">Please select</option>
                                    @foreach($access as $item)
                                        <!-- <option value="{{ $item->id }}" >
                                                                                                        {{ str_starts_with($item->name, 'tenant.hr.') ? substr($item->name, 10) : $item->name }}
                                                                                                    </option> -->
                                        <option value="{{ $item->id }}">
                                            {{ $item->display_label }}
                                        </option>

                                    @endforeach

                                </select>
                            </div>


                        </div>

                        <!-- <div class="row mt-5"> -->
                        <div class="col-lg-4 ml-auto mx-0" id="submit">
                            <button type="submit" class="btn btn-success font-14 btn-block ml-auto">Save</button>
                        </div>
                        <!-- </div> -->
                </div>

                </form>
            </div>
        </div>
    </div>
    </div>
    <!-- single staff upload Modal End -->

@endsection