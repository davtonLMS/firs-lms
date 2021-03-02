@extends('layouts.Admin')
@section('content')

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

                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Subscription</a>

                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-path-tab" data-toggle="tab" href="#nav-path" role="tab" aria-controls="nav-path" aria-selected="false">COURSES</a>

                                <a class="nav-item nav-link text-uppercase weight-semi-bold py-3" id="nav-cat-tab" data-toggle="tab" href="#nav-cat" role="tab" aria-controls="nav-cat" aria-selected="false">WEBINAR</a>
                            </div>
                        </nav>
                        <div class="tab-content my-3 px-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-2 my-2">
                                                <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                            </div>

                                            <div class="col-lg-12">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form id="filters-area" class="row justify-content-end">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="sd" class="datepicker w-100 form-control font-13 form-border-default" required type="text" placeholder="From Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="ed" class="datepicker  w-100 form-control font-13 form-border-default" required type="text" placeholder="To Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="card--dashboard mt-4 p-3">
                                    <table id="courses" class="table-responsive-lg leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Company</th>
                                            <th class="text-dark select-filter">Payment Plan</th>
                                            <th class="text-dark">Amount Paid</th>
                                            <th class="text-dark">Date Paid</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($sub_transaction as $sub)
                                            <tr>
                                                <td class="text-dark text-center">{{ $i }}</td>
                                                <td class="text-dark select-filter">
                                                    {{ $sub->company->name }}
                                                </td>
                                                <td class="text-dark select-filter">{!! $sub->plan->min_staff . ' - ' .$sub->plan->max_staff . '/' . money_price($sub->cost) !!} </td>
                                                <td class="text-dark">{!! money_price($sub->amount) !!}</td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($sub->created_at)) }}</td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    {{ $sub_transaction->links() }}
                                </div>

                            </div>

                            <div class="tab-pane fade" id="nav-path" role="tabpanel" aria-labelledby="nav-path-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-3 my-2">
                                                <input type="text" id="searchbox-group" placeholder="Search Learning Path" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                            </div>

                                            <div class="col-lg-12">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form id="filters-group" class="row justify-content-end">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="sd" required class="datepicker w-100 form-control font-13 form-border-default" id="min-group" type="text" placeholder="From Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="ed" required class="datepicker w-100 form-control font-13 form-border-default" id="max-group" type="text" placeholder="To Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="card--dashboard mt-4 p-3">
                                    <table id="learning_path" class="leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Company</th>
                                            <th class="text-dark select-filter">Course Title</th>
                                            <th class="text-dark select-filter">License Count</th>
                                            <th class="text-dark">Amount Paid</th>
                                            <th class="text-dark">Date Paid</th>
                                        </tr>
                                        <tbody>
                                            @foreach($course_transaction as $cou)
                                                <tr>
                                                    <td class="text-dark text-center">{{ $j }}</td>
                                                    <td class="text-dark select-filter">{{ $cou->company->name }}</td>
                                                    <td class="text-dark select-filter">
                                                        {{ $cou->course->name }}
                                                    </td>
                                                    <td class="text-dark select-filter">
                                                        {{ $cou->staff_count }}
                                                    </td>
                                                    <td class="text-dark">{!! money_price($cou->amount) !!}</td>
                                                    <td class="text-dark">{{ date('Y-m-d', strtotime($cou->created_at)) }}</td>
                                                </tr>
                                                <?php $j++; ?>
                                            @endforeach
                                        </tbody>

                                    </table>
                                    {{ $course_transaction->links() }}
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-cat" role="tabpanel" aria-labelledby="nav-cat-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="">
                                            <div class="col-lg-2 my-2">
                                                <input type="text" id="searchbox-cat" placeholder="Search Category" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                            </div>

                                            <div class="col-lg-12">
                                                <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                                <form id="filters-cat" class="row justify-content-end">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="sd" required class="datepicker w-100 form-control font-13 form-border-default" id="min-cat" type="text" placeholder="From Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <input name="ed" required class="datepicker w-100 form-control font-13 form-border-default" id="max-cat" type="text" placeholder="To Date:">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                                        <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                                <div class="card--dashboard mt-4 p-3">
                                    <table id="categories" class="leaders table-responsive-lg dataTables_wrapper table table-striped" style="width:100%">

                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">Company</th>
                                            <th class="text-dark select-filter">Webinar Title</th>
                                            <th class="text-dark">Amount Paid</th>
                                            <th class="text-dark">Date Paid</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($webinar_transaction as $web)
                                            <tr>
                                                <td class="text-dark text-center">{{ $k }}</td>
                                                <td class="text-dark select-filter">{{ $web->company->name }}</td>
                                                <td class="text-dark select-filter">
                                                    {{ $web->webinar->name }}
                                                </td>
                                                <td class="text-dark select-filter">
                                                    {{ $web->staff_count ?? '' }}
                                                </td>
                                                <td class="text-dark">{!! money_price($web->amount) !!}</td>
                                                <td class="text-dark">{{ date('Y-m-d', strtotime($web->created_at)) }}</td>
                                            </tr>
                                            <?php $k++; ?>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    {{ $webinar_transaction->links() }}
                                </div>
                            </div>
                        </div>

                    </section>
                </div>

            </div>
        </div>
    </div>

@endsection
