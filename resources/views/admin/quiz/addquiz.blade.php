@extends('layouts.Admin')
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
                                        <a href="{{ url('quiz') }}"><img src="{{ asset('admin/img/back_button.png') }}" alt="go back to quiz" /> Back</a>
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex">
                                <div class="col px-0">
                                    <p class="text-green text-uppercase">Create a Quiz</p>
                                </div>

                                <div class="col text-right px-0">
                                    <button class="btn btn-green py-1 font-12 px-4">Publish Quiz</button>
                                </div>
                            </div>

                            <div class="card--dashboard">
                                <div class="row">
                                    <div class="col-md-5 border-right pr-0">
                                        <div class="d-flex border-bottom">
                                            <select class="custom-select select2">
                                                <option>Select Course</option>
                                                <option>Project Management</option>
                                            </select>
                                        </div>
                                        <div class="px-3 text-enter border-bottom">
                                            <p class="my-2 font-13">Created Quiz </p>
                                        </div>


                                        <div class="border-bottom backgrond-muted question_detail">
                                            <div class="px-3 position-relative">
                                                <p class="py-2 mb-0 font-13 weight-semi-bold">Question 1 </p>
                                                <div class="question_info_1">
                                                    <p class="mb-3 font-13 text-muted">No Question asked yet!</p>
                                                    <img src="{{ asset('admin/img/delete.svg') }}" class="position-absolute" style="right: 15px; top: 10px;" />
                                                </div>
                                            </div>

                                            <div class="border-top pt-2 question_info_2">
                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">A                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">B                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">C                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">D                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="border-bottom backgrond-muted question_detail">
                                            <div class="px-3 position-relative">
                                                <p class="py-2 mb-0 font-13 weight-semi-bold">Question 2 </p>
                                                <div class="question_info_1">
                                                    <p class="mb-3 font-13 text-muted">No Question asked yet!</p>
                                                    <img src="{{ asset('admin/img/delete.svg') }}" class="position-absolute" style="right: 15px; top: 10px;" />
                                                </div>
                                            </div>

                                            <div class="border-top pt-2 question_info_2">
                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">A                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">B                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">C                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>

                                                <div class="px-3">
                                                    <p class="font-13 weight-semi-bold mb-2">D                                                 <span class="font-13 text-muted ml-3">No option added yet</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="px-3 mt-4">
                                            <p class="font-1 text-uppercase text-green weight-semi-bold"><a href="multiple_quiz.html">Click Here for Batch upload <img src="img/plus.png" class="img-fluid mb-1" alt="click for batch upload" /></a> </p>
                                        </div>

                                        <div class="form-group px-3 mt-4">
                                            <label>Total Quiz Duration(in seconds)</label>
                                            <input type="number" class="form-control rounded-0" id="" placeholder="Enter Quiz Duration (in seconds)">
                                        </div>

                                    </div>

                                    <div class="col-md-7">
                                        <div class="px-1 mt-3 text-enter">
                                            <div class="d-flex border-bottom mb-3">
                                                <select class="ml-auto custom-select font-13" id="quiz_type" style="border: 0px solid #4F4F4F; background-color: #fff0;">
                                                    <option disabled selected>Select Question Type</option>
                                                    <option value="Multiple_Choice">Multiple Choice Questions</option>
                                                    <option value="Boolean">True or False</option>
                                                </select>
                                            </div>

                                            <p>Question 1</p>

                                            <form>

                                                <div id="multi_choice" class="">
                                                    <div class="form-row">
                                                        <div class="form-group col-lg-7 mb-0">
                                                            <div class="form-group">
                                                                <textarea class="form-control rounded-0" id="" rows="3"></textarea>
                                                            </div>


                                                            <div class="form-group">
                                                                <input type="text" class="form-control rounded-0" id="" placeholder="Enter Option A">
                                                            </div>

                                                            <div class="form-group">
                                                                <input type="text" class="form-control rounded-0" id="" placeholder="Enter Option B">
                                                            </div>

                                                            <div class="form-group">
                                                                <input type="text" class="form-control rounded-0" id="" placeholder="Enter Option C">
                                                            </div>

                                                            <div class="form-group">
                                                                <input type="text" class="form-control rounded-0" id="" placeholder="Enter Option D">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-lg-3">
                                                            <p class="small mt-1">Select Correct Option</p>
                                                        </div>

                                                        <div class="form-group col-lg-8">

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="a" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="a">A</label>
                                                            </div>


                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="b" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="b">B</label>
                                                            </div>

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="c" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="c">C</label>
                                                            </div>

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="d" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="d">D</label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>


                                                <div id="true_false" class="none">
                                                    <div class="form-row">
                                                        <div class="form-group col-lg-7 mb-0">
                                                            <div class="form-group">
                                                                <textarea class="form-control rounded-0" id="" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-lg-3">
                                                            <p class="small mt-1">Select Correct Option</p>
                                                        </div>

                                                        <div class="form-group col-lg-8">

                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="true" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="true">True</label>
                                                            </div>


                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="false" name="correct_option" class="custom-control-input">
                                                                <label class="custom-control-label mt-1" for="false">False</label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="mb-4">
                                                    <button class="btn btn-outline--green font-12  px-5 text-uppercase my-2 md-btn-block">Back</button>
                                                    <button class="btn btn-green font-12 px-4 text-uppercase ml-md-5 md-btn-block">Add Next Question</button>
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

            <!--Notification Modal-->
            <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-left text-green">Notifications</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>

                        <div class="onboarding-content with-radient px-3 pt-3">

                            <div class="row">
                                <div class="col-lg-2">
                                    <img src="img/notify.png" alt="notify" />
                                </div>

                                <div class="col-lg-9">
                                    <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                    <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                    <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                                </div>
                            </div>
                            <hr class="mb-3 mt-0" />
                            <div class="row">
                                <div class="col-lg-2">
                                    <img src="img/notify.png" alt="notify" />
                                </div>

                                <div class="col-lg-9">
                                    <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                                    <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                                    <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
