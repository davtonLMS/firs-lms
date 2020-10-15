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


            <div class="row mx-md-2 my-5">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-lg-12 px-3 mb-3">
                            <span class="text-green text-uppercase">Webinar</span>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search Webinar" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                        <button class="btn btn-green py-1 font-13" type="button" data-toggle="modal" data-target="#compose">Create Webinar</button>
                    </div>


                    @if(isset($webinar) && $webinar->count() == 0)
                        <div class="card--dashboard">
                            <div class="px-4 py-5 mt-5 text-center d-nones">
                                <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no webinar at the moment.</p>
                                <p class="mb-0 font-weight-light font-13">Click “Create Webinar" to create a new webinar.</p>

                                <button type="button" class="btn btn-green my-4" data-toggle="modal" data-target="#compose">Create Webinar</button>
                            </div>
                        </div>
                    @else
                        <div class="card--dashboard mt-4 p-3">
                        <table class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">
                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                            <thead class="border-top--0">
                                <tr>
                                    <th class="text-dark text-center">#</th>
                                    <th class="text-dark">Webinar</th>
                                    <th class="text-dark select-filter">Company</th>
                                    <th class="text-dark">Date</th>
                                    <th class="text-dark">Time</th>
                                    <th class="text-dark d-none">Status</th>
                                    <th class="text-dark select-filter">Participant</th>
                                    <th class="text-dark">Date Created</th>
                                    <th class="text-dark" style="min-width: 100px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th class="text-dark text-center">#</th>
                                    <th class="text-dark">Webinar</th>
                                    <th class="text-dark select-filter">Company</th>
                                    <th class="text-dark">Date</th>
                                    <th class="text-dark">Time</th>
                                    <th class="text-dark d-none">Status</th>
                                    <th class="text-dark select-filter">Participant</th>
                                    <th class="text-dark">Date Created</th>
                                    <th class="text-dark" style="min-width: 100px">
                                        <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline" data-toggle="modal" data-target="#webinar">Edit Detail</button>
                                        <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-caret-down"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#webinar">Edit</a>
                                            <a class="dropdown-item font-12" href="view_registrant.html">View Registrants</a>
                                            <a class="dropdown-item font-12" href="view_attendee.html">View Attendees</a>
                                            <a class="dropdown-item font-12" href="#">Disable</a>
                                            <a class="dropdown-item font-12" href="#">Delete</a>
                                        </div>
                                    </th>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    @endif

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

    <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <form action="{{ url('webinar/add') }}" method="post" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Webinar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-lg-9 select2-webinar">
                            <select class="js-example-basic-single w-100 contact check1" name="state" id="select-contact"  multiple="multiple">
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group col-lg-3">
                            <div class="custom-control custom-checkbox mt-2">
                                <input type="checkbox" class="custom-control-input" id="check1">
                                <label class="custom-control-label" for="check1">Send to all HRs</label><br >
                            </div>
                        </div>
                        <div class="form-group col-lg-5">
                            <input id="departmentModalInput" type="text" name="name" placeholder="Webinar Title" class="form-control">
                        </div>
                        <div class="form-group col-lg-4">
                            <input id="departmentModalInput" type="text" name="link" placeholder="Webinar Link" class="form-control">
                        </div>
                        <div class="form-group col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="medium" id="exampleRadios1" value="zoom" checked>
                                <label class="form-check-label" for="exampleRadios1">
                                    Zoom
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="medium" id="exampleRadios2" value="microsoft-team">
                                <label class="form-check-label" for="exampleRadios2">
                                    Microsoft Teams
                                </label>
                            </div>
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" name="date" placeholder="Webinar Date" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" name="time" placeholder="Webinar Time" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <div class="input-group mb-3 col-sm-12 px-0">
                                <input id="departmentModalInput" type="number" name="participants" placeholder="Maximum Number of Participant" class="form-control w-100 mb-3">

                                <div class="input-group-prepend">
                                    <span class="input-group-text">&#x20A6;</span>
                                </div>
                                <input type="text" class="form-control cost check2" name="cost" placeholder="Price per user" aria-label="Amount (to the nearest naira)">
                                <div class="input-group-append">
                                    <span class="input-group-text">.00</span>
                                </div>

                                <div class="custom-control custom-checkbox mt-2 ml-2">
                                    <input type="checkbox" class="custom-control-input" id="check2">
                                    <label class="custom-control-label" for="check2">Free Webinar</label><br >
                                </div>
                            </div>
                            <textarea id="departmentModalInput" type="text" name="description" placeholder="Description about webinar" class="form-control" rows="6"></textarea>
                        </div>
                        <div class="form-group col-lg-6">
                            <div class="custom-file-container" data-upload-id="myUploader">

                                <label class="custom-file-container__custom-file" >
                                    <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                    <input type="file" name="image" class="custom-file-container__custom-file__custom-file-input" accept="*">
                                    <span class="custom-file-container__custom-file__custom-file-control"></span>
                                </label>

                                <div class="col--5 custom-file-container__image-preview">
                                    <label><a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image"><img src="img/close-button.svg" class="img-fluid" style="width: 22px;" /></a></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 ml-auto mx-0">
                            <button type="button" class="btn btn-success btn-block">Create Webinar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Webinar Modal -->
    <div class="modal fade" id="webinar" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Webinar Detail</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-9 select2-webinar">
                                <label>Invite List</label>
                                <select class="webinar w-100 view contact2 check3" name="state" id="select-contact" multiple="multiple" style="height: 100px">
                                    <option></option>
                                </select>
                            </div>
                            <div class="form-group col-lg-3">
                                <div class="custom-control custom-checkbox mt-4 pt-3">
                                    <input type="checkbox" class="custom-control-input view" id="check3">
                                    <label class="custom-control-label" for="check3">Send to all HRs</label><br >
                                </div>
                            </div>
                            <div class="form-group col-lg-5">
                                <label>Webinar Title</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Title" class="form-control view">
                            </div>
                            <div class="form-group col-lg-4">
                                <label>Webinar Link</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Link" class="form-control view">
                            </div>
                            <div class="form-group col-lg-3">
                                <label>Webinar Channel</label>
                                <div class="form-check">
                                    <input class="form-check-input view" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                                    <label class="form-check-label" for="exampleRadios1">
                                        Zoom
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input view" type="radio" name="exampleRadios" id="exampleRadios2" value="option2">
                                    <label class="form-check-label" for="exampleRadios2">
                                        Microsoft Teams
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Webinar Date</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Date" class="form-control view">
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Webinar Time</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Time" class="form-control view">
                            </div>
                            <div class="form-group col-lg-6">

                                <label>Maximum Number of Participant</label>
                                <input id="departmentModalInput" type="text" placeholder="Maximum Number of Participant" class="form-control w-100 mb-3 view">

                                <label>Price per User</label>
                                <div class="input-group mb-3 col-sm-12 px-0">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">&#x20A6;</span>
                                    </div>
                                    <input type="text" class="form-control cost2 view check4" placeholder="Price per user" aria-label="Amount (to the nearest naira)">
                                    <div class="input-group-append">
                                        <span class="input-group-text">.00</span>
                                    </div>

                                    <div class="custom-control custom-checkbox  mt-2 ml-2">
                                        <input type="checkbox" class="custom-control-input view" id="check4">
                                        <label class="custom-control-label" for="check4">Free Webinar</label><br >
                                    </div>
                                </div>

                                <label>Webinar Description</label>
                                <textarea id="departmentModalInput" type="text" placeholder="Description about webinar" class="form-control view" rows="6"></textarea>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Cover Image</label>
                                <div class="custom-file-container" data-upload-id="myUploaderUpdate">

                                    <label class="custom-file-container__custom-file" >
                                        <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                        <input type="file" class="view custom-file-container__custom-file__custom-file-input" accept="*">
                                        <span class="custom-file-container__custom-file__custom-file-control"></span>
                                    </label>

                                    <div class="col--5 custom-file-container__image-preview">
                                        <label><a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image"><img src="img/close-button.svg" class="img-fluid" style="width: 22px;" /></a></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
    <!-- Webinar Modal End -->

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
