@extends('layouts.Hr')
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
                    <div class="row">
                        <div class="col-lg-12 my-2">
                            <p class="text-green text-uppercase mb-0">Certificates</p>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                        </div>

                        <div class="col-lg-12">
                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                            <form id="filters-area" class="row justify-content-end">
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input name="name" class=" w-100 form-control font-13 form-border-default" type="text" placeholder="Search By Name">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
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

                                    <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                        <a href="{{ url('hr/export/certificate') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Full Name</th>
                                            <th class="text-dark select-filter">Course Completed</th>
                                            <th class="text-dark">Date Completed</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($certs as $item)
                                        <tr>
                                            <td class="text-dark text-center">{{ $i }}</td>
                                            <td class="text-dark">{{ $item->user->firstname.' '.$item->user->lastname.' '.$item->user->staffid }}</td>
                                            <td class="text-dark select-filter">{{ $item->course->name }}</td>
                                            <td class="text-dark">{{ date('Y-m-d', strtotime($item->created_at)) }}</td>
                                            <td class="text-dark" style="min-width: 100px">
                                                <a target="_blank" href="{{ asset('certhrview/'.$item->id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline">View Certificate</a>
                                                <a download="" target="_blank" href="{{ asset($item->path) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline">Download Certificate</a>
                                            </td>
                                        </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        </tbody>

                                    </table>
                                    {{ $certs->links() }}
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
