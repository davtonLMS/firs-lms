@extends('layouts.Hr')
@section('content')
@php
use Carbon\Carbon;
$today = now()->format('Y-m-d');
@endphp
<div id="content">
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>
    <div class="row mx-md-2 my-5">
        <div class="col-md-12">
            <div class="d-flex">
                <div class="col-8">
                    <p class="text-grey text-uppercase font-13">
                        <a href="{{ url()->previous() }}">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back to courses" class="img-fluid" /> Back
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-12 my-2">
            <div class="row">
                <div class="col-lg-12 my-2">
                    <div class="row">
                        <div class="col-lg-6">
                            <p class="text-green text-uppercase mb-0 modal-title text-left mx-auto">MARKED ATTENDANCE</p>
                        </div>
                    </div>
                    <div class="card--dashboard mt-4">
                        <section id="tabs" class="project-tab">
                            <nav>
                                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-dash nav-item nav-link @if($staff_tab == true) active @endif text-uppercase weight-semi-bold py-3" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Approved Attendance</a>
                                    <a class="nav-item nav-link text-uppercase @if($group_tab == true) active @endif weight-semi-bold py-3" id="nav-other-tab" data-toggle="tab" href="#nav-other" role="tab" aria-controls="nav-other" aria-selected="false">Pending Attendance</a>
                                </div>
                            </nav>
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade px-4 @if($staff_tab == true) show active @endif " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="staff" class="staff_table data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                                            <!-- <div class="row text-center mb-3">
                                                <div class="col-lg-3 col-md-4 col-sm-6 mx-auto mb-2">
                                                    <form action="" method="get">
                                                        <input name="s" type="text" placeholder="Search Staff Name" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" style="height: 35px;" />
                                                    </form>
                                                </div>
                                            </div> -->

                                            <hr>
                                            <thead class="border-top--0">
                                                <tr>
                                                    <th class="text-dark text-center">#</th>
                                                    <th class="text-dark">Course Title</th>
                                                    <th class="text-dark">No. of Attendance Marked Present </th>
                                                    <th class="text-dark">Date of Training</th>
                                                    <th class="text-dark">Date of Approval</th>
                                                    <th class="text-dark">Action</th>

                                                </tr>
                                            </thead>
                                            <tbody id="staffArea">
                                                @foreach($approved as $approve)
                                                @php
                                                    $trainingDate = Carbon::parse($approve->start_date)->format('d, M Y');
                                                    $approvalDate = Carbon::parse($approve->date_of_approval)->format('d, M Y');
                                                @endphp
                                                <tr>
                                                    <td class="">{{ $i }}</td>
                                                    <td class="">{{ $approve->title }}</td>
                                                    <td class="">{{ $approve->approved_count }}</td>
                                                    <td class="">{{ $trainingDate }}</td>
                                                    <td class="">{{ $approvalDate }}</td>
                                                    <td class="">
                                                        <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Options <i class="fa fa-caret-down"></i>
                                                        </a>
                                                        <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item font-12 " href="{{ url('hr/training-calender/approved/'.$approve->trainingcalender_id .'/'.$approve->id) }}">View Approved Attendees</a>
                                                        </div>
                                                    </td>

                                                </tr>
                                                <?php $i++; ?>
                                                @endforeach
                                            </tbody>
                                            {{ $approved->links() }}

                                        </table>
                                    </div>

                                </div>
                                <div class="tab-pane fade px-4 @if($group_tab == true) show active @endif" id="nav-other" role="tabpanel" aria-labelledby="nav-other-tab">

                                    <div class="card--dashboard mt-4 p-3">
                                        <table id="staff_group" class="staff_table data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">
                                            <hr>
                                            <thead class="border-top--0">
                                                <tr>
                                                    <th class="text-dark">#</th>
                                                    <th class="text-dark">Course Title</th>
                                                    <th class="text-dark group-filter">No. of Attendance Marked Present</th>
                                                    <th class="text-dark group-filter">Date of Training</th>
                                                    <th class="text-dark" style="min-width: 100px">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pending_approval as $pending)
                                                @php
                                                    $trainingDate = Carbon::parse($pending->start_date)->format('d, M Y');
                                                @endphp
                                                <tr>

                                                    <td class="">{{ $i }}</td>
                                                    <td class="">{{ $pending->title }}</td>
                                                    <td class="">{{ $pending->pending_approval_count }}</td>
                                                    <td class="">{{ $trainingDate }}</td>
                                                    <td class="">
                                                        <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Options <i class="fa fa-caret-down"></i>
                                                        </a>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item font-12 " href="{{ url('hr/training-calender/pendingapproval/'.$pending->trainingcalender_id .'/'.$pending->id) }}">View Pending Approval Attendance </a>
                                                            <!-- <a class="dropdown-item font-12 " href="">Approve Attendance </a>
                                                            <a class="dropdown-item font-12 text-danger ">Delete Attendance</a> -->
                                                        </div>
                                                    </td>
                                                    </td>

                                                </tr>
                                                <?php $i++; ?>
                                                @endforeach
                                            </tbody>
                                            {{ $pending_approval->links() }}
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection