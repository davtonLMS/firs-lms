@extends('layouts.Admin')
@section('content')

            <!-- Page Content  -->
            <div id="content">

                <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                    <div class="container-fluid">
                        <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"  >
                            <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                        </button>
                    </div>
                </nav>

                <div class="row mx-md-2 my-5">
                    <div class="col-md-12">

                        <div class="card--dashboard">

                            <section id="tabs" class="project-tab">

                                <nav>
                                    <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                        <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">courses</a>

                                        <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-path-tab" data-toggle="tab" href="#nav-path" role="tab" aria-controls="nav-path" aria-selected="false">LEARNING PATH</a>

                                        <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-cat-tab" data-toggle="tab" href="#nav-cat" role="tab" aria-controls="nav-cat" aria-selected="false">Categories</a>
                                    </div>
                                </nav>
                                <div class="tab-content my-3 px-3" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                        <div class="row">
                                            <div class="col-sm-12">
                                               <div class="row">
                                                    <div class="col-lg-2 my-2">
                                                        <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                                            </div>

                                            <div class="col-lg-2 my-4 text-right ml-auto">
                                                <a href="{{ url('course/add') }}" class="text-white btn btn-green btn-sm font-13 btn-block"> Add New Course </a>
                                            </div>

                                        </div>

                                        @if(isset($courses) && $courses->count() == 0)
                                        <div class="px-4 py-5 mt-5 text-center d-nones">
                                            <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no course added at the moment.</p>
                                            <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>

                                            <a href="{{ url('course/add') }}" class="btn btn-green my-4 md-btn-block font-12">Add Customized Course</a> or
                                            <a href="{{ url('course/library') }}" class="btn btn-outline--green my-4 font-12 md-btn-block">Add Course From Library</a>
                                        </div>
                                        @else

                                        <div class="card--dashboard mt-4 p-3">
                                            <table id="courses" class="data_table table-responsive-lg leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                                <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">S/No</th>
                                                        <th class="text-dark">Title</th>
                                                        <th class="text-dark select-filter">Category</th>
                                                        <th class="text-dark select-filter">Company</th>
                                                        <th class="text-dark select-filter">Type</th>
                                                        <th class="text-dark select-filter">Ratings</th>
                                                        <th class="text-dark">Created On</th>
                                                        <th class="text-dark" style="min-width:100px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($courses as $cou)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $i }}</td>
                                                        <td class="text-dark">{{ $cou->name }}</td>
                                                        <td class="text-dark">{{ $cou->category->name }}</td>
                                                        <td class="text-dark">
                                                            @if(is_object($cou->company))
                                                                {{ $cou->company->name }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark">
                                                            @if(is_object($cou->company))
                                                                {{ 'Custom Course' }}
                                                            @else
                                                                {{ 'Davton Course' }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark">Ratings</td>
                                                        <td class="text-dark">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                                        <td class="text-dark" style="min-width:100px;">
                                                            <a href="{{ url('course/edit/'.$cou->id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline">Edit Detail</a>
                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-caret-down"></i>
                                                            </a>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item font-12" href="{{ url('course/detail/'.$cou->id) }}">Course Preview</a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/report/'.$cou->id) }}">View Report</a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/modules/'.$cou->id) }}">View Modules</a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/quiz/'.$cou->id) }}">View Quizzes</a>
                                                                <a class="dropdown-item font-12" href="view_staff.html {{ url('course/staff/'.$cou->id) }}">View Staff</a>
                                                                <a class="dropdown-item font-12" data-toggle="modal" data-target="#assign_staff">Assign Staff</a>
                                                                <a class="dropdown-item font-12 d-lg-none" href="{{ url('course/edit/'.$cou->id) }}">Edit</a>
                                                                <a class="dropdown-item font-12" href="#">Disable </a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/delete/'.$cou->id) }}">Delete </a>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <?php $i++; ?>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @endif

                                    </div>

                                    <div class="tab-pane fade" id="nav-path" role="tabpanel" aria-labelledby="nav-path-tab">
                                        <div class="row">
                                            <div class="col-sm-12">
                                               <div class="row">
                                                    <div class="col-lg-3 my-2">
                                                        <input type="text" id="searchbox-group" placeholder="Search Learning Path" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                        <form id="filters-group" class="row justify-content-end">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input name="min" class="w-100 form-control font-13 form-border-default" id="min-group" type="text" placeholder="From Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input name="max" class="w-100 form-control font-13 form-border-default" id="max-group" type="text" placeholder="To Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 my-2 text-right dropleft ml-auto">
                                                <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>
                                            </div>

                                        </div>

                                        <div class="px-4 py-5 mt-5 text-center d-none">
                                            <img src="img/sad.png" class="img-fluid mt-5" />
                                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Learning Path added at the moment. </p>
                                            <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>

                                            <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>
                                        </div>


                                        <div class="card--dashboard mt-4 p-3">
                                            <table id="learning_path" class="leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                                <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">#</th>
                                                        <th class="text-dark">Path Title</th>
                                                        <th class="text-dark group-filter">Levels</th>
                                                        <th class="text-dark group-filter">Stages</th>
                                                        <th class="text-dark">Created On</th>
                                                        <th class="text-dark" style="min-width:100px;">ACTION</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="nav-cat" role="tabpanel" aria-labelledby="nav-cat-tab">
                                        <div class="row">
                                            <div class="col-sm-12">
                                               <div class="">
                                                    <div class="col-lg-2 my-2">
                                                        <input type="text" id="searchbox-cat" placeholder="Search Category" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                        <form id="filters-cat" class="row justify-content-end">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input name="min" class="w-100 form-control font-13 form-border-default" id="min-cat" type="text" placeholder="From Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input name="max" class="w-100 form-control font-13 form-border-default" id="max-cat" type="text" placeholder="To Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 my-4 text-right dropleft ml-auto">
                                                <a class="page-top btn px-3 btn-success dropown-toggle font-13 text-white" href="#" data-toggle="modal" data-target="#category-Modal">Create New Category </a>
                                            </div>

                                        </div>

                                        <div class="px-4 py-5 mt-5 text-center d-none">
                                            <img src="img/sad.png" class="img-fluid mt-5" />
                                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Category added at the moment.</p>
                                            <p class="mb-0 font-weight-light font-13">Click “Add New Category” to create new course.</p>

                                            <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#category-Modal">+ Add New Category</button>
                                        </div>


                                        <div class="card--dashboard mt-4 p-3">
                                            <table id="categories" class="leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                                <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">#</th>
                                                        <th class="text-dark">Category Title</th>
                                                        <th class="text-dark">Created On</th>
                                                        <th class="text-dark" style="min-width:100px;">ACTION</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </section>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Learning path Modal -->
            <div class="modal fade" id="path-Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create Learning Path(s)</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form method="get" action="course_stage.html">
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row mb-5">
                                    <div class="form-group col-lg-12">
                                        <input class="form-control w-100" type="number" name="" placeholder="Enter the No. of levels" min="1" max="5" title="Maximum number of levels allowed is 5" data-toggle="tooltip" data-placement="right" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-5">
                                        <button   class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Learning path End -->

            <!-- Edit Course Modal -->
            <div class="modal fade" id="edit-course" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Course</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form method="get" action="course_stage_selected.html">
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" type="text" placeholder="Edit Course Title" class="form-control">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" type="text" placeholder="Edit Course Category" class="form-control">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-5">
                                        <button   class="btn btn-success btn-sm btn-block mt-5">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edit Course End -->

            <!-- Edit Learning path Modal -->
            <div class="modal fade" id="edit-path-Modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Learning Path</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form method="get" action="course_stage_selected.html">
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control">
                                    </div>
                                </div>
                                <input class="form-control w-100" type="number" name="" placeholder="Enter the No. of levels" min="1" max="5" title="Maximum number of stages allowed is 5" data-toggle="tooltip" data-placement="right" required>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-5">
                                        <button   class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Learning path End -->


            <!-- Category Modal -->
            <div class="modal fade" id="category-Modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create New Category</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Enter a Category name" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="button" class="btn font-13 btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Category Modal End -->

            <!--Edit Category Modal -->
            <div class="modal fade" id="edit-category-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Category</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" type="text" placeholder="Enter a Category name" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="button" class="btn font-13 btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Category Modal End -->

            <!-- Assign Staff Modal -->
            <div class="modal fade" id="assign_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <select class="custom-select select2" name="course_name" style="width: 100%; height: 50px !important">
                                            <option  disabled>Select Staff</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="button" class="btn btn-success btn-block mt-5">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Staff Modal End -->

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

