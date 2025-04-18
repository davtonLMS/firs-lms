@extends('layouts.CompanyAdmin')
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

                            <div class="d-flex">
                                <div class="col px-0">
                                    <p class="text-grey text-uppercase font-13">
                                        <a href="{{ url()->previous() }}">
                                            <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                   <div class="row">

                                        <div class="col-lg-12 px-3 my-4">
                                            <span class="text-green text-uppercase">{{ $course->name }} Modules</span>
                                        </div>

                                        <div class="col-lg-2 my-2">
                                            <input type="text" id="searchbox" placeholder="Search Quiz" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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

                                    <div class="text-right my-3">
                                        <a href="#" data-toggle="modal" data-target="#add_module" class="btn font-13 btn-green py-1 text-white">Add New Module</a>
                                    </div>
                                </div>

                            </div>


                            @if(isset($modules) && $modules->count() == 0)
                                <div class="card--dashboard">
                                <div class="px-4 py-5 mt-5 text-center d-nones">
                                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no modules at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click “Add New Module” to create new module.</p>

                                    <a href="#" data-toggle="modal" data-target="#add_module" class="btn font-13 btn-green py-1 text-white">Add New Module</a>
                                </div>
                            </div>
                            @else
                                <div class="card--dashboard mt-4 p-3">
                                <table id="quiz" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Module name</th>
                                            <th class="text-dark">Position</th>
                                            @if(!$scorm_module)
                                                <th class="text-dark select-filter">No. of Topics</th>
                                            @endif
                                            <th class="text-dark">Created On</th>
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($modules as $mod)
                                    <tr>
                                        <td class="text-dark text-center">{{ $i }}</td>
                                        <td class="text-dark ">{{ $mod->name }}</td>
                                        <td class="text-dark ">{{ $mod->position }}</td>
                                        @if(!$scorm_module)
                                            <td class="text-dark ">
                                                @if(is_object($mod->topics))
                                                    {{ $mod->topics->count() }}
                                                @endif
                                            </td>
                                        @endif

                                        <td class="text-dark">{{ date('Y-m-d', strtotime($mod->created_at)) }}</td>
                                        <td class="text-dark" style="min-width: 100px">
{{--                                            <a href="#" data-toggle="modal" data-target="#edit_module" class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline edit_id">Edit Detail</a>--}}

                                            <button class="btn btn-outline--green py-1 font-11 bg-trans d-lg-inline editModule"
                                                    data-name="{{ $mod->name }}"
                                                    data-id="{{ $mod->id }}"
                                            >Edit Detail</button>


                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                @if(!$scorm_module)
                                                    <a class="dropdown-item font-12" href="{{ url('course/modules/topics/'.$mod->id) }}">View Topics</a>
                                                @endif

                                                <a class="dropdown-item font-12 d-lg-none edit_id" href="#" data-toggle="modal" data-target="#edit_module">Edit</a>
                                                <a onclick="return confirm('Are you sure?')" class="dropdown-item font-12" href="{{ url('delete/module/'.$mod->id) }}">Delete</a>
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

            <!-- Add New Module -->
            <div class="modal fade" id="add_module" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add new Module</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('course/addmodule/'.$course->id) }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" name="name" placeholder="Enter a Module Name" class="form-control">
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input name="position" type="number" value="0" min="1" class="form-control">
                                    </div>

                                    @if($scorm_module)
                                        <div class="form-group col-lg-12">
                                            <label><small>Upload Scorm Zip</small></label>
                                            <input name="zipfile" type="file" class="form-control" >
                                        </div>
                                    @endif

                                </div>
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
            <!-- Add New Module End -->

            <!-- Edit Module -->
{{--            <div class="modal fade" id="edit_module" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">--}}
{{--                <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--                    <div class="modal-content">--}}
{{--                        <div class="modal-header">--}}
{{--                            <h6 class="modal-title text-center mx-auto">Edit Module</h6>--}}
{{--                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>--}}
{{--                        </div>--}}
{{--                        <div class="modal-body">--}}
{{--                            <form>--}}
{{--                                <div class="form-row">--}}
{{--                                    <div class="form-group col-lg-12">--}}
{{--                                        <input id="departmentModalInput" type="text" placeholder="Edit a Module Name" class="form-control">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="form-row">--}}
{{--                                    <div class="form-group col-lg-12">--}}
{{--                                        <input name="no_topics" type="hidden" value="0" class="form-control">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="row mt-5">--}}
{{--                                    <div class="col-lg-3 ml-auto mx-0">--}}
{{--                                        <button type="button" class="btn btn-success btn-block mt-5">Submit</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </form>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
            <!-- Edit Module End -->


            <!-- Edit Module -->
            <div class="modal fade" id="edit_Module" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Module</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('course/editmodule') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="mod_name" type="text" name="name" placeholder="" class="form-control">
                                        <input id="mod_id" type="hidden" name="id" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="submit" class="btn btn-success btn-block mt-5">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edit Module End -->
            @endsection

