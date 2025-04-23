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
                        <span class="text-green text-uppercase mb-0">Webinar Attendees </span>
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

                                <a onclick="return confirm('Are you sure?')" href="{{ url('hr/webinar/export/'. $webinar->id) }}" class="btn btn-primary float-right font-14 mb-3 export-table"><i class="fa fa-file-code mr-1"></i> Export Table </a>

                                <table id="table_id" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    {{-- <a href="{{ url('webinar/getattendees/'.$slug) }}" class="btn btn-primary float-right font-14 mb-3 text-white" onclick="return confirm('This will pull registrants from the api, do you want to continue?')" >--}}
                                    {{-- <i class="fa fa-file-code mr-1"></i> Pull Attendees (Zoom/Microsoft)</a>--}}
                                    {{-- <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Name</th>
                                            <th class="text-dark select-filter">Email</th>
                                            <th class="text-dark select-filter">Webinar Name</th>
                                            <th class="text-dark select-filter">Remark</th>
                                            {{-- <th class="text-dark">Date Registered</th>--}}
                                            <th class="text-dark">Date Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($regs as $item)
                                        @if(is_object($item->user))
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $item->user->firstname.' '.$item->user->lastname }}</td>
                                            <td>{{ $item->user->email }}</td>
                                            <td>{{ $item->webinar->name }}</td>
                                            <td>{{ $item->remark }}</td>
                                            <td>{{ date('Y-m-d', strtotime($item->created_at)) }}</td>
                                            <!-- <td>
                                                <a href="{{ url('delete/webinar_hr/'.$item->id) }}" onclick="return confirm('Are you sure?')" class="btn btn-outline--green py-1 font-11 bg-transparent edit_id" onclick="return confirm('Are you sure?')">Delete</a>
                                            </td> -->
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