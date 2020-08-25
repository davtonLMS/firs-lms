@extends('layouts.Admin')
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
                            <div class="col px-0">
                                <p class="text-grey text-uppercase">
                                    <a href="{{ url('course/add') }}" class="font-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back to create course" /> Back</a></p>
                            </div>
                        </div>

                        <div class="card--dashboard">
                            <div class="d-flex border-bottom">
                                <div class="col">
                                    <p class="my-2 text-uppercase text-green">Add Course contents for {{ $course->name }} </p>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-lg-12 mb-5">
                                    <form class="">
                                        <div class="form-row">
                                            <div class="col-lg-5 my-2 border-right pr-0">
                                                <div class="px-3 py-2">
                                                    <p class="mb-1">Selected Course Topics</p>
                                                </div>

                                                <div class="border-bottom-2 course_form py-2 none">
                                                    <div class="px-3 position-relative">
                                                        <input type="text" class="form-control my-2" placeholder="Principles of Business  Management" />
                                                    </div>

                                                    <div class="py-2 px-3">
                                                        <div class="row">
                                                            <div class="text-cente col-lg-8">
                                                                <button type="button" class="btn btn-green btn-sm px-4">Save</button>
                                                                <button class="btn btn-outline--green btn-sm px-3 ml-4 close_course_form" type="button">Discard</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @foreach($topics as $top)
                                                <div class="border-bottom-2 course_content py-2 cursor">
                                                    <div class="px-3 position-relative">
                                                        <h6 class="py-2 mb-0 font-3 weight-semi-bold">{{ $top->name }}</h6>
                                                        <div class="d-nne">
                                                            <img src="{{ asset('admin/img/delete.svg') }}" class="position-absolute" style="right: 65px; top: 0px;" />
                                                            <img src="{{ asset('admin/img/edit.svg') }}" class="position-absolute edit_course" style="right: 15px; top: 2px;" />
                                                        </div>
                                                    </div>

                                                    <div class="pt-2 px-3 course_videos">
                                                        <div class="row">
                                                            @if(is_object($top->assets))
                                                                @foreach($top->assets as $item)
                                                                    <div class="text-center col-lg-4">
                                                                        <a href="#">
                                                                            <div class="position-relative">
                                                                                <img src="{{ asset('admin/img/video_preview.jpg') }}" alt="course title" class="img-fluid" />
                                                                                <img src="{{ asset('admin/img/play.png') }}" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />
                                                                            </div>
                                                                        </a>
                                                                        <p class="font-13 mb-0 text-green"><a href="course_preview.html {{ url('course/preview/'.$course->id) }}">Preview</a></p>
                                                                        <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>

                                                                    </div>
                                                                @endforeach
                                                            @endif
{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="{{ asset('admin/img/video_preview.jpg') }}" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="{{ asset('admin/img/play.png') }}" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html {{ url('course/preview/'.$course->id) }}">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
{{--                                                <div class="border-bottom-2 course_content py-2 cursor">--}}
{{--                                                    <div class="px-3 position-relative">--}}
{{--                                                        <h6 class="py-2 mb-0 font-3 weight-semi-bold">Principles of Business  Management</h6>--}}
{{--                                                        <div class="d-nne">--}}
{{--                                                            <img src="img/delete.svg" class="position-absolute" style="right: 65px; top: 0px;" />--}}
{{--                                                            <img src="img/edit.svg" class="position-absolute edit_course" style="right: 15px; top: 2px;" />--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="pt-2 px-3 course_videos">--}}
{{--                                                        <div class="row">--}}
{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                            <div class="text-center col-lg-4">--}}
{{--                                                                <a href="#">--}}
{{--                                                                    <div class="position-relative">--}}
{{--                                                                        <img src="img/video_preview.jpg" alt="course title" class="img-fluid" />--}}
{{--                                                                        <img src="img/play.png" alt="course title" class="position-absolute" style="bottom: 30px;left: 50px;" />--}}
{{--                                                                    </div>--}}
{{--                                                                </a>--}}
{{--                                                                <p class="font-13 mb-0 text-green"><a href="course_preview.html">Preview</a></p>--}}
{{--                                                                <p class="font-13 text-danger mb-2"><a href="#">Delete</a></p>--}}

{{--                                                            </div>--}}

{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

                                                <div class="px-3 py-2 text-center mt-4">
                                                    <button type="button" class="btn btn-outline-success py-1" data-toggle="modal" data-target="#topic-modal">+ Add New Topic</button>
                                                </div>
                                            </div>


                                            <div class="col-lg-6 my-2">
                                                <div class="px-3 py-2">
                                                    <h4 class="weight-semi-bold text-center">Principles of Business  Management</h4>


                                                    <div class="form-group row mt-4">
                                                        <div class="col-sm-7 text-center mx-auto">
                                                            <select class="custom-select select2 custom-select-sm c-type">
                                                                <option>Select content type</option>
                                                                <option value="text">Text</option>
                                                                <option value="video">Video</option>
                                                                <option value="scorm">SCORM</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="d-text" style="display: none;">

                                                        <div class="form-group row mt-4">
                                                            <div class="col-lg-4 mx-auto col-4 my-2 upload-btn-wrapper">
                                                                <button type="button" class="btn btn-green btn-upload btn-block font-13">Browse File</button>
                                                                <input type="file" name="company_profile">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row mt-4">
                                                            <div class="col-sm-4 mx-auto text-center">
                                                                <button type="button" class="btn btn-green py-1">Add Text</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="d-scorm" style="display: none;">

                                                        <div class="form-group row mt-4">
                                                            <div class="col-lg-4 mx-auto col-4 my-2 upload-btn-wrapper">
                                                                <button type="button" class="btn btn-green btn-upload btn-block font-13">Browse File</button>
                                                                <input type="file" name="company_profile">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row mt-4">
                                                            <div class="col-sm-6 mx-auto text-center">
                                                                <button type="button" class="btn btn-green py-1 font-14">Add SCORM Content</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="d-video" style="display: none;">

                                                        <div class="form-group row mt-4">
                                                            <div class="col-sm-10 mx-auto">
                                                                <input type="url" class="form-control" placeholder="i.e https://www.youtube.com/watch?v=tKoeT4fbJc4e" />
                                                            </div>
                                                        </div>

                                                        <div class="form-group row mt-4">
                                                            <div class="col-sm-4 mx-auto text-center">
                                                                <button type="button" class="btn btn-green py-1">Add Video</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <div class="form-row mt-1 text-center">
                                <div class="form-group col-lg-6 mx-auto">
                                    <div class="px-3 py-2">
                                        <a href="#" class="font-14 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- topic Modal -->
            <div class="modal fade" id="topic-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create New Topic</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="" method="post">
                                @csrf
                                <div class="form-row justify-content-center">
                                    <div class="form-group col-lg-10">
                                        <input id="topic" name="topic" type="text" placeholder="Enter a Topic" class="form-control">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-4">
                                        <button type="submit" class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- topic Modal End -->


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

<div id="holder"></div>
@endsection

