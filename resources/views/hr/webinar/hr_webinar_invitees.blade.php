@extends('layouts.Hr')
@section('content')
<div id="content">
    <div class="position-relative">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>
        <div class="row mx-md-2 my-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-grey text-uppercase font-13">
                            <a href="{{ url('hr/webinar') }}">
                                <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back to create course" /> Back
                            </a>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 my-2">
                        <span class="text-green text-uppercase modal-title text-left mx-auto">Invited Webinar Users</span>
                    </div>

                    <div class="col-lg-12 py-1">
                        <div class="card--dashboard p-4">
                            <div class="row">

                                <div class="col-lg-6">
                                    <nav class="nav-chaningBg">
                                        <div class="nav nav-fill" id="nav-tab" role="tablist">
                                            <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-single-staff" role="tab" aria-controls="nav-single-staff" aria-selected="true" style="border-radius:10px">Add a single staff</a>

                                            <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-category" role="tab" aria-controls="nav-category" aria-selected="false" style="border-radius:10px">Add Staff by Category</a>
                                        </div>
                                    </nav>
                                </div>
                                <div class="col-lg-6">

                                </div>
                                <div class="col-lg-12 py-3">
                                    <div class="tab-content my-3" id="nav-tabContent">

                                        <div class="tab-pane fade show active px-3" id="nav-single-staff" role="tabpanel" aria-labelledby="nav-single-staff-tab">
                                            <form action="{{ url('hr/webinar/invitees/'.$webinar->id) }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="form-group row mt-4">
                                                    <div class="col-lg-4"></div>
                                                    <div class="form-group col-lg-4">
                                                        <select multiple class="custom-select select2" name="user_id[]" style="width: 100%; height: 40px !important">
                                                            <option value="">Select Staff</option>
                                                            @foreach($all_staffs as $user)
                                                            <option value="{{ $user->id }}">{{ $user->firstname.' '.$user->lastname }} {{ $user->staffid }}</option>
                                                            @endforeach
                                                        </select>

                                                       

                                                    </div>
                                                    <div class="col-lg-4"></div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-lg-4"></div>
                                                    <div class="col-lg-4 ml-auto mx-0">
                                                        <button type="submit" class="btn btn-success btn-block">Invite staff to Webinar</button>
                                                    </div>
                                                    <div class="col-lg-4"></div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade  px-3" id="nav-category" role="tabpanel" aria-labelledby="nav-category-tab">
                                            <div class="">
                                                <form action="{{ url('hr/webinar/invitees/'.$webinar->id) }}" method="post" enctype="multipart/form-data">
                                                    @csrf

                                                    <div class="form-group row mt-4">
                                                        <div class="form-group col-lg-10">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-4">
                                                                    <div class="custom-checkky m-1" data-target="#category-view">
                                                                        <span>Department</span>
                                                                        <input type="checkbox" class="select-tick">
                                                                    </div>



                                                                    <div class="mt-3" id="category-view" class="toggle-view" style="display: none;">
                                                                        <select multiple class="custom-select select2" name="department[]" style="width: 100%; height: 40px !important">
                                                                            <option value="">Select Department</option>
                                                                            @foreach($department as $dept)
                                                                            <option value="{{ $dept->id }}">{{ $dept->name }}
                                                                                @if(is_object($dept->staff))
                                                                                ({{ $dept->staff->count() }})
                                                                                @endif
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-4 col-4">
                                                                    <div class="custom-checkky m-1" data-target="#subsidiary-view">
                                                                        <span>Subsidiary</span>
                                                                        <input type="checkbox" class="select-tick">
                                                                    </div>

                                                                    <div class="mt-3" id="subsidiary-view" class="toggle-view" style="display: none;">
                                                                        <select multiple class="custom-select select2" name="subsidiary[]" style="width: 100%; height: 40px !important">
                                                                            <option value="">Select Subsidiary</option>
                                                                            @foreach($subsidiary as $subs)
                                                                            <option value="{{ $subs->id }}">{{ $subs->name }}
                                                                                @if(is_object($subs->staff))
                                                                                ({{ $subs->staff->count() }})
                                                                                @endif
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-4 col-4 ">
                                                                    <div class="custom-checkky m-1" data-target="#division-view">
                                                                        <span>Division</span>
                                                                        <input type="checkbox" class="select-tick">
                                                                    </div>

                                                                    <div class="mt-3" id="division-view" class="toggle-view" style="display: none;"> <select multiple class="custom-select select2" name="division[]" style="width: 100%; height: 40px !important">
                                                                            <option value="">Select Division</option>
                                                                            @foreach($division as $div)
                                                                            <option value="{{ $div->id }}">{{ $div->name }}
                                                                                @if(is_object($div->staff))
                                                                                ({{ $div->staff->count() }})
                                                                                @endif
                                                                            </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" required="required" name="webinar_id" class="form-control rounded-0 calendar_id" value="{{ $webinar->id }}">

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="row mt-5">
                                                        <div class="col-lg-4 ml-auto mx-0">
                                                            <button type="submit" class="btn btn-success btn-block">Invite  Staffs in Selected Item to Webinar </button>
                                                        </div>
                                                        <div class="col-lg-8"></div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 my-2">
                        <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                <div class="card--dashboard">
                    <section id="tabs" class="project-tab">
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                <table id="table_id" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    {{-- <a href="{{ url('webinar/getregistrants/'.$slug) }}" class="btn btn-primary float-right font-14 mb-3 text-white" onclick="return confirm('This will pull registrants from the api, do you want to continue?')" >--}}
                                    {{-- <i class="fa fa-file-code mr-1"></i> Pull Registrants(Zoom/Microsoft)--}}
                                    {{-- </a>--}}
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Name</th>
                                            <th class="text-dark select-filter">Email</th>
                                            <th class="text-dark">Date</th>
                                            <th class="text-dark">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($regs as $item)
                                            @if(is_object($item->user))
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td>{{ $item->user->firstname.' '.$item->user->lastname }}</td>
                                                    <td>{{ $item->user->email }}</td>
                                                    <td>{{ date('Y-m-d', strtotime($item->created_at)) }}</td>
                                                    <td>
                                                        <a href="{{ url('delete/webinar_hr/'.$item->id) }}" onclick="return confirm('Are you sure?')" class="btn btn-outline--green py-1 font-11 bg-transparent edit_id" onclick="return confirm('Are you sure?')">Delete</a>
                                                    </td>
                                                </tr>
                                            @endif
                                        <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection