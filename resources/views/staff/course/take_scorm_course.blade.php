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
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back
                            </a>
                        </p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark font-13">
{{--                            <a href="{{ url('sf/course') }}">--}}
{{--                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Click To Finish Course--}}
{{--                            </a>--}}

                            <a class="btn btn-green"
                               onclick="return confirm('Clicking this button means you have completed this course')"
                               href="{{ url('sf/course/complete/'.$course->slug) }}">
                                <h6 class="my-0 font-weight-light font-14">Click To Finish Course</h6>
                            </a>

                        </p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="row">

                        @if(isset($module_page) && $module_page == true)
                        <div class="col-lg-3 mx-auto">
                            <div id="accordionExample" class="accordion shadow">

                                        <div class="card">
                                                <ul class="list-unstyled px-4 py-2">
                                                    @foreach($modules as $mod)
                                                    <li class="py-2 border-bottom">
                                                        <a href="{{ url('sf/course/playscorm/'.$course->slug.'?m='.$mod->slug) }}" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                            <i class="fa fa-play mr-3"></i>
                                                            <span>{{ $mod->name }}</span>
                                                        </a>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                        </div>

                            </div>
                        </div>
                        @endif

                        <div class="@if(isset($module_page) && $module_page == true) col-md-9 @else col-md-12 @endif">
                            <div class="px-1 mt-3">
{{--                                <div class="" style="float: right">--}}
{{--                                    <a class="btn btn-green"--}}
{{--                                       onclick="return confirm('Clicking this button means you have completed this course')"--}}
{{--                                       href="{{ url('sf/course/complete/'.$course->slug) }}">--}}
{{--                                        <h6 class="my-0 font-weight-light font-14">Click To Finish Course</h6>--}}
{{--                                    </a>--}}
{{--                                </div>--}}
                                <div class="player-wrapper" style="position: relative;">

                                    <a href="#" id="toggle_fullscreen" style="position: absolute;width: 100%;top: 11px;">
                                        <i class="fa fa-expand text-white font-weight-300 " style="position: absolute;top: 0;right: 15px;font-size: 45px;background: rgba(0,0,0,0.7);padding: 10px;"></i>
                                    </a>

                                    <div class="player">
                                        <iframe class="vid-player"  src="{{ $scorm_link }}"  width="100%" height="400" allowfullscreen></iframe>
                                    </div>

                                    <h6 class="mt-4 text-dark">{{ $course_name }} </h6>

                                    <p class="text-muted font-13">{{ $view_count }} views • Uploaded {{ date('M d, Y', strtotime($created_at)) }}</p>
                                    <div class="d-flex flex-column flex-lg-row mt-4">
{{--                                        <div class="col-lg-2">--}}
{{--                                            <img src="{{ asset('hr/img/user.png') }}" class="img-fluid" alt="user name" />--}}
{{--                                        </div>--}}

                                        <div class="col-lg-12">
                                            <div class="form-row">
                                                <div class="form-group col-lg-12 mb-0">
                                                    <div class="form-group">
                                                        <div id="comments-container"></div>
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
            </div>
        </div>
    </div>
@endsection
