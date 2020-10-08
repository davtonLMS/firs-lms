@extends('layouts.Admin')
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


            <div class="row mx-md-2 my-5">
                <div class="col-md-12">

                    <div class="row">
                        <div class="col-lg-12 my-2">
                            <p class="text-green text-uppercase mb-0">{{ $title ?? '' }}</p>
                        </div>
                    </div>

                    <div class="text-right my-3">
                        <a class="btn btn-green py-1 font-13" href="{{ url('team/add') }}" >Add Team</a>
                    </div>

                    <div class="card--dashboard">
                    </div>


                    <div class="card--dashboard p-3 mt-3">
                        <table id="leaderss" class="table-responsive-sm leaderss dataTables_wrappers table table-striped" style="width:100%">
{{--                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>--}}
                            <thead class="border-top--0">
                                <tr>
                                    <th class="text-dark text-center">#</th>
                                    <th class="text-dark">Name</th>
                                    <th class="text-dark select-filter">Position</th>
{{--                                    <th class="text-dark select-filter">Description</th>--}}
                                    <th class="text-dark select-filter">Image</th>
                                    <th class="text-dark" style="min-width: 100px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($team as $item)
                                <tr role="row" class="odd">
                                    <td class="sorting_1">{{ $i }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->link }}</td>
                                    <td><img src="{{ showImg($item->image) }}" alt="tag" style="height: 50px"></td>
                                    <td>
                                        <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline" data-toggle="modal" data-target="#edit-company">Manage</button>
                                        <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-caret-down"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item font-12" href="{{ url('team/edit/'.$item->id) }}">Edit</a>
                                            <a class="dropdown-item font-12" href="{{ url('delete/content/'.$item->id) }}" onclick="return confirm('are you sure?')">Delete</a>
                                        </div>
                                    </td>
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

@endsection
