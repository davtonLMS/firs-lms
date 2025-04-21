@extends('layouts.CompanyAdmin')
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
                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-green text-uppercase">Create a Quiz</p>
                        </div>
                    </div>

                    <div class="card--dashboard">
                        <div class="row">
                            <div class="col-md-5 border-right pr-0">
                                <div class="px-3 mt-4">
                                    <p class="font-1 text-uppercase text-green weight-semi-bold">
                                        <a href="{{ url('addquiz/batch/'.$course->id) }}">Click Here for Batch upload
                                            <img src="{{ asset('hr/img/plus.png') }}" class="img-fluid mb-1" alt="click for batch upload" />
                                        </a>
                                    </p>
                                </div>


                                @if(!isset($_GET['qid']))
                                    <div class="form-group px-3 mt-4">
                                        <label>Total Quiz Duration(in seconds)</label>
                                        <input name="duration" type="number" class="form-control rounded-0" id="" placeholder="Enter Quiz Duration (in seconds)">
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-7">
                                <div class="px-1 mt-3 text-enter">
                                    <form action="" method="post" >
                                        @csrf
                                        <div class="d-flex border-bottom mb-3">
                                        <select name="section" class="custom-select select2">
                                            <option>Select Section</option>
                                            @foreach($modules as $mod)
                                                <option value="{{ $mod->id }}">{{ $mod->name }}</option>
                                            @endforeach
                                            <option value="course">Course</option>
                                        </select>
                                    </div>
                                        <p>Question 1</p>
                                        <div id="multi_choice" class="">
                                            <div class="form-row">
                                                <div class="form-group col-lg-7 mb-0">
                                                    <div class="form-group">
                                                        <textarea name="question" class="form-control rounded-0" id="" rows="3"></textarea>
                                                    </div>


                                                    <div class="form-group">
                                                        <input name="option_a" type="text" class="form-control rounded-0" id="" placeholder="Enter Option A">
                                                    </div>

                                                    <div class="form-group">
                                                        <input name="option_b" type="text" class="form-control rounded-0" id="" placeholder="Enter Option B">
                                                    </div>

                                                    <div class="form-group">
                                                        <input name="option_c" type="text" class="form-control rounded-0" id="" placeholder="Enter Option C">
                                                    </div>

                                                    <div class="form-group">
                                                        <input name="option_d" type="text" class="form-control rounded-0" id="" placeholder="Enter Option D">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-3">
                                                    <p class="small mt-1">Select Correct Option</p>
                                                </div>

                                                <div class="form-group col-lg-8">

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="a" name="correct_option" value="option_a" class="custom-control-input">
                                                        <label class="custom-control-label mt-1" for="a">A</label>
                                                    </div>


                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="b" name="correct_option" value="option_b" class="custom-control-input">
                                                        <label class="custom-control-label mt-1" for="b">B</label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="c" name="correct_option" value="option_c" class="custom-control-input">
                                                        <label class="custom-control-label mt-1" for="c">C</label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="d" name="correct_option" value="option_d" class="custom-control-input">
                                                        <label class="custom-control-label mt-1" for="d">D</label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>


                                        <div class="mb-4">
                                            <button class="btn btn-outline--green font-12  px-5 text-uppercase my-2 md-btn-block">Back</button>
                                            <button type="submit" class="btn btn-green font-12 px-4 text-uppercase ml-md-5 md-btn-block">Add Next Question</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection
