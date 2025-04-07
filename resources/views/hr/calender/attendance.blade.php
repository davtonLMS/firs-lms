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
                            <p class="text-green text-uppercase mb-0 modal-title text-left mx-auto">{{$training->title}} attendees</p>
                        </div>
                        <div class="col-lg-3">
                            <a href="{{ url('hr/training-calender/markedattendance/'.$training->trainingcalender_id) }}" class="btn btn-outline--green font-13  btn-block"> View Submitted Attendance </a>

                        </div>
                        <div class="col-lg-3">
                            <button class="btn btn-green font-13  btn-block" id="toggle-card"> <i class="fa fa-check-square mr-1"></i> Mark Attendance </button>
                            <div class="card-8492" id="attendance-card" style="display: none;">
                                <div class="search-container-8492">
                                    <input class="search-input-8492" id="search-input-8492" type="text" placeholder="Search by Name or Email" />
                                </div>
                                <form action="{{ url('hr/mark-attendance-tmc') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="user-list-8492" id="user-list">
                                        @foreach($unmarked as $staff)
                                        <div class="list-item-8492"><input type="checkbox" name="attendance[]" value="{{$staff->id}}"/> {{ $staff->users->firstname }} {{ $staff->users->lastname }} ({{ $staff->users->gender->name }})</div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-outline--green font-13  btn-block" id="select-all-btn">Mark all student present</button>
                                    <button type="submit" class="btn btn-green font-13  btn-block">Submit Attendance</button>
                                </form>
                                <p class="excluded-text-8492" id="excluded-count"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mt-3">
            <div class="row">
                <hr>
                <div class="col-lg-12 py-3">
                    <div class="card--dashboard my-5">
                        <section id="tabs" class="project-tab">
                            <div class="tab-content my-3" id="nav-tabContent">
                                <div class="tab-pane fade show active px-3" id="nav-home-train" role="tabpanel" aria-labelledby="nav-home-tab">

                                    <table id="users" class="table-responsive-sm leaders dataTables_wrapper table table-striped" style="width:100%">
                                        <thead class="border-top--0">
                                            <tr>

                                                <th class="text-dark text-center">#</th>
                                                <th class="text-dark">Staff First Name </th>
                                                <th class="text-dark select-filter">Staff Last Name </th>
                                                <th class="text-dark">Email Address</th>
                                                <th class="text-dark">Gender</th>
                                                <th class="text-dark" style="min-width: 100px">Attendance Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="modal-tc-list">
                                            @foreach($staffs as $staff)
                                            <tr>

                                                <td class="">{{ $i }}</td>
                                                <td class="">{{ $staff->users->firstname }}</td>
                                                <td class="">{{ $staff->users->lastname }}</td>
                                                <td class="">{{ $staff->users->email }}</td>
                                                <td class="">{{ $staff->users->gender->name }}</td>
                                                <td class="">
                                                    @if($staff->attendance == 1)
                                                        <span class="text-success">Present</span>
                                                    @elseif($staff->attendance == 2)
                                                        <span class="text-warning">Awaiting Approval</span>
                                                    @elseif($staff->attendance == 3)
                                                        <span class="text-danger">Absent</span>
                                                    @else
                                                        <span class="text-secondary">Awaiting</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $staffs->links() }}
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