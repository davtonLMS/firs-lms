@extends('layouts.Hr')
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
                <div class="d-flex">
                    <div class="col px-0 my-3">
                        <a href="{{ url('hr/staff') }}" class="text-grey" class="fkont-13">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="d-flex" style="align-items: center;justify-content: space-between;">
                        <div class="">
                            <span class="text-green text-uppercase font-16" style="">{{ $staff->firstname.' '.$staff->lastname }} Courses</span>
                        </div>

                        <div class="">
                            <input type="text" placeholder="Search Courses" class="form-control form-control-sm font-13" data-search >
                        </div>
                    </div>
                </div>


                <div class="card--dashboard mt-3">

                    <section id="tabs" class="project-tab">

                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3 first active" id="nav-assigned-tab" data-toggle="tab" href="#nav-assigned" role="tab" aria-controls="nav-assigned" aria-selected="false">Assigned</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3 middle" id="nav-assigned-tab" data-toggle="tab" href="#nav-self" role="tab" aria-controls="nav-self" aria-selected="false">Self Enrolled</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3 middle" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="false">Requested</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3 middle" id="nav-completed-tab" data-toggle="tab" href="#nav-completed" role="tab" aria-controls="nav-completed" aria-selected="false">Completed</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3 last" id="nav-uncompleted-tab" data-toggle="tab" href="#nav-uncompleted" role="tab" aria-controls="nav-uncompleted" aria-selected="false">Uncompleted</a>
                            </div>
                        </nav>


                        @if(345==4)
                            <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Requested</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-assigned-tab" data-toggle="tab" href="#nav-assigned" role="tab" aria-controls="nav-assigned" aria-selected="false">Assigned</a>

                                <a class="nav-dash nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-assigned-tab" data-toggle="tab" href="#nav-self" role="tab" aria-controls="nav-self" aria-selected="false">Self Enrolled</a>

                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Completed</a>
                            </div>
                        </nav>
                        @endif




                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-assigned" role="tabpanel" aria-labelledby="nav-assigned-tab">
                                <div class="">
                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($assigned_paths as $pat)
                                                @if(is_object($pat->learningPath))
                                                <?php
                                                $completion = is_null($pat->completion_percentage) ? 0 : $pat->completion_percentage;
                                                ?>
                                                <div data-filter-item data-filter-name="project management">
                                                    <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                        <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                            <div style="background-image: url({{ asset('images/LuRasqqzqkWMWnTfbyw6Rxcj3B2xWFjgVX6zbPPS.jpeg') }});
                                                                            height: 150px;
                                                                            width: 100%;
                                                                            background-size: cover;
                                                                            background-repeat: no-repeat">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <p class="mb-1">{{ $pat->learningPath->name }} </p>
                                                                @if($pat->learningDuration)
                                                                    <p class="text-muted small mb-1">From {{ date('d M Y', strtotime($pat->learningDuration->start)) }} - to {{ date('d M Y', strtotime($pat->learningDuration->end)) }}</p>

                                                                @else
                                                                    <p class="text-muted small mb-1">Assigned {{ date('M Y', strtotime($pat->created_at)) }}</p>
                                                                @endif
                                                            
                                                            <div class="mb-2 row ">
                                                                <div class="col-lg-4 pt-1">
                                                                    <button class="btn btn-primary weight-semi-bold font-11 py-0 weight-semi-bold rounded-0 btn-block" type="button">Learning Path </button>
                                                                </div>

                                                                <div class="col-lg-7 pt-1">
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: {{ $completion }}%;" aria-valuenow="{{ $completion }}" aria-valuemin="0" aria-valuemax="100">{{ $completion }}% Completed</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if($pat->learningDuration)
                                                            <div style="display:inline-flex;gap:10px;">
                                                                <span class="font-12 font-bold">Start date: {{date("Y-m-d", strtotime($pat->learningDuration->start));}}</span>
                                                                <span class="font-12 font-bold">End date: {{date("Y-m-d", strtotime($pat->learningDuration->end));}}</span>
                                                            </div>
                                                            <!-- <p class="text-muted small mb-1">End Date {{ date('M Y', strtotime($pat->learningDuration->end)) }}</p> --> 
                                                            @endif
                                                        </div>

                                                        <div class="col-lg-3">
                                                            <div class="show_button mt-lg-4">
                                                                <div class="mb-3">
                                                                    <a href="{{ url('hr/learningpath/staff/courses/view/'.$pat->learningPath->slug) }}" class="btn btn-green font-12 width-150 md-btn-block" type="button">View Courses</a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                @endif
                                            @endforeach

                                            @foreach($assigned_course as $ass)
                                                @if(is_object($ass->course))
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

                                                            <div class="col-lg-6" data-toggle="modall" data-target="#learning_path_draft_">
                                                                <p class="mb-1">{{ $ass->course->name }}</p>
                                                                <p class="text-muted small mb-1">Assigned {{ date('F Y', strtotime($ass->created_at)) }}</p>

                                                                <?php
                                                                $progress_bar = $ass->progress_bar;
                                                                if(is_null($ass->progress_bar))
                                                                {
                                                                    $progress_bar = 0;
                                                                }
                                                                ?> 
                                                                <div class="mb-2 row ">
                                                                    <div class="col-lg-7 pt-1">
                                                                        <div class="progress">
                                                                            <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: {{ $progress_bar }}%;" aria-valuenow="{{ $progress_bar }}" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $progress_bar }}% Completed</div>
                                                                        </div>
                                                                    </div>

                                                                    <?php
//                                                                    if(is_object($ass->duration))
//                                                                    {
//                                                                    $duration = $ass->duration->duration;
//
//                                                                    $date_assigned = date('Y-m-d', strtotime($ass->created_at));
//                                                                    $today = date('Y-m-d');
//
//                                                                    $days_between = days_between($date_assigned, $today);
//                                                                    if($days_between > $duration)
//                                                                    {
//                                                                        $days_left = "0 day left";
//                                                                    } else {
//                                                                        $days_left = $duration - $days_between. " days left";
//                                                                    }

                                                                    ?>




                                                                    <?php
                                                                    if(is_object($ass->duration))
                                                                    {
                                                                    $courseStartDate = date("Y-m-d", strtotime($ass->duration->start));
                                                                    $courseEndDate = date("Y-m-d", strtotime($ass->duration->end));
                                                                    $duration = days_between($courseStartDate, $courseEndDate);
                                                                    $today = date('Y-m-d');

                                                                    $days_between = days_between($courseStartDate, $today);
                                                                    if($days_between > $duration)
                                                                    {
                                                                        $days_left = "0 day left";
                                                                    } else {
                                                                        $days_left = $duration - $days_between." day(s) left";
                                                                    }
                                                                    ?>
                                                                    <span>{{ $days_left }}</span>
                                                                    <?php } ?>

                                                                </div>


                                                                <p class="font-12">{{ $ass->course->synopsis }}</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nav-self" role="tabpanel" aria-labelledby="nav-self-tab">
                                <div class="">
                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($selfenrolled_course as $sec)
                                                @if(is_object($sec->course))
                                                    <div data-filter-item data-filter-name="project management">
                                                        <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                            <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                                <div style="background-image: url({{ asset($sec->course->image) }});
                                                                    height: 150px;
                                                                    width: 100%;
                                                                    background-size: cover;
                                                                    background-repeat: no-repeat">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6" data-toggle="modall" data-target="#learning_path_drafts">
                                                                <p class="mb-1">{{ $sec->course->name }}</p>
                                                                <p class="text-muted small mb-1">Assigned {{ date('M Y',strtotime($sec->created_at)) }}</p>


                                                                <?php
                                                                $progress_bar = $sec->progress_bar;
                                                                if(is_null($sec->progress_bar))
                                                                {
                                                                    $progress_bar = 0;
                                                                }
                                                                ?>
                                                                <div class="mb-2 row ">
                                                                    <div class="col-lg-7 pt-1">
                                                                        <div class="progress">
                                                                            <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: {{ $sec->progress_bar }}%;" aria-valuenow="{{ $progress_bar }}" aria-valuemin="0" aria-valuemax="100">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $sec->progress_bar }}% Completed</div>
                                                                        </div>
                                                                    </div>

                                                                    <?php
                                                                    if(is_object($sec->duration))
                                                                    {
                                                                    $duration = $sec->duration->duration;

                                                                    $date_assigned = date('Y-m-d', strtotime($sec->created_at));
                                                                    $today = date('Y-m-d');

                                                                    $days_between = days_between($date_assigned, $today);
                                                                    if($days_between > $duration)
                                                                    {
                                                                        $days_left = "0 day left";
                                                                    } else {
                                                                        $days_left = $duration - $days_between. " days left";
                                                                    }

                                                                    ?>
                                                                    <span>{{ $days_left }}</span>
                                                                    <?php } ?>

                                                                </div>

                                                                <p class="font-12">{{ $sec->course->synopsis }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="">
                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($requested_course as $req)
                                                @if(is_object($req->course))
                                                    <div data-filter-item data-filter-name="apple">
                                                        <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                            <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                                <div style="background-image: url({{ asset($req->course->image) }});
                                                                                    height: 150px;
                                                                                    width: 100%;
                                                                                    background-size: cover;
                                                                                    background-repeat: no-repeat">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6">
                                                                <p class="mb-1">{{ $req->course->name }}</p>
                                                                <p class="text-muted small mb-1">Last Updated {{ date('F Y', strtotime($req->course->updated_at)) }}</p>
                                                                <div class="mb-2">
        {{--                                                            <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
                                                                    <img src="{{ asset('hr/img/star.png') }}"  alt="rating" class="img-fluid mx-2"/>
                                                                </div>
                                                                <p class="font-12">{{ $req->course->synopsis }}</p>
                                                            </div>

                                                            <div class="col-lg-3">
                                                                <div class="show_button mt-lg-4">
                                                                    <div class="mb-3">
                                                                        <a href="{{ url('hr/course/approverequest/'.$req->id) }}" onclick="return confirm('Are you sure?')" class="btn btn-green font-12 width-150 md-btn-block">Assign Course</a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-completed" role="tabpanel" aria-labelledby="nav-completed">
                                <div class="">

                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($completed_course as $com)
                                                @if(is_object($com->course))
                                                    <div data-filter-item data-filter-name="">
                                                        <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                            <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                                <div style="background-image: url({{ asset($com->course->image) }});
                                                                    height: 150px;
                                                                    width: 100%;
                                                                    background-size: cover;
                                                                    background-repeat: no-repeat">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">
                                                                <p class="mb-1">{{ $com->course->name }} </p>
                                                                <p class="text-muted small mb-1">Last Updated {{ date('M Y',strtotime($com->course->updated_at)) }}</p>
                                                                <div class="mb-2">
{{--                                                                    <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>--}}
                                                                    <?php
                                                                    if(is_object($com->course->course_rating))
                                                                    {
                                                                        $rating = $com->course->course_rating->avg('rate');
                                                                        $rating = is_null($rating) ? 0 : $rating;
                                                                        $ratingImg = 'img/star'.$rating.'.png';
                                                                    } else {
                                                                        $ratingImg = '';
                                                                    }
                                                                    ?>
                                                                    @if($ratingImg != '')
                                                                        <img src="{{ asset($ratingImg) }}"  alt="rating" class="img-fluid mx-2"/>
                                                                    @endif

                                                                </div>
                                                                <p class="font-12">{{ $com->course->synopsis }}</p>
                                                            </div>

                                                            <div class="col-lg-3">
                                                                <div class="show_button mt-lg-4">
                                                                    <div class="mb-3">
                                                                        <a href="{{ url('certview/'.$com->id) }}" class="btn btn-green font-12 width-150 md-btn-block" type="button">View Certificate</a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-uncompleted" role="tabpanel" aria-labelledby="nav-uncompleted">
                                <div class="">

                                    <div class="row mt-3 px-4">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($uncompleted_course as $uncom)
                                                @if(is_object($uncom->course))
                                                    <div data-filter-item data-filter-name="project management">
                                                        <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                            <div class="col-lg-3" data-toggle="modal" data-target="#rate_course">
                                                                <div style="background-image: url({{ asset($uncom->course->image) }});
                                                                    height: 150px;
                                                                    width: 100%;
                                                                    background-size: cover;
                                                                    background-repeat: no-repeat">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6" data-toggle="modal" data-target="#rate_course">
                                                                <p class="mb-1">{{ $uncom->course->name }}</p>
                                                                <p class="text-muted small mb-1">Last Updated {{ date('M Y',strtotime($uncom->course->updated_at)) }}</p>
                                                                <div class="mb-2">
{{--                                                                    <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>--}}
                                                                    <?php
                                                                    if(is_object($uncom->course->course_rating))
                                                                    {
                                                                        $rating = $uncom->course->course_rating->avg('rate');
                                                                        $rating = is_null($rating) ? 0 : $rating;
                                                                        $ratingImg = 'img/star'.$rating.'.png';
                                                                    } else {
                                                                        $ratingImg = '';
                                                                    }
                                                                    ?>
                                                                    @if($ratingImg != '')
                                                                        <img src="{{ asset($ratingImg) }}"  alt="rating" class="img-fluid mx-2"/>
                                                                    @endif
                                                                </div>
                                                                <p class="font-12">{{ $uncom->course->synopsis }}</p>
                                                            </div>

{{--                                                            <div class="col-lg-3">--}}
{{--                                                                <div class="show_button mt-lg-4">--}}
{{--                                                                    <div class="mb-3">--}}
{{--                                                                        <a href="#" class="btn btn-green font-12 width-150 md-btn-block" type="button">View Certificate</a>--}}
{{--                                                                    </div>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}

                                                        </div>

                                                    </div>
                                                @endif
                                            @endforeach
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
                    <h1 class="modal-title text_primary font-weight-bold text_primary my-4" style="font-weight: 900;" id="rate_course_title">Rate This Course</h1>


                    <div class="stars mr-2">
                        <form action="#">
                            <input class="star star-1" id="star-1" type="radio" name="star"/>
                            <label class="star star-1" for="star-1"></label>

                            <input class="star star-2" id="star-2" type="radio" name="star"/>
                            <label class="star star-2" for="star-2"></label>

                            <input class="star star-3" id="star-3" type="radio" name="star"/>
                            <label class="star star-3" for="star-3"></label>

                            <input class="star star-4" id="star-4" type="radio" name="star"/>
                            <label class="star star-4" for="star-4"></label>

                            <input class="star star-5" id="star-5" type="radio" name="star"/>
                            <label class="star star-5" for="star-5"></label>
                        </form>
                    </div>


                    <div class="px-lg-5 mt-3">
                        <p class="weight-semi-bold mb-0">Level 1 completed, Proceed to Level 2</p>
                    </div>

                    <p class="font-13">Download your report or click view report to view score.</p>

                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <button class="btn btn-green text-uppercase btn-block btn-sm my-3 mt-lg-5 px-4 py-2">Submit</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endsection
