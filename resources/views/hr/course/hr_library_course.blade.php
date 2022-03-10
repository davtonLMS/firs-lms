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
                        <a href="{{ url('hr/courses') }}" class="text-dark text-uppercase text-grey font-13">
                            <img src="{{ asset('img/back_button.svg') }}" class="img-fluid mr-2" />Back</a>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom bg-success top-rounded px-4">
                        <div class="col">
                            <p class="my-2 text-uppercase text-white">Select Courses to get you started</p>
                        </div>
                    </div>

                    <div class="px-4 py-3">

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

                                                            <?php
                                                            if(is_object($lic->course_rating))
                                                            {
                                                                $rating = $lic->course_rating->avg('rate');
                                                                $rating = is_null($rating) ? 0 : $rating;
                                                                $ratingImg = 'img/star'.$rating.'.png';
                                                            } else {
                                                                $ratingImg = '';
                                                            }
                                                            ?>
                                                            @if($ratingImg != '')
                                                                <img src="{{ asset($ratingImg) }}"  alt="rating" class="img-fluid"/>
                                                            @endif


{{--                                                            <img src="img/star.png"  alt="rating" class="img-fluid"/>--}}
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

                                {{ $library_courses->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
