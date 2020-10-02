@extends('layouts.Hr')
@section('content')

    <!-- Page Content  -->
    <div id="content">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <!-- <div class="row mx-md-2 mt-5">
            <div class="col-md-8">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-green text-uppercase font-16">Subscription & Billing</p>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="row mx-md-2 my-2">

            <div class="col-md-12 my-5">
                <p class="text-green text-uppercase font-15">Payment Method</p>
                <div class="w-100 text-right mb-3">
                    <a href="add_payment.html" class="btn btn-green font-12">Add New Credit Card</a>
                </div>
                <table id="" class="table-responsive-sm leaders dataTables_wrapper table table-striped">
                    <thead>
                    <tr>
                        <th scope="col">Payment Card</th>
                        <th scope="col">Billing Address</th>
                        <th scope="col">Invoice Address</th>
                        <th scope="col">Status</th>
                        <th scope="col"></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-bottom">
                        <td style="width: 20%">Visa **95</td>
                        <td style="width: 30%">Adeola Haruna 1A, Hughes Avenue, Alagomeji, Yaba, Lagos, 110001, NG</td>
                        <td style="width: 30%">Adewale Ayuba Plot 3A, Olumuyiwa Street, Off Babington Ashaye Cresent, Omole Phase 1, Lagos, Nigeria.</td>
                        <td style="width: 10%">Active</td>
                        <td style="width: 10%">
                            <a href="edit_payment.html"><i class="fa fa-edit mr-3 text-muted"></i></a>
                            <a href="#"><i class="fa fa-trash text-muted"></i></a>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-md-12">
                <p class="text-green text-uppercase font-15">Invoice</p>
                <div class="row">
                    <div class="col-lg-2 mb-2">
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

                                <div class="px-4 py-5 mt-5 text-center position-relative d-none"> <img src="img/sad.png" class="img-fluid mt-5" />
                                    <p class="mb-0 mt-3 font-weight-light font-13">You currently have no member of staff at the moment.</p>
                                    <p class="mb-0 font-weight-light font-13">Click Upload Trainer to add new members.</p> <img src="img/Arrow.png" alt="pointer to add staff button" class="position-absolute arrow_position d-none d-lg-block" />
                                </div>

                                <table id="table_id" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                    <thead class="border-top--0">
                                    <tr>
                                        <th class="text-dark text-center">#</th>
                                        <th class="text-dark select-filter">Status</th>
                                        <th class="text-dark select-filter">Invoice Total</th>
                                        <th class="text-dark">Invoice Date</th>
                                        <th class="text-dark">Due Date</th>
                                        <th class="text-dark" style="min-width:100px;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!--Notification Modal-->
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-left text-green">Notifications</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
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
