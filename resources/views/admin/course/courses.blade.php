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
                                                        <form id="filters-areas" class="row justify-content-end">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <select class=" mr-2 custom-select my-2 font-12 dynamic_select" >
                                                                    <option disabled selected>Filter Company</option>
                                                                    @foreach($all_companies as $comp)
                                                                    <option value="?comp={{$comp->id}}">{{$comp->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <select class=" mr-2 custom-select my-2 font-12 dynamic_select" >
                                                                    <option disabled selected>Filter Category</option>
                                                                    <option value="?cat=davton">Davton Course</option>
                                                                    <option value="?cat=custom">Custom Course</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input required name="sd" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input required name="ed" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Filter Date</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

{{--                                            <div class="col-lg-2 my-4 text-right ml-auto">--}}
{{--                                                <a href="{{ url('course/add') }}" class="text-white btn btn-green btn-sm font-13 btn-block"> Add New Course </a>--}}
{{--                                            </div>--}}


                                            <div class="col-lg-2 my-4 text-right ml-auto dropleft">
                                                <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block"   id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Add New Course </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a href="{{ url('course/add') }}" class="btn dropdown-item font-12" >Add Regular Course</a>
                                                    <hr class="p-0 m-0">
                                                    <a href="{{ url('course/addscorm') }}" class="btn dropdown-item font-12" >Add SCORM Course</a>
                                                </div>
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

                                                <a onclick="return confirm('Are you sure?')" href="{{ url('export/courses') }}" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                                <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">S/No</th>
                                                        <th class="text-dark">Title</th>
                                                        <th class="text-dark select-filter">Category</th>
                                                        <th class="text-dark select-filter">Company</th>
                                                        <th class="text-dark select-filter">Type</th>
                                                        <th class="text-dark select-filter">Rating</th>
                                                        <th class="text-dark">Created</th>
                                                        <th class="text-dark" style="min-width:100px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($courses as $cou)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $i }}</td>
                                                        <td class="text-dark">{{ $cou->name }}</td>
                                                        <td class="text-dark">
                                                            @if(is_object($cou->category))
                                                                {{ $cou->category->name }}
                                                            @endif
                                                        </td>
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
                                                        <td class="text-dark">
                                                            <?php
                                                            if(is_object($cou->course_rating))
                                                                {
                                                                    $rating = $cou->course_rating->avg('rate');
                                                                    $rating = is_null($rating) ? 0 : $rating;
                                                                    echo $rating;
                                                                } else {
                                                                echo 0;
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-dark">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                                        <td class="text-dark" style="min-width:100px;">


                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Options <i class="fa fa-caret-down"></i>
                                                            </a>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                @if(is_object($cou->company))
                                                                    <a class="dropdown-item font-12" href="{{ url('course/detail/'.$cou->id) }}"> Preview</a>
                                                                @else
                                                                    <a href="{{ url('course/edit/'.$cou->id) }}" class="dropdown-item font-12">Edit Detail</a>
                                                                @endif

                                                                <a class="dropdown-item font-12" href="{{ url('course/detail/'.$cou->id) }}">Course Preview</a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/report/'.$cou->id) }}">View Report</a>
                                                                @if(is_object($cou->type))
                                                                    @if($cou->type->slug == 'non-scorm')
                                                                <a class="dropdown-item font-12" href="{{ url('course/modules/'.$cou->id) }}">View Modules</a>
                                                                <a class="dropdown-item font-12" href="{{ url('course/quiz/'.$cou->id) }}">View Quizzes</a>
                                                                    @endif
                                                                @endif
                                                                <a class="dropdown-item font-12" href="{{ url('course/staff/'.$cou->id) }}">Manage Staff</a>
                                                                <a class="dropdown-item font-12 d-lg-none" href="{{ url('course/edit/'.$cou->id) }}">Edit</a>
                                                                <a class="dropdown-item font-12" href="{{ url('delete/course/'.$cou->id) }}">Delete </a>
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
                                                                <input required name="sd" class="datepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input required name="ed" class="datepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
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

                                        @if(isset($learning_paths) && $learning_paths->count() == 0)
                                            <div class="px-4 py-5 mt-5 text-center d-nones">
                                                <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Learning Path added at the moment.</p>
                                                <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>

                                                <button   class="btn btn-outline--green my-2 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>
                                            </div>
                                        @else
                                            <table id="learning_path" class="data_table leaders dataTables_wrapper table table-striped" style="width:100%">

                                                <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                <thead class="border-top--0">
                                                <tr>
                                                    <th class="text-dark text-center">#</th>
                                                    <th class="text-dark">Path Title</th>
                                                    <th class="text-dark group-filter">Level</th>
                                                    <th class="text-dark">Created On</th>
                                                    <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($learning_paths as $lea)
                                                    <tr>
                                                        <td class="">{{ $m }}</td>
                                                        <td class="text-">{{ $lea->name }}</td>
                                                        <td class="text-">{{ $lea->level }}</td>
                                                        <td class="text-">{{ date('Y-m-d', strtotime($lea->created_at)) }}</td>
                                                        <td class="text-" style="min-width: 100px">
                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Options <i class="fa fa-caret-down"></i>
                                                            </a>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item font-12 adminEditPath" data-name="{{ $lea->name }}" data-id="{{ $lea->id }}" data-level="{{ $lea->level }}">Edit</a>
                                                                <a class="dropdown-item font-12" href="{{ url('learningpath/levels/'.$lea->id) }}">Manage Levels</a>
                                                                <a class="dropdown-item font-12" href="{{ url('learningpath/staff/'.$lea->id) }}">Assign Staff</a>
                                                                <a class="dropdown-item font-12" onclick="return confirm('are you sure?')" href="{{ url('delete/learning_path/'.$lea->id) }}">Delete</a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php $m++; ?>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @endif


                                        <div class="card--dashboard mt-4 p-3"></div>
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
                                                                <input required name="sd" class="datepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                                <input required name="ed" class="datepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="To Date:">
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


                                        @if(isset($categories) && $categories->count() == 0)
                                            <div class="px-4 py-5 mt-5 text-center d-nones">
                                                <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Category added at the moment.</p>
                                                <p class="mb-0 font-weight-light font-13">Click “Add New Category” to create new course.</p>

                                                <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#category-Modal">+ Add New Category</button>
                                            </div>
                                        @else
                                            <div class="card--dashboard mt-4 p-3">
                                                <table id="categories" class="data_table leaders dataTables_wrapper table table-striped" style="width:100%">

                                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                                    <thead class="border-top--0">
                                                    <tr>
                                                        <th class="text-dark text-center">#</th>
                                                        <th class="text-dark">Category Title</th>
                                                        <th class="text-dark">Created On</th>
                                                        <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($categories as $cat)
                                                        <tr>
                                                            <td class="">{{ $n }}</td>
                                                            <td class="">{{ $cat->name }}</td>
                                                            <td class="">{{ date('Y-m-d', strtotime($cat->created_at)) }}</td>
                                                            <td class="" style="min-width: 100px">
                                                                 <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    Options <i class="fa fa-caret-down"></i>
                                                                </a>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a href="#" class="dropdown-item font-12 adminEditCategory" data-name="{{ $cat->name }}"  data-id="{{ $cat->id }}">Edit</a>
                                                                    <a class="dropdown-item font-12" onclick="return confirm('are you sure')" href="{{ url('delete/category/'.$cat->id) }}">Delete</a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php $n++; ?>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif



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
                            <form method="post" action="{{ url('learningpath/add') }}">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="" name="name" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row mb-5">
                                    <div class="form-group col-lg-12">
                                        <input class="form-control w-100" type="number" name="level" placeholder="Enter the No. of levels" title="Learning Path Levels" data-toggle="tooltip" data-placement="right" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-5">
                                        <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                                    </div>
                                </div>
                            </form>

{{--                            <form method="get" action="course_stage.html">--}}
{{--                                <div class="form-row">--}}
{{--                                    <div class="form-group col-lg-12">--}}
{{--                                        <input id="" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control" required>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="form-row mb-5">--}}
{{--                                    <div class="form-group col-lg-12">--}}
{{--                                        <input class="form-control w-100" type="number" name="" placeholder="Enter the No. of levels" min="1" max="5" title="Maximum number of levels allowed is 5" data-toggle="tooltip" data-placement="right" required>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="row">--}}
{{--                                    <div class="col-lg-3 ml-auto mx-0 mt-5">--}}
{{--                                        <button   class="btn btn-success btn-sm btn-block mt-5">Proceed</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </form>--}}
                        </div>
                    </div>
                </div>
            </div>
            <!-- Learning path End -->

            <!-- Edit Learning path Modal -->
            <div class="modal fade" id="edit-path-Modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Learning Path</h6>
                            <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="{{ url('learningpath/edit') }}">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="path_name" name="name" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control">
                                        <input id="path_id" name="id" type="hidden" >
                                    </div>
                                </div>
                                <input id="path_level" class="form-control w-100" type="number" name="level" placeholder="Enter the No. of levels" min="1" max="5" title="Maximum number of stages allowed is 5" data-toggle="tooltip" data-placement="right" required>

                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0 mt-5">
                                        <button type="submit"  class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Learning path End -->

            <!--Edit Category Modal -->
            <div class="modal fade" id="edit-category-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Edit Category</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('course/editcategory') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="cat_name" type="text" name="name" value="" class="form-control">
                                        <input id="cat_id" type="hidden" name="id" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="submit" class="btn font-13 btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Category Modal End -->


            <!-- Category Modal -->
            <div class="modal fade" id="category-Modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Create New Category(s)</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('course/addcategory') }}" method="post">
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

            <!-- Assign Staff Modal -->
            <div class="modal fade" id="assign_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Assign Staff to Learning Path</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('learningpath/assignstaff') }}" method="post">
                                @csrf
                                <div class="form-row">
                                    <input type="hidden" name="path_id" id="path_id">
                                    <div class="form-group col-lg-12">
                                        <select class="custom-select select2" name="user_id" style="width: 100%; height: 50px !important">

                                        </select>
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="submit" class="btn btn-success btn-block mt-5">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Staff Modal End -->
@endsection

