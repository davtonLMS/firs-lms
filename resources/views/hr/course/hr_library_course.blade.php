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


        <div class="row mx-md-2 my-4">
            <div class="col-md-12">
                <div class="d-flex mt-4">
                    <div class="col px-0 mb-4">
                        <a href="c_courses.html" class="text-dark text-uppercase text-grey font-13"><img src="img/back_button.svg" class="img-fluid mr-2" />Back</a>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom bg-success top-rounded px-4">
                        <div class="col">
                            <p class="my-2 text-uppercase text-white">Select Courses to get you started</p>
                        </div>
                    </div>

                    <div class="px-4 py-3">
{{--                        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">--}}
{{--                            <li class="nav-item">--}}
{{--                                <a class="nav-link active course-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Most popular</a>--}}
{{--                            </li>--}}

{{--                            <li class="nav-item">--}}
{{--                                <a class="nav-link course-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Trending</a>--}}
{{--                            </li>--}}
{{--                        </ul>--}}
                        <div class="tab-content mb-5" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="row">
                                    @foreach($library_courses as $lic)
                                    <div class="col-lg-3 my-2">
                                        <a href="{{ url('hr/course/detail/'.$lic->id) }}">
                                            <div class="course_detail_right">
                                                <div class="course_detail_img" style="background-image: url({{ asset($lic->image) }});">
                                                </div>

                                                <div class="px-3 my-2">
                                                    <div class="text-dark">
                                                        {{ $lic->name }}
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0">
                                                            <img src="img/star.png"  alt="rating" class="img-fluid"/>
                                                        </p>
                                                    </div>

{{--                                                    <p class="small mb-4">Kirill Eremenko</p>--}}
                                                    <h5 class="mb-4 text-right text-primary">{!! money_price($lic->cost) !!}/User</h5>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach

                                </div>
                            </div>


                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">

                                <div class="row">
                                    <div class="col-lg-3 my-2">
                                        <a href="c_course_detail.html">
                                            <div class="course_detail_right">
                                                <div class="course_detail_img" style="background-image: url(img/course_placeholder.jpg);">
                                                </div>

                                                <div class="px-3 my-2">
                                                    <div class="text-dark">
                                                        Project Management Professional (PMP)
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0"> <img src="img/star.png"  alt="rating" class="img-fluid"/>  </p>
                                                    </div>

                                                    <p class="small mb-4">Kirill Eremenko</p>
                                                    <h5 class="mb-4 text-right text-primary">₦100,400/User</h5>
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 my-2">
                                        <a href="c_course_detail.html">
                                            <div class="course_detail_right">
                                                <div class="course_detail_img" style="background-image: url(img/course_placeholder.jpg);">
                                                </div>

                                                <div class="px-3 my-2">
                                                    <div class="text-dark">
                                                        Project Management Professional (PMP)
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0"> <img src="img/star.png"  alt="rating" class="img-fluid"/>  </p>
                                                    </div>

                                                    <p class="small mb-4">Kirill Eremenko</p>
                                                    <h5 class="mb-4 text-right text-primary">₦100,400/User</h5>
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 my-2">
                                        <a href="c_course_detail.html">
                                            <div class="course_detail_right">
                                                <div class="course_detail_img" style="background-image: url(img/course_placeholder.jpg);">
                                                </div>

                                                <div class="px-3 my-2">
                                                    <div class="text-dark">
                                                        Project Management Professional (PMP)
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0"> <img src="img/star.png"  alt="rating" class="img-fluid"/>  </p>
                                                    </div>

                                                    <p class="small mb-4">Kirill Eremenko</p>
                                                    <h5 class="mb-4 text-right text-primary">₦100,400/User</h5>
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 my-2">
                                        <a href="c_course_detail.html">
                                            <div class="course_detail_right">
                                                <div class="course_detail_img" style="background-image: url(img/course_placeholder.jpg);">
                                                </div>

                                                <div class="px-3 my-2">
                                                    <div class="text-dark">
                                                        Project Management Professional (PMP)
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0"> <img src="img/star.png"  alt="rating" class="img-fluid"/>  </p>
                                                    </div>

                                                    <p class="small mb-4">Kirill Eremenko</p>
                                                    <h5 class="mb-4 text-right text-primary">₦100,400/User</h5>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h6 class="mt-5">Featured Course</h6>
                        <div class="d-flex flex-column flex-lg-row my-3" style="border: 0.956126px solid rgba(209, 209, 209, 0.33);
                                                                                        box-shadow: -2px 2px 2px rgba(0, 0, 0, 0.25);
                                                                                        border-radius: 3px;">
                            <div class="col-lg-4 px-0">
                                <div style="background-image: url(img/course_placeholder.jpg);
                                                    height: 200px;
                                                    width: 100%;
                                                    background-size: cover;
                                                    background-repeat: no-repeat">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <p class="my-1">Project Management Professional (PMP) </p>
                                <p class="text-muted small mb-1">Last Updated April 2019</p>
                                <div class="mb-2">
                                    <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>
                                    <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>
                                    <span class="text-muted small"> </span>
                                </div>
                                <p class="font-12">Understand your audience, envision a creative solution.</p>

                                <div class="mb-3">
                                    <a href="c_course_detail.html" class="btn btn-green font-12 px-4 md-btn-block my-2">Add Course</a>
                                    <a href="course_preview.html"  class="btn btn-outline--green font-12 px-3 ml-md-5 md-btn-block my-2">Watch Preview</a>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <h5 class="mb-4 mt-1">₦100,400/User</h5>
                            </div>

                        </div>
                    </div>

                    <div class="w-100 text-center">
                        <a href="course_list.html" class="btn btn-green font-12 px-4 md-btn-block my-2">View All Courses</a>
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
