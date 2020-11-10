@extends('layouts.Staff')
@section('content')
    <!-- Page Content  -->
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
                <div class="d-flex flex-column flex-lg-row">
                    <div class="col px-0">
                        <p class="text-green text-uppercase">Courses</p>
                    </div>

                    <div class="col text-md-right px-0">
                        <a href="{{ url('sf/course/library') }}" class="btn btn-green py-1 font-13">+ Request a Course</a>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="d-flex" style="align-items: center;justify-content: space-between;">

                        <div class="ml-auto my-4">
                            <input type="text" placeholder="Search Courses" class="form-control form-control-sm font-13" data-search >
                        </div>
                    </div>
                </div>


                <div class="card--dashboard mt-3">

                    <section id="tabs" class="project-tab">

                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Requested</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-assigned-tab" data-toggle="tab" href="#nav-assigned" role="tab" aria-controls="nav-assigned" aria-selected="false">Assigned</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-assigned-tab" data-toggle="tab" href="#nav-self" role="tab" aria-controls="nav-self" aria-selected="false">Self Enrolled</a>

                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Completed</a>
                            </div>
                        </nav>

                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="">

                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            <div data-filter-item data-filter-name="apple">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <p class="mb-1">Project Management Professional (PMP) Advanced</p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_detail.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Preview Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <p class="mb-1">Project Management Professional (PMP) </p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_detail.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Preview Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info" >
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <p class="mb-1">Project Management Professional (PMP) </p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_detail.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Preview Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info" >
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <p class="mb-1">Project Management Professional (PMP) </p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_detail.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Preview Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info" >
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <p class="mb-1">Project Management Professional (PMP) </p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_detail.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Preview Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-assigned" role="tabpanel" aria-labelledby="nav-assigned-tab">
                                <div class="">
                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($assigned_course as $ass)
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url({{ asset($ass->course->image) }});
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6" data-toggle="modal" data-target="#learning_path_draft">
                                                        <p class="mb-1">{{ $ass->course->name }}</p>
                                                        <p class="text-muted small mb-1">Assigned {{ date('M Y', strtotime($ass->created_at)) }}</p>
                                                        <div class="mb-2 row ">
                                                            <div class="col-lg-4 pt-1">
                                                                <button class="btn btn-primary weight-semi-bold font-11 py-0 weight-semi-bold rounded-0 btn-block" type="button">Learning Path </button>
                                                            </div>

                                                            <div class="col-lg-7 pt-1">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 20%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;20% Completed</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="font-12">{{ $ass->course->synopsis }}</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="{{ url('sf/course/play/'.$ass->course->slug) }}" class="btn btn-green font-12 width-150 md-btn-block" type="button">Continue Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            @endforeach
{{--                                            <div data-filter-item data-filter-name="project management">--}}

{{--                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">--}}
{{--                                                        <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                            height: 150px;--}}
{{--                                                                            width: 100%;--}}
{{--                                                                            background-size: cover;--}}
{{--                                                                            background-repeat: no-repeat">--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-lg-6" data-toggle="modal" data-target="#learning_path_draft">--}}
{{--                                                        <p class="mb-1">Project Management</p>--}}
{{--                                                        <p class="text-muted small mb-1">Assigned April 2019</p>--}}
{{--                                                        <div class="mb-2 row ">--}}
{{--                                                            <div class="col-lg-4 pt-1">--}}
{{--                                                                <button class="btn btn-primary weight-semi-bold font-11 py-0 weight-semi-bold rounded-0 btn-block" type="button">Learning Path </button>--}}
{{--                                                            </div>--}}

{{--                                                            <div class="col-lg-7 pt-1">--}}
{{--                                                                <div class="progress">--}}
{{--                                                                    <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0% Completed</div>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-lg-3">--}}
{{--                                                        <div class="show_button mt-lg-4">--}}
{{--                                                            <div class="mb-3">--}}
{{--                                                                <button class="btn btn-green font-12 width-150 md-btn-block" type="button">Start Course</button>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                </div>--}}
{{--                                            </div>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-self" role="tabpanel" aria-labelledby="nav-self-tab">
                                <div class="">
                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6" data-toggle="modal" data-target="#learning_path_draft">
                                                        <p class="mb-1">Project Management</p>
                                                        <p class="text-muted small mb-1">Assigned April 2019</p>
                                                        <div class="mb-2 row ">
                                                            <div class="col-lg-4 pt-1">
                                                                <button class="btn btn-primary weight-semi-bold font-11 py-0 weight-semi-bold rounded-0 btn-block" type="button">Learning Path </button>
                                                            </div>

                                                            <div class="col-lg-7 pt-1">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 20%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;20% Completed</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="staff_course_preview.html" class="btn btn-green font-12 width-150 md-btn-block" type="button">Continue Course</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div data-filter-item data-filter-name="project management">

                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6" data-toggle="modal" data-target="#learning_path_draft">
                                                        <p class="mb-1">Project Management</p>
                                                        <p class="text-muted small mb-1">Assigned April 2019</p>
                                                        <div class="mb-2 row ">
                                                            <div class="col-lg-4 pt-1">
                                                                <button class="btn btn-primary weight-semi-bold font-11 py-0 weight-semi-bold rounded-0 btn-block" type="button">Learning Path </button>
                                                            </div>

                                                            <div class="col-lg-7 pt-1">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0% Completed</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <button class="btn btn-green font-12 width-150 md-btn-block" type="button">Start Course</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">
                                <div class="">

                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">

                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3 rate" id="1" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6 rate" id="1" data-toggle="modal" data-target="#rate_course">
                                                        <p class="mb-1">Project Management</p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="#" class="btn btn-green font-12 width-150 md-btn-block" type="button">View Certificate</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                            <div data-filter-item data-filter-name="project management">
                                                <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                    <div class="col-lg-3 rate" id="2" data-toggle="modal" data-target="#rate_course">
                                                        <div style="background-image: url(img/course_placeholder.jpg);
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6 rate" id="2" data-toggle="modal" data-target="#rate_course">
                                                        <p class="mb-1">Project Management</p>
                                                        <p class="text-muted small mb-1">Last Updated April 2019</p>
                                                        <div class="mb-2">
                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                            <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                                        </div>
                                                        <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="show_button mt-lg-4">
                                                            <div class="mb-3">
                                                                <a href="#" class="btn btn-green font-12 width-150 md-btn-block" type="button">View Certificate</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </section>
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



    <!-- Learning path Modal -->
    <div class="modal fade" id="path-Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create LEARNING PATH(s)</h6>
                    <button type="button" class="close pr-3" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-9 mx-auto">
                                <input id="" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-lg-9 mx-auto">
                                <select id="" class="custom-select custom-select-sm">
                                    <option>Select the No. of levels you need in your learning Path</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="button" class="btn btn-success btn-sm btn-block">Next</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Learning path End -->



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

    <!-- Modal -->
    <div class="modal fade" id="learning_path_draft" tabindex="-1" role="dialog" aria-labelledby="learning_path_draft_title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-cente mx-auto" id="">Staff Learning Path</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center">

                    <div class="position-relative">
                        <img src="img/learning_path_draft.png" alt="learning path" class="img-fluid my-5" />


                        <img src="img/path_done.png" alt="learning path finished" class="img-fluid position-absolute" style="top:40px; left: 15px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_done.png" alt="learning path finished" class="img-fluid position-absolute" style="top:85px; right: 30px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_done.png" alt="learning path finished" class="img-fluid position-absolute" style="top:104px; left: 190px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_undone.png" alt="learning path finished" class="img-fluid position-absolute" style="top:175px; left: 100px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_undone.png" alt="learning path finished" class="img-fluid position-absolute" style="top:215px; right: 30px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_undone.png" alt="learning path finished" class="img-fluid position-absolute" style="top:270px; left: 30px;" data-toggle="tooltip" data-placement="bottom" title="Level" />

                        <img src="img/path_undone.png" alt="learning path finished" class="img-fluid position-absolute" style="bottom: 38px; left: 195px;" data-toggle="tooltip" data-placement="bottom" title="Level" />


                        <img src="img/path_finished.svg" alt="learning path finished" class="img-fluid position-absolute" style="bottom:35px;" />

                    </div>
                    <!-- <div class="row">
                        <div class="col-lg-12 text-center">
                            <a href="staff_course_library.html" class="btn btn-green text-uppercase btn-sm my-3 mt-lg-5 px-4 py-2">Start Course</a>
                        </div>
                    </div> -->
                </div>

            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="rate_course" tabindex="-1" role="dialog" aria-labelledby="rate_course_title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-body text-center">
                    <form action="">
                        <h1 class="modal-title text_primary font-weight-bold text_primary my-4" style="font-weight: 900;" id="rate_course_title">Rate This Course</h1>


                        <div class="stars mr-2">
                            <input class="star star-1" id="star-1" type="radio" name="star" value="1" />
                            <label class="star star-1" for="star-1"></label>

                            <input class="star star-2" id="star-2" type="radio" name="star" value="2" />
                            <label class="star star-2" for="star-2"></label>

                            <input class="star star-3" id="star-3" type="radio" name="star" value="3" />
                            <label class="star star-3" for="star-3"></label>

                            <input class="star star-4" id="star-4" type="radio" name="star" value="4" />
                            <label class="star star-4" for="star-4"></label>

                            <input class="star star-5" id="star-5" type="radio" name="star" value="5" />
                            <label class="star star-5" for="star-5"></label>
                        </div>


                        <div class="px-lg-5 mt-3">
                            <p class="weight-semi-bold mb-0">Level 1 completed, Proceed to Level 2</p>
                        </div>

                        <p class="font-13">Download your report or click view report to view score.</p>

                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <button class="btn btn-green text-uppercase btn-block btn-sm my-3 mt-lg-5 px-4 py-2" type="submit">Submit</button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

@endsection
