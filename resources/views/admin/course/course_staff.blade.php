@extends('layouts.Admin')
@section('content')
    <!-- Page Content  -->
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
                        <div class="tab-content my-3 px-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-lg-2 my-2">
                                            <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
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
                                </div>

{{--                                <div class="text-right">--}}
{{--                                    <div class="col-lg-3 my-4 text-right ml-auto">--}}
{{--                                        <button class="text-white btn btn-green btn-sm font-13 btn-block"  data-toggle="modal" data-target="#assign_staff"> Assign New Staff</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="courses" class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">
                                            <thead class="border-top--0">
                                            <tr>
                                                <th class="text-dark text-center">#</th>
                                                <th class="text-dark">Full Name</th>
                                                <th class="text-dark select-filter">Department</th>
                                                <th class="text-dark">Email</th>
                                                <th class="text-dark" style="min-width: 100px">ACTION</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($staff as $item)
                                                @if(is_object($item))
                                                <tr>
                                                    <td class="">{{ $i }}</td>
                                                    <td class="">{{ $item->user->firstname.' '.$item->user->lastname }}</td>
                                                    <td class="">
                                                        @if(is_object($item->user->department))
                                                            {{ $item->user->department->name }}
                                                        @endif
                                                    </td>
                                                    <td class="">{{ $item->user->email }}</td>
                                                    <td class="" style="min-width: 100px">
                                                        <a class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline"  href="{{ url('delete/course_user/' . $item->id) }}" onclick="return confirm('Are you sure')">Delete</a>
                                                    </td>
                                                </tr>
                                                @endif
                                                <?php $i++; ?>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                            </div>

                        </div>

                    </section>
                </div>

            </div>
        </div>
    </div>

@endsection
