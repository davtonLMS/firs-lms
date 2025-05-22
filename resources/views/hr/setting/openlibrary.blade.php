@extends('layouts.Hr')
@section('content')
@php
use Carbon\Carbon;
@endphp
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
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses" class="img-fluid" /> Back
                        </a>
                    </p>
                </div>
            </div>

            <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="row">
                    <div class="col-lg-12 my-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <p class="text-green text-uppercase mb-0">Open Library Management</p>
                            </div>
                            <div class="col-lg-3">

                            </div>
                            <div class="col-lg-3">
                                <button class="btn btn-green font-13  btn-block" data-toggle="modal" data-target="#calender-modal"> Add New Resource </button>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="card--dashboard mt-4 p-3">
                    <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                        <p class="text-green text-uppercase mb-0">Uploaded Resources</p>
                        <hr>

                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Resource Title</th>
                                <th class="text-dark select-filter">Tag Section</th>
                                <th class="text-dark select-filter">Author</th>
                                <th class="text-dark select-filter">Date Posted</th>
                                <th class="text-dark select-filter">Posted Content</th>
                                <th class="text-dark select-filter">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($library as $item)
                            @php
                            $posted_date = Carbon::parse($item->created_at)->format('d, M Y');
                            @endphp
                            <tr>
                                <td class="text-dark text-center">{{ $i }}</td>
                                <td class="text-dark">{{ $item->title  }}</td>
                                <td class="text-green "> <span class="library-round"> {{ @$item->category->name }} </span></td>
                                <td class="text-dark">{{ $item->author }}</td>
                                <td class="text-dark">{{ $posted_date }}</td>
                                <td class="text-dark"> <button class="button-viewocontent text-green Libray-preview" id="Libray-preview" data-resources="{{ $item->resource_path }}">View Content </button></td>
                                <td class="text-dark" style="min-width: 100px">

                                    <a href="#" class="dropdown-togger btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Options <i class="fa fa-caret-down"></i>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item font-12 EditLibraryResource" data-title="{{ $item->title}}" data-author="{{ $item->author}}" data-tag="{{ $item->category_id}}" data-description="{{ $item->description}}" data-editid="{{ $item->id}}" data-header="{{$item->header_path}}" data-resource="{{$item->resource_path}}">Edit Resource</a>
                                        <a class="dropdown-item font-12 text-danger" href="{{ url('hr/deleteopen-library/'.$item->id) }}" onclick="return confirm('Are you sure, You want to proceed?')" onclick="return confirm('Are you sure?')">Delete Resource</a>
                                    </div>
                                </td>
                            </tr>
                            <?php $i++; ?>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $library->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="calender-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Add New Resource</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/uploadopen-library') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="title" class="form-control rounded-0" placeholder="Enter Resource Title">
                                </div>

                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="description" class="form-control rounded-0" placeholder="Give short description of the resource">

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <select class="custom-select " name="tag" style="width: 100%; height: 40px !important">
                                        <option value="">Tag Selection</option>
                                        @foreach($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="author" class="form-control rounded-0" placeholder="Name of Author">
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 mx-auto my-2 upload-btn-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="header" id="" placeholder="Upload resource header (file format: JPG, PNG, JPEG)" class="form-control rounded-0">

                                </div>
                                <div class="col-md-4">
                                    <button for="header-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <input id="header-upload" name='header' type="file" accept=".png,.jpg,.jpeg" required="">
                            <span id="header-chosen">No file chosen</span>
                        </div>

                        <div class="col-lg-12 mx-auto my-2 upload-btn-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="resource" id="" placeholder="Upload resource content (File format: DOCX, PDF File)" class="form-control rounded-0">

                                </div>
                                <div class="col-md-4">
                                    <button for="resource-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <input id="resource-upload" name='resource' type="file" accept=".docx,.pdf" required="">
                            <span id="resource-chosen">No file chosen</span>
                            <span id="preview-error"></span>
                            <input type="hidden" name="converted_html" id="converted_html">
                        </div>

                    </div>

                    <div class="row mt-2" style="display: none;">
                        <div class="col-lg-12 ml-auto mx-0">
                            <p>Content preview</p>
                            <div id="preview_resources" class="border p-4 my-3 bg-light rounded"></div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-lg-12 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Upload Resource</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="librarypreview-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -10px; ">
    <div class="modal-dialog  modal-dialog-half" role="document">
        <div class="modal-content" style="background-color: #F5FFF9;">
            <div class="modal-header">

                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div id="preview_resources_modal" class="p-3 my-2  preview_resources_modal" style="height: 600px;
    overflow: scroll;">

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="Edit-Library-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="margin-top: -50px">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Edit Resource</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('hr/editopen-library') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row mt-4">
                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="title" id="edittitle" class="form-control rounded-0" placeholder="Enter Resource Title">
                                </div>

                            </div>

                        </div>
                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" required="required" name="description" id="editdescription" class="form-control rounded-0" placeholder="Give short description of the resource">

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-12 mx-auto  my-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <select class="custom-select " name="tag" id="edittag" style="width: 100%; height: 40px !important">
                                        <option value="">Tag Selection</option>
                                        @foreach($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" required="required" name="author" id="editauthor" class="form-control rounded-0" placeholder="Name of Author">
                                    <input type="hidden" required="required" name="library_id" id="editid" class="form-control rounded-0" placeholder="Name of Author">
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 mx-auto my-2 upload-btn-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="header" id="" placeholder="Upload resource header (file format: JPG, PNG, JPEG)" class="form-control rounded-0 ">

                                </div>
                                <div class="col-md-4">
                                    <button for="editheader-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <input id="editheader-upload" name='header' type="file" accept=".png,.jpg,.jpeg" required="">
                            <span id="editheader-chosen">No file chosen</span>
                        </div>

                        <div class="col-lg-12 mx-auto my-2 upload-btn-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="resource" id="" placeholder="Upload resource content (File format: DOCX, PDF File)" class="form-control rounded-0 editresource-upload">

                                </div>
                                <div class="col-md-4">
                                    <button for="editresource-upload" class="p-3 custom-file-upload btn btn-green btn-upload btn-block font-13" style="line-height: 0;position: relative;">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <input id="editresource-upload" name='resource' class="editresource-upload" type="file" accept=".docx,.pdf">
                            <span id="editresource-chosen">No file chosen</span>

                        </div>

                    </div>

                    <div class="row mt-2" style="display: none;">
                        <div class="col-lg-12 ml-auto mx-0">
                            <p>Content preview</p>
                            <div id="preview_resources" class="border p-4 my-3 bg-light rounded"></div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-lg-12 ml-auto mx-0">
                            <button class="btn btn-success btn-block">Update Resource</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection