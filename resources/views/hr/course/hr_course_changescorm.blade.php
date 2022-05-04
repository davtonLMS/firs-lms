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
                    <div class="col px-0">
                        <p class="text-grey text-uppercase">
                            <a href="{{ url()->previous() }}" class="font-13">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to create course" /> Back
                            </a>
                        </p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom px-lg-4 px-1">
                        <div class="col">
                            <p class="my-2 text-uppercase text-green">Create Course</p>
                        </div>
                    </div>

                    <div class="row mt-3 px-lg-4 px-1">
                        <div class="col-lg-12 mb-5">
                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="col-lg-6 my-2 border-right">
                                        <div class="px-3 py-2">
                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <input type="text" name="name" placeholder="Enter Course Title" class="form-control" value="{{ $course->name ?? '' }}" />
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-5 my-2">
                                        <div class="px-3 py-2">
                                            <p class="weight-semi-bold">Set Course Parameters</p>

                                            <div class="form-check mt-1">
                                              <label class="form-check-labels weight-semi-bold font-16" for="sendall">
                                                  <input class="form-check-inputs views form-check" type="checkbox" name="staff_enrollment" value="1" id="free">
                                                  Enable Staff Self Enrollment
                                              </label>
                                            </div>

                                            <div class="form-group ">
                                                <label for="file-upload" class="custom-file-upload font-13">
                                                    Browse File (Zip Only)
                                                </label>
                                                <input name="zipfile" class="form-control" type="file" accept=".zip" required="">
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mt-1 text-center">
                                    <div class="form-group col-lg-8 mx-auto">
                                        <div class="px-3 py-2">
                                            <button type="submit" class="font-13 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</button>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
