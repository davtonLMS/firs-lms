@extends('layouts.Staff')
@section('content')
    <div id="content" class="mt-md-4">

        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <div class="row mx-md-2 my-4">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-lg-0 my-4">
                        <a href="{{ url('sf/course') }}" class="text-dark text-uppercase text-grey font-13">
                            <img src="{{ asset('hr/img/back_button.svg') }}" class="img-fluid mr-2" />Back
                        </a>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom bg-success top-rounded px-lg-3">
                        <div class="col">
                            <p class="my-2 text-uppercase text-white">Content Library</p>
                        </div>
                    </div>

                    <div class="px-lg-3 py-3 d-flex flex-column flex-lg-row">
                        <div class="col">
                            <h5 class="mt-1 mb-lg-0 my-2">All Courses</h5>
                        </div>

                        <div class="col-lg-4 text-right my-2">
                            <form action="" >
                                <input type="text" name="s" placeholder="Search Courses" class="form-control typeahead" />
                            </form>
                        </div>

                        <div class="col-lg-3 my-2">
                            <select class="custom-select custom-select-sm select2 dynamic_select">
                                <option disabled selected>Filter Courses Here..</option>
                                <option value="{{ url('/sf/course/library') }}">All Courses</option>
                                <option value="{{ url('/sf/course/library?ctype=request') }}">Request A Course</option>
                                <option value="{{ url('/sf/course/library?ctype=self') }}">Self Enrolled Course</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3 px-lg-4">
                        <div class="col-lg-12 mb-5">

                            @for($i=0; $i<count($courses); $i++)
                                <?php $cou = $courses[$i]->course; ?>
                            <div class="d-flex flex-column flex-lg-row border-bottom py-3 my-3 course_info">
                                <div class="col-lg-3">
                                    <div style="background-image: url({{ asset($cou->image) }});
                                                        height: 150px;
                                                        width: 100%;
                                                        background-size: cover;
                                                        background-repeat: no-repeat">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <p class="mb-1">{{ $cou->name }}</p>
                                    <p class="text-muted small mb-1">Last Updated {{ date('M Y', strtotime($cou->updated_at)) }}</p>
                                    <div class="mb-2">
                                        <?php
                                        if(is_object($cou->course_rating))
                                        {
                                            $rating = $cou->course_rating->avg('rate');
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


                                    <p class="font-12">{{ $cou->synopsis }}</p>
                                </div>

                                <div class="col-lg-3">

                                    <div class="show_button mt-4 mx-lg-3">
                                        <div class="mb-3">
                                            @if(!in_array($cou->id, $course_pool))
                                                {{--check if course is self-enrolled or not--}}
                                                    @if($cou->staff_enrollment == 1)
                                                        <a href="{{ url('sf/course/enroll/'.$cou->id) }}"
                                                           onclick="return confirm('This course will be enrolled for you, do you like to continue?')"
                                                           class="btn btn-green font-12 px-4 btn-block">
                                                            Enroll
                                                        </a>
                                                    @else
                                                        <a href="{{ url('sf/course/request/'.$cou->id) }}"
                                                           onclick="return confirm('Are you sure?')"
                                                           class="btn btn-green font-12 px-4 btn-block">
                                                            Request This Course
                                                        </a>
                                                    @endif
                                            @endif
                                        </div>
                                        <div class="mb-2">
                                            <a href="{{ url('sf/course/detail/'.$cou->slug) }}" class="btn btn-outline--green font-12 px-4 btn-block" >View Course Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>




                    <nav aria-label="..." class="px-4">
                        {{ $courses->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection
