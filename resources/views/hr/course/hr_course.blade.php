@extends('layouts.Hr')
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
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">COURSES</a>

{{--                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-path-tab" data-toggle="tab" href="#nav-path" role="tab" aria-controls="nav-path" aria-selected="false">LEARNING PATH</a>--}}

                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-cat-tab" data-toggle="tab" href="#nav-cat" role="tab" aria-controls="nav-cat" aria-selected="false">CATEGORIES</a>
                            </div>
                        </nav>
                        <div class="tab-content my-3 px-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-lg-2 my-2">
                                            <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                            <form id="filters-aream" class="row justify-content-end">

                                                <div class="col-lg-3 col-md-4 mb-2">
                                                    <select class="custom-select select2 filter font-18 w-100" name="cid">
                                                        <option value="">Categories</option>
                                                        @foreach($categories as $cats)
                                                            <option
                                                                <?php
                                                                if(isset($_GET['cid']))
                                                                    {
                                                                        if(!empty($_GET['cid']))
                                                                            {
                                                                                if($_GET['cid'] == $cats->id)
                                                                                    {
                                                                                        echo "selected='selected'";
                                                                                    }
                                                                            }
                                                                    }
                                                                ?>

                                                                value="{{ $cats->id }}">{{ $cats->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                    <input name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="From Date:">
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                    <input name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                    <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="col-lg-3 my-4 text-right dropleft ml-auto">
                                        <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block"   id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Add New Course </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a href="{{ url('hr/course/add') }}" class="btn dropdown-item font-12">Add Regular Course</a>
                                            <a href="{{ url('hr/course/addscorm') }}" class="btn dropdown-item font-12">Add Scorm Course</a>
                                            <hr class="p-0 m-0">
                                            <a href="{{ url('hr/librarycourse') }}" class="btn dropdown-item font-12" >Add Courses From Library</a>
                                        </div>
                                    </div>
                                </div>


                                @if(isset($courses) && $courses->count() == 0)
                                <div class="card--dashboard">
                                    <div class="px-4 py-5 mt-5 text-center">
                                        <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have no course added at the moment.</p>
                                        <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>
                                    </div>
                                </div>
                                @else

                                <div class="card--dashboard mt-4 p-3">
                                    <table id="courses" class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">

                                        <div class="row text-center mb-3">
                                            <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                                <input type="text" placeholder="Search Course Title" class="searchitem form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                            </div>
                                        </div>

                                        <hr>


                                        <a href="{{ url('hr/export/courses') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" >
                                            <i class="fa fa-file-code mr-1"></i> Export Table
                                        </a>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Course</th>
                                            <th class="text-dark select-filter">Category</th>
                                            <th class="text-dark select-filter">Type</th>
                                            <th class="text-dark">Created On</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($courses as $cou)
                                        <tr>
                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ $cou->course->name }}</td>
                                            <td class="">
                                                @if(is_object($cou->course->category))
                                                    {{ $cou->course->category->name }}
                                                @endif
                                            </td>
                                            <td class="">
                                                @if(is_object($cou->course))
                                                    @if(is_null($cou->course->company_id))
                                                        Davton Course
                                                    @else
                                                        Custom Course
                                                    @endif

                                                @endif
                                            </td>
                                            <td class="">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                            <td class="" style="min-width: 100px">


                                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Options <i class="fa fa-caret-down"></i>
                                                    </a>



                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                                    @if(is_object($cou->course))
                                                        @if(!is_null($cou->course->company_id))
                                                            <a href="{{ url('hr/course/edit/'.$cou->course_id) }}" class="dropdown-item font-12">Edit Detail</a>

                                                            @if(is_object($cou->course->type))
                                                                @if($cou->course->type->slug == 'scorm')
                                                                    <a class="dropdown-item font-12" href="{{ url('hr/course/changescormfile/'.$cou->course_id) }}">Change Scorm File</a>
                                                                @endif
                                                            @endif


                                                        @endif
                                                    @endif

                                                    {{--                                                        <a class="dropdown-item font-12 setDuration set_duration" data-cid="{{ $cou->course_id }}" href="#" >Set Course Duration</a>--}}
                                                        <a class="dropdown-item font-12" href="{{ url('hr/course/setduration/'.$cou->course_id) }}" >Set Course Duration</a>

                                                        <a class="dropdown-item font-12" href="{{ url('hr/course/detail/'.$cou->course_id) }}">Course Preview</a>
                                                    <a class="dropdown-item font-12" href="{{ url('hr/course/report/'.$cou->course_id) }}">View Report</a>

                                                    @if(is_object($cou->course->type))
                                                        @if($cou->course->type->slug == 'non-scorm')
                                                            <a class="dropdown-item font-12" href="{{ url('hr/course/modules/'.$cou->course_id) }}">View Modules</a>
                                                            <a class="dropdown-item font-12" href="{{ url('hr/course/quizzes/'.$cou->course_id) }}">View Quizzes</a>
                                                        @endif

                                                            @if($cou->course->type->slug == 'scorm')
                                                                @if(is_object($cou->course->scorm_type))
                                                                    @if($cou->course->scorm_type->slug == 'module')
                                                                    <a class="dropdown-item font-12" href="{{ url('hr/course/modules/'.$cou->course_id) }}">View Modules</a>
                                                                    @endif
                                                                @endif
                                                            @endif
                                                    @endif
                                                        <a class="dropdown-item font-12" href="{{ url('hr/course/assignments/'.$cou->course_id) }}">Manage Course Assigments</a>
                                                        <a class="dropdown-item font-12" href="{{ url('hr/course/staff/'.$cou->course_id) }}">Manage Staff</a>
                                                    <a class="dropdown-item font-12" href="{{ url('hr/course/allstaffassign/'.$cou->course_id) }}" onclick="return confirm('Are you sure')">Assign To All Staff</a>
                                                        @if(is_object($cou->course))
                                                            @if(!is_null($cou->course->company_id))
                                                                <a class="dropdown-item font-12" href="{{ url('delete/course/'.$cou->course_id) }}" onclick="return confirm('Are you sure')">Delete</a>
                                                            @endif
                                                        @endif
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

{{--                            <div class="tab-pane fade" id="nav-path" role="tabpanel" aria-labelledby="nav-path-tab">--}}
{{--                                <div class="row">--}}
{{--                                    <div class="col-sm-12">--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="col-lg-2 my-2">--}}
{{--                                                <input type="text" id="searchbox-group" placeholder="Search Learning Path" class="form-control form-control-sm font-13 form-border-default bg-trans" />--}}
{{--                                            </div>--}}

{{--                                            <div class="col-lg-12">--}}
{{--                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>--}}
{{--                                                <form id="filters-group" class="row justify-content-end">--}}
{{--                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                        <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" id="min-group" type="text" placeholder="From Date:">--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                        <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" id="max-group" type="text" placeholder="To Date:">--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>--}}
{{--                                                    </div>--}}
{{--                                                </form>--}}
{{--                                            </div>--}}

{{--                                            <div class="col-lg-12 text-right dropleft ml-auto mb-3">--}}
{{--                                                <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                </div>--}}


{{--                                @if(isset($learning_paths) && $learning_paths->count() == 0)--}}
{{--                                <div class="px-4 py-5 mt-5 text-center d-nones">--}}
{{--                                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />--}}
{{--                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Learning Path added at the moment.</p>--}}
{{--                                    <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>--}}

{{--                                    <button   class="btn btn-outline--green my-2 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>--}}
{{--                                </div>--}}
{{--                                @else--}}
{{--                                <table id="learning_path" class="data_table leaders dataTables_wrapper table table-striped" style="width:100%">--}}

{{--                                    <a href="{{ url('hr/export/learningpath') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>--}}
{{--                                    <thead class="border-top--0">--}}
{{--                                    <tr>--}}
{{--                                        <th class="text-dark text-center">#</th>--}}
{{--                                        <th class="text-dark">Path Title</th>--}}
{{--                                        <th class="text-dark group-filter">Level</th>--}}
{{--                                        <th class="text-dark">Created On</th>--}}
{{--                                        <th class="text-dark" style="min-width: 100px">ACTION</th>--}}
{{--                                    </tr>--}}
{{--                                    </thead>--}}
{{--                                    <tbody>--}}
{{--                                    @foreach($learning_paths as $lea)--}}
{{--                                        <tr>--}}
{{--                                        <td class="">{{ $m }}</td>--}}
{{--                                        <td class="text-">{{ $lea->name }}</td>--}}
{{--                                        <td class="text-">{{ $lea->level }}</td>--}}
{{--                                        <td class="text-">Stage</td>--}}
{{--                                        <td class="text-">{{ date('Y-m-d', strtotime($lea->created_at)) }}</td>--}}
{{--                                        <td class="text-" style="min-width: 100px">--}}
{{--                                            <button class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline editPathModal" data-id="{{ $lea->id }}" data-name="{{ $lea->name }}" data-level="{{ $lea->level }}" data-toggle="modal">Edit Detail</button>--}}
{{--                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
{{--                                                <i class="fa fa-caret-down"></i>--}}
{{--                                            </a>--}}
{{--                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">--}}
{{--                                                <a class="dropdown-item font-12" href="{{ url('hr/learningpath/levels/'.$lea->id) }}">Manage Levels</a>--}}
{{--                                                <a class="dropdown-item font-12" href="{{ url('hr/learningpath/staff/'.$lea->id) }}">Assign Staff</a>--}}
{{--                                                <a class="dropdown-item font-12" href="{{ url('hr/learningpath/setduration/'.$lea->id) }}" >Set Learning path Duration</a>--}}
{{--                                                <a class="dropdown-item font-12" href="{{ url('delete/learning_path/'.$lea->id) }}" onclick="return confirm('Are you sure? Deleting this record will delete all attached levels, courses and staff')">Delete</a>--}}
{{--                                            </div>--}}
{{--                                        </td>--}}
{{--                                    </tr>--}}
{{--                                        <?php $m++; ?>--}}
{{--                                    @endforeach--}}
{{--                                    </tbody>--}}
{{--                                </table>--}}
{{--                                @endif--}}
{{--                            </div>--}}

                            <div class="tab-pane fade" id="nav-cat" role="tabpanel" aria-labelledby="nav-cat-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-2 my-2">
                                                <input type="text" id="searchbox-cat" placeholder="Search Category" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                            </div>

                                            <div class="col-lg-12">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form id="filters-cat" class="row justify-content-end">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" id="min-cat" type="text" placeholder="From Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" id="max-cat" type="text" placeholder="To Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="col-lg-12 my-2 text-right dropleft ml-auto">
                                                <a class="page-top btn px-3 btn-success dropown-toggle font-13 text-white" href="#" data-toggle="modal" data-target="#category-Modal">Create New Category </a>
                                            </div>
                                        </div>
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

{{--                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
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
                                                <button class="btn btn-outline--green py-1 font-11 bg-transparent editCategory" data-toggle="modal" data-name="{{ $cat->name }}" data-id="{{ $cat->id }}">Edit Detail</button>
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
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

    <!-- Set Course Duration Modal -->
    <div class="modal fade" id="duration" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Set Course Durationhhh</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/course/setduration') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="hidden" id="cid" name="course_id">

                                <div id="picker"> </div>
                                <input type="hidden" id="result" value="">


                                <input
                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                    type="number" pattern="\d*" class="form-control font-14" name="duration" placeholder="Set Course Duration(Days)" maxlength="10" min="0">
                            </div>
                            <div class="form-group col-lg-6">
                                <button id="departmentSubmit" class="btn btn-success btn-modal btn-block font-14" type="submit" style="height: 35px;">Set</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Set Course Duration Modal End -->

    <!-- Learning path Modal -->
    <div class="modal fade" id="path-Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create Learning Path(s)</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ url('hr/learningpath/add') }}">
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
                    <form method="post" action="{{ url('hr/learningpath/edit') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input required id="path_name" name="name" type="text" placeholder="Enter Path Title i.e PMP  Learning path" class="form-control">
                                <input id="path_id" name="id" type="hidden" >
                            </div>
                        </div>
                        <input id="path_level" name="level" class="form-control w-100" type="number" placeholder="Enter the No. of levels"  title="Maximum number of stages allowed is 5" data-toggle="tooltip" data-placement="right" required>

                        <div class="row">
                            <div class="col-lg-3 ml-auto mx-0 mt-5">
                                <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Edit</button>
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


    <!--Edit Category Modal -->
    <div class="modal fade" id="edit-category-modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Category</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/coursecategory/edit') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="cat_name" type="text" name="name" placeholder="Enter a Category name" class="form-control">
                                <input id="cat_id" type="hidden" name="id">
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

    <!-- Assign Staff Modal -->
    <div class="modal fade" id="assign_staff" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Assign Course to Staff</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/staff/course/assign/') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <select class="custom-select select2" name="user_id" style="width: 100%; height: 50px !important">
                                    <option value="">Select Staff</option>
                                    @foreach($all_staffs as $all)
                                        <option value="{{ $all->id }}">{{ $all->firstname.' '.$all->lastname }}</option>
                                    @endforeach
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
