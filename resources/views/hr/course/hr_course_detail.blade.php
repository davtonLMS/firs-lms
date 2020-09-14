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
                                <a href="{{ url('hr/courses') }}" class="text-grey" class="font-13">
                                    <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back
                                </a>
                            </div>
                        </div>

                        <div class="card--dashboard">
                            <div>
                                <div style="background: rgba(196, 196, 196, 0.14);">
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <div class="p-4">
                                                <h5>{{ $course->name }}</h5>
                                                <p class="text-muted small mb-1">Last Updated {{ date('F Y', strtotime($course->updated_at)) }}</p>
                                                <div class="mb-2">
                                                    <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                                    <img src="{{ asset('hr/img/star.png') }}"  alt="rating" class="img-fluid mx-2"/>
                                                    <span class="text-muted small">(12048 views)</span>
                                                </div>
                                                <p class="font-12">{{ $course->synopsis }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4">

                                    <div class="row">
                                        <div class="col-lg-8">
                                            <h6 class="mt-3">Description </h6>
                                            {!! $course->description !!}
                                        </div>
                                        <div class="col-lg-4 d-none d-md-block mt-2">

                                            <div class="course_detail_right">

                                                <div class="course_detail_img" style="background-image: url({{ asset($course->image) }});">
                                                </div>

                                                <div class="px-4 my-4">
                                                    @if(!is_null($course->cost) && ($course->cost > 0))
                                                    <div class="mb-3">
                                                        <button class="btn btn-green font-12 px-4 btn-block" type="button">Pay for Course</button>
                                                    </div>
                                                    @endif
                                                    <div class="mb-2">
                                                        <a href="{{ url('hr/course/preview/'.$course->id) }}" class="btn btn-outline--green font-12 px-3 btn-block" type="button">Watch Preview</a>
                                                    </div>
                                                    <div>
                                                        <p class="mb-2">This course includes: </p>
                                                        <ul class="list-unstyled">
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-clock"></i>
                                                                {{ $course->video_hours }} hours on-demand video</li>
{{--                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-book"></i> 63 Articles</li>--}}

                                                            @if(is_object($course->resource))
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-cloud-download-alt"></i>
                                                                {{ $course->resource->count() }} Downloadable resourses</li>
                                                            @endif
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-star"></i> Full-time access</li>
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-tv"></i> Access on Mobile and Desktop</li>
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-clipboard-check"></i> Assignments</li>
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-user-graduate"></i> Certificate of completion</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                    </div>
                                </div>

                            </div>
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
@endsection
