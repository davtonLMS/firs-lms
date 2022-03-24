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

{{--                        <nav>--}}
{{--                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">--}}
{{--                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">COURSES</a>--}}

{{--                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-path-tab" data-toggle="tab" href="#nav-path" role="tab" aria-controls="nav-path" aria-selected="false">LEARNING PATH</a>--}}

{{--                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-cat-tab" data-toggle="tab" href="#nav-cat" role="tab" aria-controls="nav-cat" aria-selected="false">CATEGORIES</a>--}}
{{--                            </div>--}}
{{--                        </nav>--}}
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

{{--                                <div class="text-right">--}}
{{--                                    <div class="col-lg-3 my-4 text-right dropleft ml-auto">--}}
{{--                                        <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block"   id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Add New Course </button>--}}
{{--                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">--}}
{{--                                            <a href="{{ url('hr/course/add') }}" class="btn dropdown-item font-12">Add Regular Course</a>--}}
{{--                                            <a href="{{ url('hr/course/addscorm') }}" class="btn dropdown-item font-12">Add Scorm Course</a>--}}
{{--                                            <hr class="p-0 m-0">--}}
{{--                                            <a href="{{ url('hr/librarycourse') }}" class="btn dropdown-item font-12" >Add Courses From Library</a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}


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
                                            <th class="text-dark select-filter">Staff</th>
                                            <th class="text-dark select-filter">Course</th>
                                            <th class="text-dark">Date Requested</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($courses as $cou)
                                        <tr>
                                            <td class="">{{ $i }}</td>
                                            <td class="">
                                                @if(is_object($cou->user))
                                                    {{ $cou->user->firstname." ".$cou->user->lastname }}
                                                @endif
                                            </td>
                                            <td class="">{{ $cou->course->name }}</td>
                                            <td class="">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>

                                            <td class="" style="min-width: 100px">


                                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Options <i class="fa fa-caret-down"></i>
                                                    </a>



                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                                    <a href="{{ url('hr/course/approverequest/'.$cou->id) }}" onclick="return confirm('Are you sure you want to approve?')" class="dropdown-item font-12">Approve Request</a>
                                                    <a href="{{ url('hr/course/declinerequest/'.$cou->id) }}" onclick="return confirm('Are you sure you want to decline?')" class="dropdown-item font-12">Decline Request</a>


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

    <!-- Set Course Duration Modal -->
    <div class="modal fade" id="duration" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Set Course Duration</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/course/setduration') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-6">
                                <input type="hidden" id="cid" name="course_id">
                                <input
                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                    type="number" pattern="\d*" class="form-control font-14" name="duration" placeholder="Set Course Duration(Days)" maxlength="2" min="0">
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


@endsection
