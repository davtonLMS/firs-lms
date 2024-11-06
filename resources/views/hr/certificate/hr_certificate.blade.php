@extends('layouts.Hr')
@section('content')
<div id="content">

    <div class="position-relative">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"> <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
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

                    <div class="col-lg-12" id="normal-certy">
                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                        <form id="filters-area" class="row justify-content-end">
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <input name="name" class=" w-100 form-control font-13 form-border-default" type="text" placeholder="Search By Name">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <input name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <input name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-12" id="custom-certy" style="display: none;">
                        <div class="col-lg-4 ml-auto mx-0 mb-3">
                            <button class="btn btn-success btn-block" data-toggle="modal" data-target="#create-certificate-modal">Create new custom certificate</button>
                        </div>
                    </div>
                </div>

                <div class="card--dashboard">
                    <section id="tabs" class="project-tab">
                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3 certy-main" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Certificate</a>
                                <a class="nav-item nav-link text-uppercase  weight-semi-bold py-3 certy-custom" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">custom certificate</a>
                            </div>
                        </nav>
                        <div class="tab-content my-3" id="nav-tabContent">
                            <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <a href="{{ url('hr/export/certificate') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table"><i class="fa fa-file-code mr-1"></i> Export Table</a>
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
                            <div class="tab-pane fade px-3" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

                                <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Title of Certificate</th>
                                            <th class="text-dark select-filter">Department</th>
                                            <th class="text-dark">No of Staffs</th>
                                            <th class="text-dark">No. of Issued Certificates</th>
                                            <th class="text-dark">Completion Date</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td class="text-dark text-center">1</td>
                                            <td class="text-dark">sample</td>
                                            <td class="text-dark">sample</td>
                                            <td class="text-dark">sample</td>
                                            <td class="text-dark">sample</td>
                                            <td class="text-dark">sample</td>
                                            <td class="text-dark" style="min-width: 100px">
                                                <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Options <i class="fa fa-caret-down"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item font-12 editLearningGroup" data-toggle="modal" data-name="" data-id="">Edit Detail</a>
                                                    <a class="dropdown-item font-12" href="">View attendees</a>

                                                </div>
                                            </td>
                                        </tr>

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

<!-- Add new certificate modal  -->
<div class="modal fade modal-xl" id="create-certificate-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class=" modal-dialog-new" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-left mx-auto text-green">Create a New Certificate</h6>
                <div class="custom-cer-icon">
                    <div class="text-center mt-3">
                        <img src="{{ asset('hr/img/custom-cert.svg') }}" alt="multiple staff upload" class="img-fluid">
                    </div>
                </div>
                <button class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                </button>

            </div>
            <div class="modal-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4">
                            <input type="checkbox" id="myCheckbox1" class="checbox-temp" />
                            <label for="myCheckbox1" class="label_image_part"> <img src="{{ asset('hr/img/cert1.png') }}" class="img-fluid mt-2" width="180" alt="Default" /></label>
                        </div>
                        <div class="col-lg-4">
                            <input type="checkbox" id="myCheckbox2" class="checbox-temp" />
                            <label for="myCheckbox2" class="label_image_part"> <img src="{{ asset('hr/img/cert2.png') }}" class="img-fluid mt-2" width="180" alt="Default" /></label>
                        </div>
                        <div class="col-lg-4">
                            <input type="checkbox" id="myCheckbox3" class="checbox-temp" />
                            <label for="myCheckbox3" class="label_image_part">

                                <button class="text-green">
                                    <img src="{{ asset('hr/img/plus.svg') }}" class="mt-2" width="10" height="10" alt="Default" />
                                    Upload a new template
                                </button>
                            </label>
                        </div>

                    </div>


                </div>

            </div>
        </div>
    </div>
</div>
@endsection