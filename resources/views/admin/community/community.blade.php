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
                            <span class="text-green text-uppercase mb-0">Blog</span>
                        </div>

                        <div class="col-lg-2 my-2">
                            <input type="text" id="searchbox" placeholder="Search user" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                        </div>

                        <div class="col-lg-12">
                            <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                            <form id="filters-area" class="row justify-content-end">
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="sd" class="datepicker w-100 form-control font-13 form-border-default"  type="text" placeholder="From Date:">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                    <input required name="ed" class="datepicker  w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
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

                                        <a onclick="return confirm('Are you sure')" href="{{ url('export/community') }}" class="btn btn-primary float-right font-14 mb-3 export-table" >
                                            <i class="fa fa-file-code mr-1"></i> Export Table
                                        </a>
                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark select-filter">User</th>
                                            <th class="text-dark">Post</th>
                                            <th class="text-dark">Images</th>
                                            <th class="text-dark">Replies</th>
                                            <th class="text-dark">Date Posted</th>
                                            <th class="text-dark">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($community as $item)
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td>{{ $item->user->firstname.' '.$item->user->lastname }} </td>
                                                    <td>{{ $item->content }}</td>
                                                    <td>
                                                        @if(is_object($item->images))
                                                            {!! '<a href="'.url('community/images/'.$item->id).'">View Images('.count($item->images).')</a>' !!}
                                                        @endif</td>
                                                    <td>
                                                        @if(is_object($item->replies))
                                                            {!! '<a href="'.url('community/replies/'.$item->id).'">View Replies('.count($item->replies).')</a>' !!}
                                                        @endif
                                                    </td>
                                                    <td>{{ date('Y-m-d h:i:s', strtotime($item->created_at)) }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
                                                                Action <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu">

                                                                <li>
                                                                    <a
                                                                        href="{{ url('delete/community/'.$item->id) }}"
                                                                        onclick="return confirm('Are you sure?');"
                                                                    >Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>

                                            @php $i++; @endphp
                                        @endforeach
                                        </tbody>
                                        {{ $community->links() }}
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
