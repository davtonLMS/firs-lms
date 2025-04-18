@extends('layouts.CompanyAdmin')
@section('content')
            <!-- Page Content  -->
            <div id="content">
                <div class="position-relative">


                    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                        <div class="container-fluid">
                            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                            </button>
                        </div>
                    </nav>

                    <div class="row mx-md-2 my-4">
                        <div class="col-md-12">
                            <div class="d-flex">
                                <div class="col px-0 my-3">
                                    <a href="{{ url()->previous() }}" class="text-grey" class="fkont-13">
                                        <img src="{{ asset('admin/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                                </div>
                            </div>

                            <div class="">
                                <div class="col-lg-5 px-0">
                                    <span class="text-green text-uppercase">Staff Leaderboard</span>
                                </div>

                                <div class="col-lg-3 my-2">
                                    <input type="text" id="searchbox" placeholder="Search Staff Leaderboard" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                </div>

                                <div class="col-lg-12">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                    <form id="filters-area" class="row justify-content-end">
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="card--dashboard">
                                <div class="px-4 py-5 mt-5 text-center d-none">
                                    <img src="img/sad.png" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">There is nothing to display</p>
                                </div>
                            </div>

                            <div class="card--dashboard mt-5 p-3">
                                <table id="leaders" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <a href="{{ url('export/leaderboard/'.$company_id) }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</a>
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Staff</th>
                                            <th class="text-dark select-filter">Result (%)</th>
                                            <th class="text-dark select-filter">Trophy (Points)</th>
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($board as $item)
                                        <tr>
                                            <td class="text-dark text-center">{{ $i }}</td>
                                            <td class="text-dark">
                                                @if(is_object($item->user))
                                                    {{ $item->user->firstname.' '.$item->user->lastname }}
                                                @endif
                                            </td>
                                            <td class="text-dark select-filter">{{ $item->percent }}</td>
                                            <td class="text-dark select-filter">{{ $item->percent }}</td>
                                            <td class="text-dark" style="min-width: 100px"></td>
                                        </tr>

                                        <?php $i++; ?>
                                    @endforeach
                                    </tbody>
                                </table>

                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="acc_details" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-right" role="document">
                    <div class="modal-content text-center">
                        <button aria-label="Close" class="close text-right pr-2" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                        <div class="onboarding-content with-radient px-3">

                            <ul class="list-unstyled">
                                <li class="font-weight-bold text-left text-green my-2"><a href="#">Sign Out</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comapny Modal -->
            <div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Add New Comapny</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Company Name" class="form-control">
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Comapny Email" class="form-control">
                                    </div>
                                    <div class="form-group col-lg-12">
                                        <input id="departmentModalInput" type="text" placeholder="Contact No" class="form-control">
                                    </div>
                                </div>
                                <div class="form-row" id="departmentModalItems"></div>
                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0">
                                        <button type="button" class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Company Modal End -->

            <!-- Edit Company Modal -->
            <div class="modal fade" id="edit-company" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title text-center mx-auto">Company Detail</h6>
                            <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span> </button>
                        </div>
                        <div class="modal-body">
                            <form>

                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Name</label>
                                    <input id="departmentModalInput" type="text" placeholder="Company Name" class="form-control view font-12" value="Company Name">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Company Email</label>
                                    <input id="departmentModalInput" type="text" placeholder="Company Email" class="form-control view font-12" value="Company Email">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label class="font-12">Contact No</label>
                                    <input id="departmentModalInput" type="text" placeholder="Contact No" class="form-control view font-12" value="Contact No">
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-3 ml-auto mx-0" id="edit">
                                        <button type="button" class="btn btn-success btn-block">Edit</button>
                                    </div>
                                    <div class="col-lg-3 ml-auto mx-0" id="submit" style="display: none;">
                                        <button type="button" class="btn btn-success btn-block">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Department Modal End -->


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
