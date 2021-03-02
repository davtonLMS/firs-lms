@extends('layouts.Admin')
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
                            <span class="text-green text-uppercase mb-0">Invoices</span>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                        </div>

                        <div class="col-lg-12">
                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                            <form id="filters-area" class="row justify-content-end">
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input name="sd" required class="datepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input name="ed" required class="datepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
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
                                            <th class="text-dark select-filter">Company</th>
                                            <th class="text-dark">Invoice Date</th>
                                            <th class="text-dark">Amount Due</th>
                                            <th class="text-dark">Due Date</th>
                                            <th class="text-dark select-filter">Status</th>
                                            <th class="text-dark" style="min-width:100px;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($invoice as $inv)
                                            <tr>
                                                <td class="text-dark text-center">{{ $i }}</td>
                                                <td class="text-dark select-filter">{{ $inv->company->name }}</td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($inv->created_at)) }}</td>
                                                <td class="text-dark">{{ money_price($inv->amount) }}</td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($inv->enddate)) }}</td>
                                                <td class="text-dark select-filter">{{ $inv->status->name }}</td>
                                                <td class="text-dark" style="min-width:100px;">
                                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Action <i class="fa fa-caret-down"></i>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item font-12" href="{{ url('invoice/view/'.$inv->id) }}" target="_blank">View Invoice</a>
{{--                                                        <a class="dropdown-item font-12" href="#">Paid</a>--}}
{{--                                                        <a class="dropdown-item font-12" href="#">Unpaid</a>--}}
                                                    </div>
                                                </td>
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
@endsection
