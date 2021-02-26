@extends('layouts.StaffQuizCourse')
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
                        <p class="text-green text-uppercase">Take Quiz</p>
                    </div>
                </div>

                <div class="card--dashboard profile-height-default">

                    <div class="row mt-3 px-4 pb-5 position-relative test">
                        <div id="quiz-time-left" class="font-18" style="position: absolute;right: 40px;top: 20px; "></div>
                        <div id='container' class="px-5">
                            <br/>
                            <div id='quiz'></div>
                            <div class='button cursor btn btn-outline--green font-12 px-5 text-uppercase my-2 mr-3' id='prev'>Prev</div>
                            <div class='button cursor btn btn-green font-12 px-4 text-uppercase my-2' id='next'>Next</div>
                        </div>

                        <img src="{{ asset('staff/img/quiz_time.png') }}" class="position-absolute d-none d-lg-block" style="right:40px; width: 400px; top: 0;" />
                    </div>


                    <div class="row mt-3 px-4 pb-5 text-center result">

                        <div class="col-lg-12 my-3 quiz-submitted" style="display: none;">
                            <img src="{{ asset('staff/img/quiz_success.png') }}" alt="quiz completed" class="img-fluid mt-5 mb-4" />
                            <h4>Quiz completed, There you go! </h4>
                        </div>

                        <div class="col-lg-12 my-3 quiz-ended mx-auto" style="display: none;">
                            <img src="https://images.vexels.com/media/users/3/132347/isolated/preview/be0aa6f53b4ac58a4a3612d6dc7a7854-stopwatch-timer-icon-by-vexels.png" width="150" alt="quiz completed" class="img-fluid mt-5 mb-4" />
                            <h4>Quiz Ended, Unfortunately you ran out of time! </h4>
                        </div>

                        <div class="text-center mx-auto">
                            <p class="result-show"></p>
                            <a href="#" id="retake" class="btn btn-dark mx-2 py-1 font-14 px-4"><i class="fa fa-redo mr-2"></i>Retake Quiz</a>
                            <a href="{{ url($url) }}" class="btn btn-green mx-2 py-1 font-14 px-4"><i class="fa fa-file-alt mr-2"></i> Back To Course</a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
