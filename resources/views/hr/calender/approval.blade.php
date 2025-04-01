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
                            <p class="text-green text-uppercase mb-0 modal-title text-left mx-auto">Marked Attendees for {{$training->title}}</p>
                        </div>
                        <div class="col-lg-2"></div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mt-1">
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