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

                        <nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Manage Community Groups</a>

                            </div>
                        </nav>
                        <div class="tab-content my-3 px-3" id="nav-tabContent">

                            <div class="tab-pane active" id="nav-path" role="tabpanel" aria-labelledby="nav-path-tab">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-2 my-2">
                                                <input type="text" id="searchbox-group" placeholder="Search Learning Path" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                            </div>



                                            <div class="col-lg-12 text-right dropleft ml-auto mb-3">
                                                <button   class="btn btn-outline--green my-4 font-12" data-toggle="modal" data-target="#path-Modal">+ Create Group</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>



                                <table id="learning_path" class="data_table leaders dataTables_wrapper table table-striped" style="width:100%">

                                    <thead class="border-top--0">
                                    <tr>
                                        <th class="text-dark text-center">#</th>
                                        <th class="text-dark">Name</th>
                                        <th class="text-dark">Slug</th>
                                        <th class="text-dark group-filter">Posts</th>
                                        <th class="text-dark">Created On</th>
                                        <th class="text-dark" style="min-width: 100px">ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($groups as $lea)
                                        <tr>
                                        <td class="">{{ $i }}</td>
                                        <td class="text-">{{ $lea->name }}</td>
                                            <td class="text-">{{ $lea->slug }}</td>
                                            <td class="text-">{{ 0 }}</td>
{{--                                        <td class="text-">Stage</td>--}}
                                        <td class="text-">{{ date('Y-m-d', strtotime($lea->created_at)) }}</td>
                                        <td class="text-" style="min-width: 100px">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 editGroupModal" data-id="{{ $lea->id }}" data-name="{{ $lea->name }}" data-toggle="modal">Edit</a>
                                                <a class="dropdown-item font-12" href="{{ url('delete/community_groups/'.$lea->id) }}" onclick="return confirm('Are you sure? Deleting this record will delete all attached levels, courses and staff')">Delete</a>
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

    <!-- group Modal -->
    <div class="modal fade" id="path-Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Create Interest Group</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="" name="name" type="text" placeholder="" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-lg-3 ml-auto mx-0 mt-5">
                                <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  path End -->


    <!-- Edit group path Modal -->
    <div class="modal fade" id="editInterestGroup" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Interest Group</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ url('hr/communitygroup/edit') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input required id="grp_name" name="name" type="text" placeholder="Name" class="form-control">
                                <input id="grp_id" name="id" type="hidden" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 ml-auto mx-0 mt-5">
                                <button type="submit" class="btn btn-success btn-sm btn-block mt-5">Edit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Learning path End -->
@endsection
