@extends('layouts.Staff')
@section('content')
    <div id="content">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 mt-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/setting') }}">
                                <img src="{{ asset('hr/img/back_button.png') }}" alt="go back" class="img-fluid"/> Back</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mx-md-2">

            <div class="col-md-3 my-3">
                <div class="card--dashboard profile-height-default">
                    <div class="">
                        <form class="">
                            <div class="text-center" style="background: linear-gradient(180deg, #D7D7D7 25.21%, rgba(215, 215, 215, 0.2) 66.13%, rgba(164, 164, 164, 0) 100%); height: ; border-radius: 9px 9px 0px 0px;">
                                <img src="{{ asset('staff/img/upload.png') }}" class="img-fluid border-0" id="logo_placeholder" style="border-radius: 9px 9px 0px 0px;" />
                            </div>

                            <div class="px-2 text-center mt-3">
                                <div class="upload-btn-wrapper">
                                    <button class="btn btn-green font-11 py-1 px-3 mb-2">Upload Photo</button>
                                    <input id="logo_image" type="file" />
                                </div>


                                <div class="row my-3">
                                    <div class="font-12 col-lg-7 text-lg-left">Date Added:</div>
                                    <div class="font-12 col text-md-right">28-03-2019</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-8 text-lg-left">Assigned Course:</div>
                                    <div class="font-12 col text-md-right">07</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-8 text-lg-left">Trophy:</div>
                                    <div class="font-12 col text-md-right">12</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-8 text-lg-left">Status:</div>
                                    <div class="font-12 col text-md-right">Active</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-5 text-lg-left">Department:</div>
                                    <div class="font-12 col-lg-7 text-md-right">Customer Service</div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8 my-3">
                <div class="card--dashboard profile-height-default">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">My Profile</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-12 mt-3 mb-5">
                            <form class="">
                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="first_name" class="text-grey small">First Name</label>
                                        <input type="text" class="form-control mb-2" id="first_name" name="first_name" placeholder="" disabled>
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="last_name" class="text-grey small">Last Name</label>
                                        <input type="text" class="form-control mb-2" id="last_name" name="last_name" placeholder="" disabled>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="staff_id" class="text-grey small">Staff ID</label>
                                        <input type="text" class="form-control mb-2" id="staff_id" name="staff_id" placeholder="" disabled>
                                    </div>                                            <div class="form-group col-md-5">
                                        <label for="email" class="text-grey small">Email</label>
                                        <input type="text" class="form-control mb-2" id="email" name="email" placeholder="" disabled>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="mobile_number" class="text-grey small">Mobile Number</label>
                                        <input type="text" class="form-control mb-2" id="mobile_number" name="mobile_number" placeholder="">
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="gender" class="text-grey small">Select Gender</label>
                                        <select type="text" class="custom-select mb-2 font-12" id="gender" name="gender" placeholder="">
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col-md-7">
                                        <button class="btn btn-green font-14 my-2 md-btn-block">Update Changes</button>

                                        <button class="btn btn-outline--green font-14 ml-md-4 px-4 width-150 my-2 md-btn-block">Cancel</button>

                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>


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

        </div>
    </div>
@endsection
