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
{{--                        <div class="col text-right px-0">--}}
{{--                            <button class="btn btn-green py-1 font-12 px-4">Publish Quiz</button>--}}
{{--                        </div>--}}
                    </div>

                    <div class="card--dashboard">
                        <div class="row">


                            <div class="col-md-9">
                                <div class="px-1 mt-3 text-enter">
                                    <form action="" method="post" enctype="multipart/form-data" >
                                        @csrf
                                        <div class="form-group d-flex border-bottom mb-3">
                                            <label>Select Section</label>
                                            <select name="section" class="custom-select select2" required="required">
                                                @foreach($modules as $mod)
                                                    <option value="{{ $mod->id }}">{{ $mod->name }}</option>
                                                @endforeach
                                                <option value="course">Course</option>
                                            </select>
                                        </div>
                                        <div class="form-group px-3 mt-4">
                                            <label>Total Quiz Duration(in seconds)</label>
                                            <input name="duration" type="number" class="form-control rounded-0" id="" placeholder="Enter Quiz Duration (in seconds)">
                                        </div>

                                        <div class="card--dashboard">
{{--                                            <div class="d-flex border-bottom">--}}
{{--                                                <div class="col">--}}
{{--                                                    <p class="text-green text-uppercase my-2">Add multiple Quiz questions</p>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
                                            <div class="px-4 py-5 mt-5 text-center">
                                                <img src="{{ asset('admin/img/xls.svg') }}" class="img-fluid mt-5" alt="Upload Multiple quiz" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">
                                                    <a href="{{ asset('template/davton_quiz_template.xlsx') }}" class="text-blue" download>Download</a> and Upload edited xlsx file here to add multiple quiz at once.</p>


                                                <input type="file" name="excel" required="required" >
                                                <button type="submit" class="btn btn-green my-4">Upload</button>


{{--                                                <p class="mb-0 mt-3 font-weight-light text-muted font-13">Download our xlsx document.<a href="" class="text-blue" download>Download</a> </p>--}}
                                            </div>
                                        </div>



{{--                                        <div class="mb-4">--}}
{{--                                            <button class="btn btn-outline--green font-12  px-5 text-uppercase my-2 md-btn-block">Back</button>--}}
{{--                                            <button type="submit" class="btn btn-green font-12 px-4 text-uppercase ml-md-5 md-btn-block">Add Next Question</button>--}}
{{--                                        </div>--}}
                                    </form>
                                </div>
                            </div>
{{--                            <div class="col-md-3 border-right pr-0">--}}
{{--                                <div class="form-group px-3 mt-4">--}}
{{--                                    <label>Total Quiz Duration(in seconds)</label>--}}
{{--                                    <input name="duration" type="number" class="form-control rounded-0" id="" placeholder="Enter Quiz Duration (in seconds)">--}}
{{--                                </div>--}}
{{--                            </div>--}}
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
