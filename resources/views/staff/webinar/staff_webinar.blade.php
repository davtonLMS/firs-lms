@extends('layouts.Staff')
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


            <div class="row my-5">
                <div class="col-md-12">

                    <div class="card--dashboard">
                        <section id="tabs" class="project-tab">
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade px-4 show active" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">
                                    <div class="px-lg-4 px-2 py-3 d-flex flex-column flex-lg-row">
                                        <div class="col my-2">
                                            <h5 class="mt-1 mb-0 text-green text-uppercase font-14">All Webinars</h5>
                                        </div>
                                    </div>

                                    <div class="row mt-3 px-lg-4 px-2">

                                        @foreach($webinars as $web)
                                        <div class="col-lg-6">
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url({{ asset($web->webinar->image) }});
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">
                                                        <p class="mb-1 font-weight-bold">{{ $web->webinar->name }} </p>
                                                        <p class="text-muted small mb-1">{{ date('d M Y', strtotime($web->webinar->created_at)) }}</p>

                                                        <div class="mt-4">
                                                            <a href="{{ url('webinar/details/'.$web->webinar->slug) }}" class="btn btn-green font-12 px-3">View Details</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
{{--                                        <div class="col-lg-6">--}}
{{--                                            <div data-filter-item data-filter-name="project management">--}}

{{--                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                            height: 150px;--}}
{{--                                                                            width: 100%;--}}
{{--                                                                            background-size: cover;--}}
{{--                                                                            background-repeat: no-repeat">--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <p class="mb-1 font-weight-bold">Maximizing Profits in 2020 </p>--}}
{{--                                                        <p class="text-muted small mb-1">22 Jul 2020</p>--}}
{{--                                                        <div class="mt-4">--}}
{{--                                                            <a href="staff_webinar_detail.html" class="btn btn-green font-12 px-3">View Details</a>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col-lg-6">--}}
{{--                                            <div data-filter-item data-filter-name="project management">--}}
{{--                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                            height: 150px;--}}
{{--                                                                            width: 100%;--}}
{{--                                                                            background-size: cover;--}}
{{--                                                                            background-repeat: no-repeat">--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <p class="mb-1 font-weight-bold">Think Smart, Work Hard </p>--}}
{{--                                                        <p class="text-muted small mb-1">22 Jul 2020</p>--}}

{{--                                                        <div class="mt-4">--}}
{{--                                                            <a href="staff_webinar_detail.html" class="btn btn-green font-12 px-3">View Details</a>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col-lg-6">--}}
{{--                                            <div data-filter-item data-filter-name="project management">--}}

{{--                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                            height: 150px;--}}
{{--                                                                            width: 100%;--}}
{{--                                                                            background-size: cover;--}}
{{--                                                                            background-repeat: no-repeat">--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <p class="mb-1 font-weight-bold">Maximizing Profits in 2020 </p>--}}
{{--                                                        <p class="text-muted small mb-1">22 Jul 2020</p>--}}
{{--                                                        <div class="mt-4">--}}
{{--                                                            <a href="staff_webinar_detail.html" class="btn btn-green font-12 px-3">View Details</a>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>
                                </div>
                            </div>
                        </section>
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

    <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <form action="jhkjhkj" class="modal-content">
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
                                <label class="custom-control-label" for="check1">Send to all Staff</label><br >
                            </div>
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" placeholder="Webinar Title" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" placeholder="Webinar Link" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" placeholder="Webinar Date" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <input id="departmentModalInput" type="text" placeholder="Webinar Time" class="form-control">
                        </div>
                        <div class="form-group col-lg-6">
                            <div class="input-group mb-3 col-sm-12 px-0">
                                <input id="departmentModalInput" type="text" placeholder="Maximum Number of Participant" class="form-control w-100 mb-3">
                            </div>
                            <textarea id="departmentModalInput" type="text" placeholder="Description about webinar" class="form-control" rows="6"></textarea>
                        </div>
                        <div class="form-group col-lg-6">
                            <div class="custom-file-container" data-upload-id="myUploader">

                                <label class="custom-file-container__custom-file" >
                                    <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                    <input type="file" class="custom-file-container__custom-file__custom-file-input" accept="*">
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
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal"/></span> </button>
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
                                    <label class="custom-control-label" for="check3">Send to all Staff</label><br >
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Webinar Title</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Title" class="form-control view">
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Webinar Link</label>
                                <input id="departmentModalInput" type="text" placeholder="Webinar Link" class="form-control view">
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
