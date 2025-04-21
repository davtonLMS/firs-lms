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
                                                                <input name="option_a" type="text" class="form-control rounded-0" value="@if(is_object($option_a)){{ $option_a->value }} @endif">
                                                            </div>

                                                            <div class="form-group">
                                                                <input name="option_b" type="text" class="form-control rounded-0" value="@if(is_object($option_b)){{ $option_b->value }} @endif">
                                                            </div>

                                                            <div class="form-group">
                                                                <input name="option_c" type="text" class="form-control rounded-0" value="@if(is_object($option_c)){{ $option_c->value }} @endif">
                                                            </div>

                                                            <div class="form-group">
                                                                <input name="option_d" type="text" class="form-control rounded-0" value="@if(is_object($option_d)){{ $option_d->value }} @endif">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-lg-3">
                                                            <p class="small mt-1">Select Correct Option</p>
                                                        </div>

                                                        <div class="form-group col-lg-8">

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="a" @if($answer->key == "option_a") checked="checked" @endif name="correct_option" value="option_a" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="a">A</label>
                                                            </div>


                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="b" @if($answer->key == "option_b") checked="checked" @endif name="correct_option" value="option_b" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="b">B</label>
                                                            </div>

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="c" @if($answer->key == "option_c") checked="checked" @endif name="correct_option" value="option_c" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="c">C</label>
                                                            </div>

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="d" @if($answer->key == "option_d") checked="checked" @endif name="correct_option" value="option_d" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="d">D</label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>


                                                <div class="mb-4">
                                                    <button class="btn btn-green font-12 px-4 text-uppercase ml-md-5 md-btn-block w-75 cursor" id="update_question">Update</button>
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

