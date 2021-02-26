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
                <div class="d-flex">
                    <div class="col px-0 my-3">
                        <a href="{{ url('sf/course') }}" class="text-grey font-13">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>     </div>
                </div>


                <div class="card--dashboard">
                    <div>
                        <div style="background: rgba(196, 196, 196, 0.14);">
                            <div class="row">
                                <div class="col-lg-9">
                                    <div class="p-4">
                                        <h5>{{ $course->name }} </h5>
                                        <p class="text-muted small mb-1">Last Updated {{ date('M Y', strtotime($course->updated_at)) }}</p>

                                        <div class="mb-2">

                                            <?php
                                            if(is_object($course->course_rating))
                                            {
                                                $rating = $course->course_rating->avg('rate');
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

                                        <p class="font-12">{{ $course->synopsis }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-4">

                            <div class="row">
                                <div class="col-lg-3 position-absolute d-none d-md-block" style="right: 30px; top: 15vh">

                                    <div class="course_detail_right">

                                        <div class="course_detail_img" style="background-image: url({{ asset($course->image) }});">
                                        </div>

                                        <div class="px-4 my-4">
{{--                                            <div class="mb-3">--}}
{{--                                                <button class="btn btn-green font-12 px-4 btn-block" type="button">Request This Course</button>--}}
{{--                                            </div>--}}
                                            <div class="mb-2">
                                                <button class="btn btn-outline--green font-12 px-3 btn-block" type="button">{{ $course->name }}</button>
                                            </div>

{{--                                            <ul class="font-13 px-2">--}}
{{--                                                <li class="my-2">Professional Education</li>--}}
{{--                                                <li class="my-2">Professional Education</li>--}}
{{--                                                <li class="my-2">Professional Education</li>--}}
{{--                                                <li class="my-2">Professional Education</li>--}}
{{--                                                <li class="my-2">Professional Education</li>--}}
{{--                                            </ul>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-9">
                                    <h6 class="mt-3">Description </h6>
                                    {!! $course->description !!}


{{--                                    <div class="mb-3 d-lg-none">--}}
{{--                                        <button class="btn btn-green font-12 px-4 btn-block" type="button">Request This Course</button>--}}
{{--                                    </div>--}}
                                    <div class="mb-2 d-lg-none">
                                        <button class="btn btn-outline--green font-12 px-3 btn-block" type="button">Watch Preview</button>
                                    </div>
                                </div>
                            </div>


{{--                            <div class="-3">--}}
{{--                                <h6 mt-3>Featured Course</h6>--}}
{{--                            </div>--}}
{{--                            <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                <div class="col-lg-3 px-0">--}}
{{--                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                        height: 150px;--}}
{{--                                                        width: 100%;--}}
{{--                                                        background-size: cover;--}}
{{--                                                        background-repeat: no-repeat">--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="col-lg-6 px-0 px-lg-3">--}}
{{--                                    <p class="mb-1 mt-2">Project Management Professional (PMP) </p>--}}
{{--                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                    <div class="mb-2">--}}
{{--                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                        <img src="img/star.png"  alt="rating" class="img-fluid mx-2"/>--}}
{{--                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                    </div>--}}
{{--                                    <p class="font-12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>--}}
{{--                                </div>--}}

{{--                                <div class="col-lg-3 px-0 px-lg-3">--}}
{{--                                    <h5 class="mb-4">₦100,400</h5>--}}

{{--                                    <div class="show_button">--}}
{{--                                        <div class="mb-3">--}}
{{--                                            <button class="btn btn-green font-12 px-4" type="button">Add Course</button>--}}
{{--                                        </div>--}}
{{--                                        <div class="mb-2">--}}
{{--                                            <button class="btn btn-outline--green font-12 px-3" type="button">Watch Preview</button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
