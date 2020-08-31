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
                            <a href="{{ url('hr/courses') }}" class="font-13">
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
                            <form class="" action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="col-lg-6 my-2 border-right">
                                        <div class="px-3 py-2">
                                            <div class="form-row">
                                                <div class="form-group col-sm-7">
                                                    <select name="category_id" class="custom-select select2 font-14 w-100">
                                                        @foreach($category as $cat)
                                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-sm-5">
                                                    <button id="" class="btn btn-success btn-block font-13" type="button" data-toggle="modal" data-target="#category-modal" style="height: 40px">+ Add New Category</button>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <input type="text" name="name" placeholder="Enter Course Title" class="form-control" value="" />
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <div class="custom-file-container" data-upload-id="myUploader">

                                                        <label class="custom-file-container__custom-file" >
                                                            <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                                            <input type="file" name="image" class="custom-file-container__custom-file__custom-file-input" accept="*">
                                                            <span class="custom-file-container__custom-file__custom-file-control"></span>

                                                            <p class="font-13 text-green" style="position: absolute;top: 220px;">Change Photo </p>
                                                        </label>

                                                        <div class="col--5 custom-file-container__image-preview">
                                                            <label><a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image"><img src="img/close-button.svg" class="img-fluid" style="width: 22px;" /></a></label>
                                                        </div>


                                                    </div>
                                                    <p class="text-blue font-10 mb-0">Maximum size of 1083 x 1083 pixel.</p>
                                                </div>
                                            </div>

                                            <div class="form-row px-1" id="departmentModalItems"></div>

                                            <div class="form-row mt-3">
                                                <div class="form-group col-lg-12">
                                                    <label>Synopsis</label>
                                                    <textarea class="form-control" name="synopsis" placeholder="Enter brief synopsis of course (Max 100 characters)" rows="2"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-row mt-3">
                                                <div class="form-group col-lg-12">
                                                    <label>Description</label>
                                                    <textarea class="form-control tinymce" name="description" placeholder="Add a course description (Max 500 characters)" rows="13"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5 my-2">
                                        <div class="px-3 py-2">
                                            <p class="weight-semi-bold">Set Course Parameters</p>


                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Set Passmark e.g 70" name="" min="50" max="100">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Set Course Retake e.g 3" name="" min="1" max="3">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Set Quiz Attempt e.g 3" name="" min="1" max="3">
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="weight-semi-bold mt-4">Set Course Price Per User</p>
                                                <div class="form-check mt-1">
                                                  <input class="form-check-input view" type="checkbox" value="" id="free">
                                                  <label class="form-check-label" for="sendall">
                                                    Free
                                                  </label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3 col-sm-12 px-0">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">&#x20A6;</span>
                                                </div>
                                                <input type="text" class="form-control cost" aria-label="Amount (to the nearest naira)">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">.00</span>
                                                </div>
                                            </div>

                                            <p class="weight-semi-bold mt-4">Set Minimum Order</p>

                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Set Minimum Order" name="" min="5">
                                                </div>
                                            </div>
                                            <div class="form-check mt-1">
                                              <input class="form-check-input view" type="checkbox" value="" id="free">
                                              <label class="form-check-label weight-semi-bold font-16" for="sendall">
                                                Enable Staff Self Enrollment
                                              </label>
                                            </div>

                                            <p class="weight-semi-bold mt-4">Set Course Features</p>

                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Enetr total length of course videos in hours e.g 22" name="" min="">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <input type="number" class="form-control" placeholder="Enter number of downloadable contents" name="" min="">
                                                </div>
                                            </div>
                                            <div class="form-check mt-1">
                                              <input class="form-check-input view" type="checkbox" value="">
                                              <label class="form-check-label">
                                                Enable Full-time access
                                              </label>
                                            </div>

                                            <div class="form-check mt-1">
                                              <input class="form-check-input view" type="checkbox" value="">
                                              <label class="form-check-label">
                                                Enable Access on mobile and TV
                                              </label>
                                            </div>

                                            <div class="form-check mt-1">
                                              <input class="form-check-input view" type="checkbox" value="">
                                              <label class="form-check-label">
                                                Enable Test
                                              </label>
                                            </div>

                                            <div class="form-check mt-1">
                                              <input class="form-check-input view" type="checkbox" value="">
                                              <label class="form-check-label">
                                                Enable Certificate of completion
                                              </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mt-1 text-center">
                                    <div class="form-group col-lg-8 mx-auto">
                                        <div class="px-3 py-2">
                                            <a href="c_modules.html" class="font-13 w-100 text-white btn btn-green px-5 md-btn-block my-2">Create Course</a>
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

    <!-- Category Modal -->
    <div class="modal fade" id="category-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create New Category(s)</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/course/addcategory') }}" method="post">
                        @csrf
                        <div class="form-row justify-content-center">
                            <div class="form-group col-lg-10">
                                <input id="" type="text" name="category" placeholder="Enter a Category name" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-3 ml-auto mx-0 mt-4">
                                <button type="submit" class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Category Modal End -->




    <!--Notification Modal-->
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-left text-green">Notifications</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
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
