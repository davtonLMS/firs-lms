@extends('layouts.CompanyAdmin')
@section('content')
            <div id="content">

                <div class="position-relative">


                    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                        <div class="container-fluid">
                            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"  > <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
                        </div>
                    </nav>
                    <div class="row mx-md-2 my-5">
                        <div class="col-md-12">
                            <div class="d-flex">
                                <div class="col px-0 my-3">
                                    <a href="{{ url()->previous() }}" class="text-grey" class="fkont-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 my-2">
                                    <p class="text-green text-uppercase mb-0">Staff</p>
                                </div>



                            </div>
                            <div class="card--dashboard">
                                <section id="tabs" class="project-tab">
                                    <nav>
                                        <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
{{--                                            <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Staff</a>--}}
{{--                                            <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Learning Group</a> --}}
                                        </div>
                                    </nav>
                                    <div class="tab-content my-3" id="nav-tabContent">
                                        <div class="tab-pane fade px-4 show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                   <div class="row">
                                                        <div class="col-lg-2 my-2">
                                                            <input type="text" id="searchbox" placeholder="Search Staff" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                                            </div>

{{--                                            <div class="text-right">--}}
{{--                                                <div class="col-lg-2 my-4 text-right dropleft ml-auto">--}}
{{--                                                    <button class="text-white btn btn-green btn-sm font-13 dropdown-toggle dropleft btn-block"   id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Upload Staff </button>--}}
{{--                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">--}}
{{--                                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#multiple-modal">Multiple Upload</button>--}}
{{--                                                        <hr class="p-0 m-0">--}}
{{--                                                        <button class="btn dropdown-item font-12" data-toggle="modal" data-target="#single-modal">Single Upload</button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

                                            <div class="px-4 py-5 mt-5 text-center position-relative d-none"> <img src="img/sad.png" class="img-fluid mt-5" />
                                                <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                                <p class="mb-0 font-weight-light font-13">Click Upload Staff to add new members.</p> <img src="img/Arrow.png" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                            </div>

                                            <div class="card--dashboard mt-4 p-3">
                                                <table id="staff" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                                    <a href="{{ url('export/departmentstaff/'.$department_id) }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                                    <thead class="border-top--0">
                                                        <tr>
                                                            <th class="text-dark text-center">#</th>
                                                            <th class="text-dark">Full Name</th>
                                                            <th class="text-dark">Email</th>
                                                            <th class="text-dark select-filter">Gender</th>
                                                            <th class="text-dark select-filter">Department</th>
                                                            <th class="text-dark">Registered On</th>
                                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($staffs as $sta)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $i }}</td>
                                                        <td class="text-dark">{{ $sta->firstname. ' ' . $sta->lastname }}</td>
                                                        <td class="text-dark">{{ $sta->email }}</td>
                                                        <td class="text-dark select-filter">
                                                            @if(is_object($sta->gender))
                                                                {{ $sta->gender->name }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark select-filter">
                                                            @if(is_object($sta->department))
                                                                {{ $sta->department->name }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark">{{ $sta->created_at }}</td>
                                                        <td class="text-dark" style="min-width: 100px">

                                                            <a href="#" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline adminEditStaff"  data-uid="{{ $sta->id }}" data-cid="{{ $sta->company_id }}" data-gid="{{ $sta->gender_id }}">View Detail</a>
                                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-caret-down"></i>
                                                            </a>


                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item font-12" href="{{ url('staff/report/'.$sta->id) }}">View report</a>

                                                                <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_staff_to_group" data-id="{{ $sta->id }}">Assign Staff to Group</a>
                                                                <a class="dropdown-item font-12 get_id" href="#" data-toggle="modal" data-target="#assign_course_to_staff" data-id="{{ $sta->id }}">Assign Course</a>


                                                                @if(is_object($sta->status))
                                                                    @if($sta->status->slug == 'inactive')
                                                                        <a class="dropdown-item font-12" href="{{ url('staff/enable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Enable Staff </a>
                                                                    @else
                                                                        <a class="dropdown-item font-12" href="{{ url('staff/disable/'.$sta->id) }}" onclick="return confirm('Are you sure')">Disable Staff </a>
                                                                    @endif
                                                                @endif
                                                                <a class="dropdown-item font-12" href="{{ url('delete/users/'.$sta->id) }}" onclick="return confirm('Are you sure')">Delete </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                        <?php $i++; ?>
                                                    @endforeach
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
            </div>

@endsection
