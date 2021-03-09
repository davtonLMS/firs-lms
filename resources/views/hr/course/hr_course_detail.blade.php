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
{{--                                                    <button class="btn btn-green font-11 py-0 weight-semi-bold rounded-0" type="button">HIGHEST RATED</button>--}}
{{--                                                    <img src="{{ asset('hr/img/star.png') }}"  alt="rating" class="img-fluid mx-2"/>--}}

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
                                                    <span class="text-muted small">({{ $view_count }} views)</span>
                                                </div>
                                                <p class="font-12">{{ $course->synopsis }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="p-4">
                                                <h5>{!! money_price($course->cost) !!}/User</h5>
                                                <p class="text-muted font-14 mb-1">Minimum Order: {{ $course->minimum_order }}</p>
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
                                                    @if($bought_course == false)
                                                        <?php
                                                        $buy_text = "Get Course";
                                                            if(!is_null($course->cost) && ($course->cost > 0))
                                                                {
                                                                    $buy_text = "Pay For Course";
                                                                }

                                                        ?>
                                                        <div class="mb-3">
                                                            <button class="btn btn-green font-12 px-4 btn-block" type="button" data-toggle="modal" data-target="#pay-Modal">{{ $buy_text }}</button>
                                                        </div>
                                                    @endif

                                                    @if(!is_null($course->cost) && ($course->cost > 0))
                                                    <div class="mb-3">
                                                        <button class="btn btn-green font-12 px-4 btn-block" type="button" data-toggle="modal" data-target="#pay-Modal">Pay for Course</button>
                                                    </div>
                                                    @endif
                                                    <div class="mb-2">
                                                        <a href="{{ url('hr/course/preview/'.$course->id) }}" class="btn btn-outline--green font-12 px-3 btn-block" type="button">Watch Preview</a>
                                                    </div>
                                                    <div>
                                                        <p class="mb-2">This course includes: </p>
                                                        <ul class="list-unstyled">
                                                            @if(233==3)
                                                                <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-clock"></i>
                                                                    {{ $course->video_hours ?? '2' }} hours on-demand video</li>
                                                                @if(is_object($course->resource))
                                                                <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-cloud-download-alt"></i>
                                                                    {{ $course->resource->count() }} Downloadable resourse(s)</li>
                                                                @endif
                                                            @endif
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-star"></i> Full-time access</li>
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-tv"></i> Access on Mobile and Desktop</li>
                                                            <li class="d-flex mb-2"><i class="mt-1 mr-2 fa fa-clipboard-check"></i> Assessments</li>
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

            <!-- Pay Modal -->
            <div class="modal fade" id="pay-Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Pay for Course</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                    <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                                </span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="{{ url('hr/course/processpayment/'.$course->id) }}">
                                @csrf

                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input class="form-control w-100" type="number" name="license_count" placeholder="Enter Order Number i.e No. of licence" min="{{ $course->minimum_order }}" title="Minimum number of orders allowed is {{ $course->minimum_order }}" data-toggle="tooltip" data-placement="right" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Pay End -->
@endsection
