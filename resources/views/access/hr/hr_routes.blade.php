@extends('layouts.Hr')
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

                        <nav></nav>
                        <div class="tab-content my-3 px-3" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-lg-2 my-2">
                                            <input type="text" id="searchbox" placeholder="Search Course" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                        </div>

{{--                                        <div class="col-lg-12">--}}
{{--                                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>--}}
{{--                                            <form id="filters-area" class="row justify-content-end">--}}
{{--                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                    <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">--}}
{{--                                                </div>--}}
{{--                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                    <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">--}}
{{--                                                </div>--}}
{{--                                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">--}}
{{--                                                    <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>--}}
{{--                                                </div>--}}
{{--                                            </form>--}}
{{--                                        </div>--}}
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="col-lg-3 my-4 text-right dropleft ml-auto">
                                        <a href="{{ url('hr/access/updateroute?updates=yes') }}" class="text-white btn btn-green btn-sm font-13 dropleft btn-block"  > Update Routes </a>
                                    </div>
                                </div>


                                @if(isset($routes) && $routes->count() == 0)
                                <div class="card--dashboard">
                                    <div class="px-4 py-5 mt-5 text-center d-nones">
                                        <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have no course added at the moment.</p>
                                        <p class="mb-0 font-weight-light font-13">Click “Add New Course” to create new course.</p>

                                        <a href="{{ url('hr/course/add') }}" class="btn btn-green my-4 md-btn-block font-12">Add Customized Course</a> or
                                        <a href="{{ url('hr/librarycourse') }}" class="btn btn-outline--green my-4 font-12 md-btn-block">Add Course From Library</a>
                                    </div>
                                </div>
                                @else

                                <div class="card--dashboard mt-4 p-3">
                                    <table id="courses" class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                        <button class="btn btn-primary float-right font-14 mb-3 export-table" >--}}
{{--                                            <i class="fa fa-file-code mr-1"></i> --}}
{{--                                            Export Table--}}
{{--                                        </button>--}}
                                        <thead class="border-top--0">
                                        <tr>
                                            <th>##</th>
                                            <th>Route Name</th>
                                            <th>Controller</th>
                                            <th>Method</th>
                                            <th>Description</th>
                                            <th class="disabled-sorting">Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($routes as $item)
                                            <tr>
                                                <td class="font-w600">{{ $item->id }}</td>
                                                <td class="font-w600">{{ $item->name }}</td>
                                            <!-- <td class="font-w600">{{ $item->key }}</td> -->
                                                <td class="">{{ $item->controller }}</td>
                                                <td class="d-none d-sm-table-cell">{{ $item->method }}</td>
                                                <td class="d-none d-sm-table-cell">{!! $item->description !!}</td>
                                                <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" href="{{ url('permission/edit/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>Edit Route
                                        </a>
                                        <a class="dropdown-item" href="{{ url('permission/assign/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>Assign Permission
                                        </a>
                                        <a class="dropdown-item" href="{{ url('permission/roles/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>View Role Access
                                        </a>
                                        <a class="dropdown-item" onclick="return confirm('Are you sure?');" href="{{ url('delete/route/'.$item->id) }}">
                                            <i class="fa fa-fw fa-trash"></i>Delete
                                        </a>
                                    </ul>
                                </span>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @endif

                            </div>

                        </div>

                    </section>
                </div>

            </div>
        </div>
    </div>


@endsection
