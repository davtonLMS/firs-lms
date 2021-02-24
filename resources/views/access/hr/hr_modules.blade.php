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
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="col-lg-3 my-4 text-right dropleft ml-auto">
                                        <a href="#" class="text-white btn btn-green btn-sm font-13 dropleft btn-block" data-toggle="modal" data-target="#single-modal"> >Add Module  </a>
                                    </div>
                                </div>


                                @if(isset($routes) && $routes->count() == 0)
                                    <div class="card--dashboard">
                                        <div class="px-4 py-5 mt-5 text-center d-nones">
                                            <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no access module added at the moment.</p>
                                            <p class="mb-0 font-weight-light font-13">Click “Add New Module” to create new module.</p>

                                            <a href="#" data-toggle="modal" data-target="#single-modal" class="btn btn-green my-4 md-btn-block font-12">Add Module</a>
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
                                                <th>S/No</th>
                                                <th>Name</th>
                                                <th>Routes Count</th>
                                                <th>Role Access Count</th>
                                                <th class="disabled-sorting">Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($routes as $item)
                                                <tr>
                                                    <td class="font-w600">{{ $i }}</td>
                                                    <td class="font-w600">{{ $item->name }}</td>
                                                    <td class=" d-sm-table-cell">
                                                        @if(is_object($item->accessRoute))
                                                            {{ $item->accessRoute->count() }}
                                                        @endif
                                                    </td>
                                                    <td class=" d-sm-table-cell">
                                                        @if(is_object($item->routes))
                                                            {{ $item->routes->count() }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" href="{{ url('hr/access/edit/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>Edit
                                        </a>
                                        <a class="dropdown-item" href="{{ url('hr/access/assignroute/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>Map To Routes
                                        </a>
                                        <a class="dropdown-item" href="{{ url('hr/access/routes/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>View Routes
                                        </a>
                                        <a class="dropdown-item" onclick="return confirm('Are you sure?');" href="{{ url('delete/access/'.$item->id) }}">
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


    <!-- single staff upload Modal -->
    <div class="modal fade" id="single-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add Module</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal"/></span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('hr/access/add') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input type="text" required="required" name="name" class="form-control rounded-0" placeholder="Name" >
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-4 ml-auto mx-0">
                                <button class="btn btn-success font-14 btn-block" type="submit">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- single staff upload Modal End -->

@endsection
