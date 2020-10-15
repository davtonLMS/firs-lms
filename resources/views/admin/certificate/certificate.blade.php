@extends('layouts.Admin')
@section('content')

            <div id="content">

                <div class="position-relative">


                    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                        <div class="container-fluid">
                            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"  > <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
                        </div>
                    </nav>
                    <div class="row mx-md-2 my-5">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-lg-12 my-2">
                                    <p class="text-green text-uppercase mb-0">Certificates</p>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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

                            <div class="card--dashboard">
                                <section id="tabs" class="project-tab">
                                    <div class="tab-content my-3" id="nav-tabContent">
                                        <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                            <table id="users" class="data_table table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                                <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">#</th>
                                                        <th class="text-dark">Full Name</th>
                                                        <th class="text-dark select-filter">Company</th>
                                                        <th class="text-dark select-filter">Course Completed</th>
                                                        <th class="text-dark">Date Completed</th>
                                                        <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <th class="text-dark">#</th>
                                                    <th class="text-dark">Full Name</th>
                                                    <th class="text-dark ">Company</th>
                                                    <th class="text-dark">Course Completed</th>
                                                    <th class="text-dark">Date Completed</th>
                                                    <th class="text-dark" style="min-width: 100px">
                                                        <a href="#" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline">View Certificate</a>
                                                    </th>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div aria-hidden="true" class="onboarding-modal modal fade animated" id="acc_details" role="dialog" tabindex="-1">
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



            <!-- Staff group Modal -->
            <div class="modal fade" id="staff_group-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create New Group</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <input id="departmentModalInput" type="text" placeholder="Enter a group name" class="form-control"> </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-block"  >Add</button>
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
                                <p class="modal-paragraph font-10 text-muted">You can create a  minimum of  10 Group at a time by entering a name and adding it.</p>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button   class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Staff group Modal End -->



            <!--Edit Staff group Modal -->
            <div class="modal fade" id="staff_group-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit User Group</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-9">
                                        <input id="departmentModalInput" type="text" placeholder="Enter a group name" class="form-control"> </div>
                                    <div class="form-group col-lg-3">
                                        <button id="departmentSubmit" class="btn btn-success btn-block">Add</button>
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
                                <p class="modal-paragraph font-10 text-muted">You can create a  minimum of  10 Group at a time by entering a name and adding it.</p>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button   class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Staff group Modal End -->


            <!-- Multiple staff upload Modal -->
            <div class="modal fade" id="multiple-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add Multiple Users</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="text-center mt-3">
                                    <img src="img/xls.svg" alt="multiple staff upload" class="img-fluid" >
                                    <p class="font-13 text-dark mt-3"><a href="#" class="text-green">Download</a> and Upload edited our xlsx file here to add multiple users</p>
                                </div>

                                <div class="custom-file my-2">
                                    <input type="file" class="custom-file-input" id="customFile">
                                    <div class="dummy-label">

                                    </div>
                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>



                                <div class="row mt-5">
                                    <div class="col-lg-9 ml-auto mx-0">
                                        <p class="font-13 mt-2">Dowload our xlsx document. <a class="text-blue ml-3" href="#">Download</a></p>
                                    </div>

                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button   class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Multiple staff upload Modal End -->


            <!-- single staff upload Modal -->
            <div class="modal fade" id="single-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add a Single User</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Surname" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="First Name" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Email" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Staff ID" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Staff Tel No." >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Department" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-6">
                                        <select type="text" class="custom-select dim">
                                            <option>Staff Level</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-6">
                                        <select type="text" class="custom-select dim">
                                            <option>Select Gender</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile">
                                    <div class="dummy-label">

                                    </div>
                                    <label class="custom-file-label" for="customFile">Choose Profile Photo</label>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-4 ml-auto mx-0">
                                        <button   class="btn btn-success btn-block">Upload User</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single staff upload Modal End -->

            <!-- Edit single staff Modal -->
            <div class="modal fade" id="edit-single-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit User</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Surname" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="First Name" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Email" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Staff ID" >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Staff Tel No." >
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="text" class="form-control rounded-0" placeholder="Department" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-6">
                                        <select type="text" class="custom-select dim">
                                            <option>Staff Level</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-6">
                                        <select type="text" class="custom-select dim">
                                            <option>Select Gender</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile">
                                    <div class="dummy-label">

                                    </div>
                                    <label class="custom-file-label" for="customFile">Choose Profile Photo</label>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-4 ml-auto mx-0">
                                        <button   class="btn btn-success btn-block">Upload User</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single staff upload Modal End -->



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

