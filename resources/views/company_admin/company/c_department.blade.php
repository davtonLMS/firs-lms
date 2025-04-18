@extends('layouts.CompanyAdmin')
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
                                <div class="col px-0 my-3">
                                    <a href="{{ url()->previous() }}" class="text-grey" class="fkont-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12 my-2">
                                    <p class="text-green text-uppercase mb-0">Department</p>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <input type="text" id="searchbox" placeholder="Search Department" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                </div>

                                <div class="col-lg-12">
                                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                    <form id="filters-area" class="row justify-content-end">
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input name="sd" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <input name="ed" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                                        </div>
                                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                        </div>
                                                    </form>
                                                </div>
                            </div>

                            <div class="text-right mt-3">
                                <button class="btn btn-green py-1 font-13" type="button" data-toggle="modal" data-target="#dept-modal">Add New Department</button>
                            </div>

                            <div class="card--dashboard d-none">
                                <div class="px-4 py-5 mt-5 text-center">
                                    <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no department at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click “Add New Department” to create a new department.</p>

                                    <button type="button" class="btn btn-green my-4" data-toggle="modal" data-target="#dept-modal">Add New Department</button>
                                </div>
                            </div>


                            <div class="card--dashboard p-3 mt-5">
                                <table id="leaders" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <a onclick="return confirm('Are you sure?')" href="{{ url('export/company/department/'.$company_id) }}" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Department</th>
                                            <th class="text-dark select-filter">Staff</th>
                                            <th class="text-dark">Date Created</th>
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($departments as $dep)
                                    <tr>
                                        <td class="text-dark text-center">{{ $i }}</td>
                                        <td class="text-dark">{{ $dep->name }}</td>
                                        <td class="text-dark select-filter">
                                            @if(is_object($dep->staff))
                                                {{ $dep->staff->count() }}
                                            @endif
                                        </td>
                                        <td class="text-dark">{{ date('Y-m-d', strtotime($dep->created_at)) }}</td>
                                        <td class="text-dark" style="min-width: 100px">
{{--                                            <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline editDept" data-toggle="modal" data-name="{{ $dep->name }}" data-id="{{ $dep->id }}">Edit Detail</button>--}}
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 editDept" href="#" data-name="{{ $dep->name }}" data-id="{{ $dep->id }}">Edit</a>
                                                <a class="dropdown-item font-12" href="{{ url('department/staffs/' . $dep->id) }}">View Staff</a>
                                                <a onclick="return confirm('Are you sure?')" class="dropdown-item font-12" href="{{ url('delete/department/' . $dep->id) }}">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                    </tbody>
                                </table>

                                {{ $departments->links() }}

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

            <!-- Department Modal -->
            <div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add New Department</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" name="name" placeholder="Enter a department name" class="form-control">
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
            <div class="modal fade" id="editDepartmentModal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Department</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('editdepartment') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="deptName" type="text" name="name" class="form-control font-14" value="">
                                        <input id="deptId" type="hidden" name="id" class="form-control font-14" value="">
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
@endsection
