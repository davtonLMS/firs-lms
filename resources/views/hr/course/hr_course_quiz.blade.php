@extends('layouts.Hr')
@section('content')

    <!-- Page Content  -->
    <div id="content">

        <div class="position-relative">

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
                            <p class="text-grey text-uppercase font-13">
                                <a href="{{ url()->previous() }}">
                                    <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back</a>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">

                            <div class="row">

                                <div class="col-lg-12 px-2 my-4">
                                    <span class="text-green text-uppercase">Quizzes</span>
                                </div>

                                <div class="col-lg-3 my-2">
                                    <input type="text" id="searchbox" placeholder="Search Quiz" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                </div>

                                <div class="col-lg-12">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                    <form id="filters-area" class="row justify-content-end">
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="text-right mt-2 mb-4">
                                <a href="{{ url('hr/course/addquiz/'.$course_id) }}" class="btn btn-green font-13 py-1">Add Quiz</a>
                            </div>
                        </div>

                    </div>

                    @if(isset($quiz) && $quiz->count() == 0)
                    <div class="card--dashboard">
                        <div class="px-4 py-5 mt-5 text-center d-nones">
                            <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Quizzes at the moment.</p>
                            <p class="mb-0 font-weight-light font-13">Click “Add Quiz” to create a new quiz.</p>

                            <a href="{{ url('hr/course/addquiz/'.$course_id) }}" class="btn btn-green my-4">Add Quiz</a>
                        </div>
                    </div>
                    @else

                    <div class="card--dashboard p-4">
                        <table id="quiz" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                            <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Course Name</th>
                                <th class="text-dark">No. of Quizes</th>
                                <th class="text-dark">Created On</th>
                                <th class="text-dark">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($quiz as $qui)
                            <tr>
                                <td class="text-dark text-center">#</td>
                                <td class="text-dark">Course Name</td>
                                <td class="text-dark">No. of Quizes</td>
                                <td class="text-dark">Created On</td>
                                <td class="text-dark">
                                    <a href="c_view_quiz.html" class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline">Edit Detail</a>
                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-caret-down"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item font-12 d-lg-none" href="c_view_quiz.html">Edit</a>
                                        <a class="dropdown-item font-12" href="#">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
