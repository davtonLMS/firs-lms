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


        <div class="row mx-md-2 my-5">
            <div class="col-md-12">

                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/course') }}">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-column flex-lg-row mt-4">
                    <div class="col px-0">
                        <p class="text-green text-uppercase">{{ $learning_path->name }} Learning Path</p>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-3">
                        <!-- Tabs nav -->
                        <div class="nav flex-column nav-pills nav-pills-custom" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            @for($i=0; $i < count($levels); $i++)
                                <?php $item = $levels[$i]; ?>
                                <a class="nav-link mb-3 p-3 shadow @if($i==0) {{ 'active' }} @endif" id="v-pills-{{ $item->name }}-tab" data-toggle="pill" href="#v-pills-{{ $item->name }}" role="tab" aria-controls="v-pills-{{ $item->name }}" aria-selected="true">
                                    <span class="font-weight-bold  text-uppercase">{{ $item->slug }}</span>
                                </a>
                            @endfor
                        </div>
                    </div>


                    <div class="col-md-9">
                        <div class="tab-content" id="v-pills-tabContent">
                            @for($i=0; $i < count($levels); $i++)
                                <?php $lp = $levels[$i]; ?>
                                    <div class="tab-pane fade shadow rounded bg-white @if($i==0) {{ 'show active' }} @endif p-3" id="v-pills-{{ $lp->name }}" role="tabpanel" aria-labelledby="v-pills-{{ $lp->name }}-tab">
                                        <div class="single-level">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="weight-semi-bold">{{ $lp->slug }} Courses</span>
                                                <!-- <a href="c_course_stage_list.html" class="btn btn-outline--green font-12">+ Add New Course</a> -->
                                            </div>

                                            @if(is_object($levels[$i]->courses))
                                                @foreach($levels[$i]->courses->whereIn('status_id',$allowedStatusIDs)->get() as $cou)
                                                    @if(is_object($cou->course))
                                                        <a href="{{ url('sf/course/play/'.$cou->course->slug) }}" class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                                        <div class="col-lg-3">
                                                            <div style="background-image: url({{ asset($cou->course->image) }});
                                                                        height: 80px;
                                                                        width: 100%;
                                                                        background-size: cover;
                                                                        background-repeat: no-repeat">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-9">
                                                            <p class="mb-1">{{ $cou->course->name }}</p>
                                                            <p class="text-muted small mb-1">Last Updated {{ date('M Y', strtotime($cou->course->created_at)) }}</p>
                                                            <div class="mb-2">
{{--                                                                <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                                <img src="img/star4.png" alt="rating" class="img-fluid mx-2">--}}
                                                                @if(is_object($cou->course->views))
                                                                    <span class="text-muted small">({{ $cou->course->count() }} views)</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </a>
                                                    @endif
                                                @endforeach
                                            @endif

{{--                                            <a href="staff_path_course_preview.html" class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            <a href="staff_path_course_preview.html"  class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.5.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            <a href="staff_path_course_preview.html" class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            <a href="staff_path_course_preview.html"  class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.5.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            <a href="staff_path_course_preview.html" class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            <a href="staff_path_course_preview.html"  class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">--}}
{{--                                                <div class="col-lg-3">--}}
{{--                                                    <div style="background-image: url(img/course_placeholder.jpg);--}}
{{--                                                                        height: 80px;--}}
{{--                                                                        width: 100%;--}}
{{--                                                                        background-size: cover;--}}
{{--                                                                        background-repeat: no-repeat">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-lg-9">--}}
{{--                                                    <p class="mb-1">Project Management Professional (PMP) </p>--}}
{{--                                                    <p class="text-muted small mb-1">Last Updated April 2019</p>--}}
{{--                                                    <div class="mb-2">--}}
{{--                                                        <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                        <img src="img/star4.5.png" alt="rating" class="img-fluid mx-2">--}}
{{--                                                        <span class="text-muted small">(12048 views)</span>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </a>--}}
{{--                                            --}}
                                        </div>
                                    </div>
                            @endfor
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
