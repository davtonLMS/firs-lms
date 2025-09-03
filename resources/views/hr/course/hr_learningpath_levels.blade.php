@extends('layouts.Hr')
@section('content')
<!-- Page Content  -->
<div id="content">

    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>

    <div class="row mx-md-2 my-5">
        <div class="col-md-12">

            <div class="card--dashboard">

                <section id="tabs" class="project-tab">
                    <div class="tab-content my-3 px-3" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                            <div class="row">
                                <div class="col-sm-12">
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

                            <div class="text-right">
                                <div class="col-lg-12 text-right dropleft ml-auto mb-3 ">
                                    <button class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal-AddnewLevel">+ Create New Level</button>
                                </div>
                            </div>


                            @if(isset($learning_path_level) && $learning_path_level->count() == 0)
                            <div class="card--dashboard">
                                <div class="px-4 py-5 mt-5 text-center d-nones">
                                    <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no course added at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>

                                    <button class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Learning Path</button>
                                </div>
                            </div>
                            @else

                            <div class="card--dashboard mt-4 p-3">
                                <table id="courses" class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <button class="btn btn-primary float-right font-14 mb-3 export-table"><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Name</th>
                                            <th class="text-dark select-filter">Friendly Name</th>
                                            <th class="text-dark">Created On</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($learning_path_level as $cou)
                                        <tr>
                                            <td class="">{{ $i }}</td>
                                            <td class="">{{ $cou->name }}</td>
                                            <td class="">{{ $cou->slug }}</td>
                                            <td class="">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                            <td class="" style="min-width: 100px">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item font-12" href="{{ url('hr/learningpath/courses/'.$cou->id) }}">Manage Courses</a>
                                                    <a class="dropdown-item font-12 EditLearningLevelBtn"  data-id="{{ $cou->id }}" data-slug="{{$cou->slug }}">Edit Friendly Name</a>
                                                    <a class="dropdown-item font-12" href="{{ url('delete/learning_path_level/' . $cou->id) }}" onclick="return confirm('Are you sure')">Delete </a>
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
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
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

<!-- Edit Learning path Level -->
<div class="modal fade" id="path-Modal-EditLevelName" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Create Learning Path(s)</h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ url('hr/learningpath/editlevelslug') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-lg-12">
                            <input name="name" type="text" placeholder="Enter Friendly Name " class="form-control" id="learningpathlevel_name" required>
                            <input type="hidden" required="required" name="learningpathlevel_id" id="learningpathlevel_id" class="form-control rounded-0" placeholder="Edit training calendar title">
                        </div>

                        <div class="col-lg-3 ml-auto mx-0 mt-5">
                            <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Update</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- Learning path End -->

<div class="modal fade" id="path-Modal-AddnewLevel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center mx-auto">Create New Learning Path Level </h6>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ url('hr/learningpath/addlevel') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-lg-12">
                            <input name="name" type="text" placeholder="Enter Friendly Name " class="form-control" required>
                            <input type="hidden" required="required" name="learningpath_id" id="learningpath_id" value="{{ $learning_path->id ?? '' }}" class="form-control rounded-0" placeholder="Edit training calendar title">
                        </div>

                        <div class="col-lg-3 ml-auto mx-0 mt-5">
                            <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Proceed</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection