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
                                            <img src="{{ url('admin/img/back_button.png') }}" alt="go back to create course" /> Back</a>
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="col px-0">
                                    <p class="text-green text-uppercases">Edit Question</p>
                                </div>
                            </div>

                            <div class="card--dashboard">
                                <div class="row">


                                    <div class="col-md-7">
                                        <div class="px-1 mt-3 text-enter">

                                            <form action="" method="post" >
                                                @csrf

                                                <div id="multi_choice" class="">
                                                    <div class="form-row">
                                                        <div class="form-group col-lg-7 mb-0">
                                                            <div class="form-group">
                                                                <textarea name="question" class="form-control rounded-0" id="" rows="3">{{ $question->question }}</textarea>
                                                            </div>


                                                            <div class="form-group">
                                                                <input name="option_a" type="text" class="form-control rounded-0" value="{{ $option[0]-> }}">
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


{{--                                                <div id="true_false" class="none">--}}
{{--                                                    <div class="form-row">--}}
{{--                                                        <div class="form-group col-lg-12 mb-0">--}}
{{--                                                            <div class="form-group">--}}
{{--                                                                <textarea class="form-control rounded-0" id="" rows="3"></textarea>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                    <div class="form-row">--}}
{{--                                                        <div class="form-group col-lg-3">--}}
{{--                                                            <p class="small mt-1">Select Correct Option</p>--}}
{{--                                                        </div>--}}

{{--                                                        <div class="form-group col-lg-8">--}}

{{--                                                            <div class="custom-control custom-radio custom-control-inline">--}}
{{--                                                                <input type="radio" id="true" name="correct_option" class="custom-control-input">--}}
{{--                                                                <label class="custom-control-label mt-1" for="true">True</label>--}}
{{--                                                            </div>--}}


{{--                                                            <div class="custom-control custom-radio custom-control-inline">--}}
{{--                                                                <input type="radio" id="false" name="correct_option" class="custom-control-input">--}}
{{--                                                                <label class="custom-control-label mt-1" for="false">False</label>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}

{{--                                                    </div>--}}

{{--                                                </div>--}}

                                                <div class="mb-4">
                                                    <button class="btn btn-green font-12 px-4 text-uppercase ml-md-5 md-btn-block w-75 cursor" id="update_question">Save</button>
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

