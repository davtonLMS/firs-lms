@extends('layouts.StaffScormCourse')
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
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/course') }}">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
{{--                    <div class="d-flex border-bottom">--}}
{{--                        <div class="col">--}}
{{--                            <h6 class="text-green my-2 font-weight-light">{{ $course->name }} </h6>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <div class="row">


{{--                        <div class="col-lg-4 mx-auto">--}}

{{--                        </div>--}}

                        <div class="col-md-12">
                            <div class="px-1 mt-3">
                                <div>
                                    <div class="">
{{--                                        <iframe class="vid-player" src="https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"></iframe>--}}
                                        <iframe src="{{ $scorm_link }}"  width="100%" height="400" title="W3Schools Free Online Web Tutorials"></iframe>
                                    </div>

                                    <h6 class="mt-4 text-dark">{{ $course->name }} </h6>

                                    <p class="text-muted font-13">{{ $view_count }} views • Uploaded {{ date('M d, Y', strtotime($course->created_at)) }}</p>
                                    <div class="d-flex flex-column flex-lg-row mt-4">
                                        <div class="col-lg-2">
                                            <img src="{{ asset('hr/img/user.png') }}" class="img-fluid" alt="user name" />
                                        </div>

                                        <div class="col-lg-10">
                                            <div class="form-row">
                                                <div class="form-group col-lg-12 mb-0">
                                                    <div class="form-group">
                                                        <div id="comments-container"></div>
{{--                                                        <input type="text" class="form-control rounded-0 comment_input" id="" placeholder="Add pubilc comment...">--}}
                                                    </div>
                                                </div>
                                            </div>

{{--                                            <div class="mb-4 text-right">--}}
{{--                                                <button class="btn btn-outline--green font-12 my-2 md-btn-block px-5 text-uppercase ">Cancel</button>--}}
{{--                                                <button class="btn btn-green font-12 px-4 text-uppercase ml-lg-3 my-2 md-btn-block">Comment</button>--}}
{{--                                            </div>--}}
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
@endsection
