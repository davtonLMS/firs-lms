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
                            <p class="text-green text-uppercase mb-0">Course Development Request</p>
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

                    <div class="text-right my-4">
                        <button class="btn btn-green py-1 font-13" type="button" data-toggle="modal" data-target="#request-modal">Request Course Development</button>
                    </div>

                    <div class="card--dashboard">
                        <section id="tabs" class="project-tab">
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                    <div class="px-4 py-5 mt-5 text-center position-relative d-none"> <img src="img/sad.png" class="img-fluid mt-5" />
                                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have coures development request at the moment.</p>
                                    </div>

                                    <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Request Type</th>
                                            <th class="text-dark">Description</th>
                                            <th class="text-dark">Date</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($requests as $req)
                                        <tr>
                                            <td class="text-dark text-center">{{ $i }}</td>
                                            <td class="text-dark select-filter">{{ $req->type }}</td>
                                            <td class="text-dark">{{ $req->description }}</td>
                                            <td class="text-dark">{{ date('Y-m-d', strtotime($req->created_at)) }}</td>
                                        </tr>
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


    <!-- Request Modal -->
    <div class="modal fade" id="request-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create Request</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <select name="type" class="custom-select select2 custom-select-sm c-type w-100">
                                    <option>Select request type</option>
                                    <option value="document">Document</option>
                                    <option value="video">Video</option>
                                    <option value="scorm">SCORM</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-12">
                                <textarea name="description" type="text" placeholder="Description of request" class="form-control" rows="6"></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="submit" class="btn btn-success btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Request Modal End -->

@endsection
