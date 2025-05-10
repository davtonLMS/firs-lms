@extends('layouts.Hr')
@section('content')
        <style type="text/css">
            .select2-container{
                width: 100%!important;
            }
        </style>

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
                                        <a href="{{ url('hr/course/modules/topics/'.$module_id) }}">
                                            <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back
                                        </a>
                                    </p>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-12">
                                   <div class="row">

                                        <div class="col-lg-12 px-3 my-4">
                                            <span class="text-green text-uppercase">{{ $topic->name }} Resources</span>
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

                                    @if($davtonCourse == false)
                                        <div class="text-right my-3">
                                            <a href="#" data-toggle="modal" data-target="#add_video" class="btn font-13 btn-green py-1 text-white ml-2">Add Video</a>
                                            <a href="#" data-toggle="modal" data-target="#add_pdf" class="btn font-13 btn-green py-1 text-white ml-2">Add PDF</a>
                                        </div>
                                    @endif
                                </div>

                            </div>


                                <div class="card--dashboard mt-4 p-3">
                                <table id="quiz" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Name</th>
                                            <th class="text-dark select-filter">Type</th>
                                            <th class="text-dark select-filter">Primary Content</th>
                                            <th class="text-dark">Created On</th>
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($resources as $res)
                                    <tr>
                                        <td class="text-dark">{{ $i }}</td>
                                        <td class="text-dark ">{{ $res->name }} </td>
                                        <td class="text-dark ">
                                            @if(is_object($res->category))
                                                {{ $res->category->name }}
                                            @endif
                                        </td>
                                        <td class="text-dark ">
                                            @if(is_null($res->primary))
                                                {{ 'No' }}
                                            @else
                                            {{ 'Yes' }}
                                            @endif
                                        </td>
                                        <td class="text-dark">{{ date('Y-m-d', strtotime($res->created_at)) }} </td>
                                        <td class="text-dark" style="min-width: 100px">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                @if($davtonCourse == false)
                                                    @if(is_null($res->primary))
                                                        <a class="dropdown-item font-12"
                                                           onclick="return confirm('Are you sure?')"
                                                           href="{{ url('topic/setprimary/'.$res->id) }}">Set as primary content</a>
                                                    @endif
                                                @endif

                                                @if($davtonCourse == false)
                                                    <a class="dropdown-item font-12"
                                                       onclick="return confirm('Are you sure?')"
                                                       href="{{ url('delete/resource/'.$res->id) }}">Delete</a>
                                                    <a class="dropdown-item font-12"
                                                       onclick="return confirm('Are you sure?')"
                                                       href="{{ url('hr/topic/resources/enable_download/'.$res->id) }}"> 
                                                       
                                                       @if($res->enable_download == 1)
                                                            Download Enabled ( Click to Disable Download) 
                                                       @else
                                                            Download Disabled ( Click to Enable Download)
                                                        @endif
                                                    
                                                    </a>
                                                @endif

                                            </div>
{{--                                                <a class="dropdown-item font-12" href="#">Set as primary content</a>--}}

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

        <!-- Add SCORM -->
        <div class="modal fade" id="add_scorm" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-center mx-auto">Add SCORM Resource</h6>
                        <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">
                                <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form  action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-lg-12">
                                    <input id="departmentModalInput" name="name" type="text" placeholder="Enter a Resource Title" class="form-control" required="">
                                </div>
                                <div class="form-group col-lg-12">
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" name="primary_content" class="custom-control-input" value="1" id="check1">
                                        <label class="custom-control-label" for="check1">Set As Primary Content</label><br >
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mt-4">
                                <!-- <div class="col-lg-4 mx-auto col-4 my-2 upload-btn-wrapper">
                                    <button type="button" class="btn btn-green btn-upload btn-block font-13">Browse File</button>
                                    <input type="file" name="company_profile" required="" accept=".zip,.rar,.7zip">
                                </div> -->
                                <div class="col-lg-6 mx-auto col-4 my-2 upload-btn-wrapper">
                                    <label for="file-upload" class="custom-file-upload btn btn-green btn-upload btn-block font-13">
                                        Browse File (Zip/Rar Only)
                                    </label>
                                    <input id="file-upload" name='scorm_file' type="file"  accept=".zip,.rar,.7zip" required="">
                                </div>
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
        <!-- Add SCORM End -->

        <!-- Add Document -->
{{--        <div class="modal fade" id="add_pdf" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">--}}
{{--            <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--                <div class="modal-content">--}}
{{--                    <div class="modal-header">--}}
{{--                        <h6 class="modal-title text-center mx-auto">Add Document Resource</h6>--}}
{{--                        <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">--}}
{{--                            <span aria-hidden="true">--}}
{{--                                <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />--}}
{{--                            </span>--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                    <div class="modal-body">--}}
{{--                        <form  action="" method="post" enctype="multipart/form-data">--}}
{{--                            @csrf--}}
{{--                            <div class="form-group col-lg-12">--}}
{{--                                <input id="departmentModalInput" name="name" type="text" placeholder="Enter a Resource Title" class="form-control" required="">--}}
{{--                            </div>--}}
{{--                            <div class="form-group col-lg-12">--}}
{{--                                <div class="mt-2">--}}
{{--                                    <input type="checkbox" name="primary_content" value="1" class="custom-control-inputs form-check" id="check1">--}}
{{--                                    <label class="custom-control-labels" for="check1">Set As Primary Content</label><br >--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="form-group row mt-4">--}}
{{--                                <div class="col-lg-4 mx-auto col-4 my-2 upload-btn-wrapper">--}}
{{--                                    <label for="file-upload" class="custom-file-upload btn btn-green btn-upload btn-block font-13">--}}
{{--                                        Browse File (Documents Only)--}}
{{--                                    </label>--}}
{{--                                    <input id="file-upload" name='document_file' type="file"  accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required="">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row mt-5">--}}
{{--                                <div class="col-lg-3 ml-auto mx-0">--}}
{{--                                    <button type="submit" class="btn btn-success btn-block mt-5">Submit</button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </form>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        <!-- Add Document End -->


        <!-- Add PDF -->
        <div class="modal fade" id="add_pdf" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-center mx-auto">Add PDF Resource</h6>
                        <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                    </div>
                    <div class="modal-body">
                        <form  action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Enter a Resource Title" name="name" class="form-control" required="">
                            </div>
                            <div class="form-group col-lg-12">
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" name="primary_content" value="1" class="custom-control-input" id="check2">
                                    <label class="custom-control-label" for="check2">Set As Primary Content</label><br >
                                </div>
                            </div>
                            <div class="form-group col-lg-12">
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" name="disable_download" value="2" class="custom-control-input" id="check3">
                                    <label class="custom-control-label" for="check3">Disable PDF Download</label><br >
                                </div>
                            </div>
                            <div class="form-group row mt-4">
                                <div class="col-lg-6 mx-auto col-4 my-2 upload-btn-wrapper">
                                    <label for="pdf-upload" class="custom-file-upload btn btn-green btn-upload btn-block font-13">
                                        Browse File (PDF Only)
                                    </label>
                                    <input id="pdf-upload" name='document_file' type="file" accept="application/pdf" required="">
                                    <span id="pdf-chosen">No file chosen</span>
                                </div>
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
        <!-- Add PDF End -->

        <!-- Add Video -->
        <div class="modal fade" id="add_video" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-center mx-auto">Add Video Resource</h6>
                        <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">
                                <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" name="name" placeholder="Enter a Resource Title" class="form-control" required="">
                            </div>
                            <div class="form-group col-lg-12">
                                <div class="mt-2">
                                    <input type="checkbox" name="primary_content" value="1" class="custom-control-inputs form-check" id="check1">
                                    <label class="custom-control-labels" for="check1">Set As Primary Content</label><br >
                                </div>
                            </div>
                            <div class="form-group row mt-4">
                                <div class="col-sm-7 text-center mx-auto">
                                    <select class="custom-select select2 custom-select-sm c-type w-100" name="videotype_slug" required="">
                                        <option value="">Select Video type</option>
                                        @foreach($videotype as $vid)
                                            <option value="{{ $vid->slug }}">{{ $vid->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-lg-12">
                                    <input name="content" style="display: none;" id="input" type="text" placeholder="" class="form-control group font-16" required>
                                </div>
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
        <!-- Add Video End -->

        @endsection
