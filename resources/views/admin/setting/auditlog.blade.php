@extends('layouts.Admin')
@section('content')
    <!-- Page Content  -->
    <div class="dasboard-top-wrapper"> </div>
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
                            <p class="text-green text-uppercase mb-0">Audit Trails</p>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                        </div>

{{--                        <div class="col-lg-12">--}}
{{--                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>--}}
{{--                            <form id="filters-area" class="row justify-content-end">--}}
{{--                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                    <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                    <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                    <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>--}}
{{--                                </div>--}}
{{--                            </form>--}}
{{--                        </div>--}}
                    </div>
                    <div class="card--dashboard mt-2">
                        <section id="tabs" class="project-tab">
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade show active px-3" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">User</th>
                                            <th class="text-dark">Event</th>
                                            <th class="text-dark select-filter">Auditable Model</th>
                                            <th class="text-dark select-filter">Old Values</th>
{{--                                            <th style="width: 50% !important;" class="text-dark select-filter">New Values</th>--}}
{{--                                            <th class="text-dark select-filter">IP</th>--}}
{{--                                            <th class="text-dark select-filter">User Device</th>--}}
                                            <th class="text-dark">DateTime</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach($audits as $item)
                                            <tr>
                                                <td class="text-center">{{ $i }}</td>
                                                <td class="">@if(is_object($item->user)) {{ $item->user->email }} @endif</td>
                                                <td class="">{{ $item->event }}</td>
                                                <td class="">{{ $item->auditable_type }}</td>
                                                <td class="">{{ $item->old_values }}</td>
{{--                                                <td class="">{{ $item->new_values }}</td>--}}
{{--                                                <td class="">{{ $item->ip_address }}</td>--}}
                                                <td class="">{{ date('Y-m-d H:i:s',strtotime($item->created_at)) }}</td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        </tbody>

                                        {{ $audits->links() }}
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
