@extends('layouts.Hr')
@section('content')

@php
use Carbon\Carbon;
$today = now()->format('Y-m-d');
@endphp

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
                    <div class="col-lg-12 px-3 mb-3">
                        <span class="text-green text-uppercase">Webinar</span>
                    </div>

                    <div class="col-lg-2 my-2">
                        <input type="text" id="searchbox" placeholder="Search Webinar" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                    </div>

                    <div class="col-lg-12">
                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                        <form id="filters-area" class="row justify-content-end">
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <input required name="sd" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="From Date:">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <input required name="ed" class="inputdatepicker w-100 form-control font-13 form-border-default" type="text" placeholder="To Date:">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-right my-3">
                    <button class="btn btn-green py-1 font-13" type="button" data-toggle="modal" data-target="#compose">Create Webinar</button>
                </div>


                @if(isset($webinar) && $webinar->count() == 0)
                <div class="card--dashboard">
                    <div class="px-4 py-5 mt-5 text-center d-nones">
                        <img src="{{ asset('admin/img/sad.png') }}" class="img-fluid mt-5" />
                        <p class="mb-0 mt-3 font-weight-light font-13">You currently have no webinar at the moment.</p>
                        <p class="mb-0 font-weight-light font-13">Click “Create Webinar" to create a new webinar.</p>

                        <button type="button" class="btn btn-green my-4" data-toggle="modal" data-target="#compose">Create Webinar</button>
                    </div>
                </div>
                @else
                <div class="card--dashboard mt-4 p-3">
                    <table class="data_table table-responsive-xl leaders dataTables_wrapper table table-striped" style="width:100%">
                        <a href="{{ url('hr/export/webinar') }}" onclick="return confirm('Are you sure?')" class="btn btn-primary float-right font-14 mb-3 export-table"><i class="fa fa-file-code mr-1"></i> Export Table</a>
                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">Webinar</th>
                                <th class="text-dark select-filter">Medium</th>
                                <th class="text-dark">Date</th>
                                <th class="text-dark">Time</th>
                                {{-- <th class="text-dark d-none">Status</th>--}}
                                <th class="text-dark select-filter">Participant</th>
                                <th class="text-dark">Date Created</th>
                                <th class="text-dark" style="min-width: 100px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($m =0; $m<count($webinar); $m++ )
                                <?php $web = $webinar[$m]; ?>
                                <tr>
                                <td class=" text-center">{{ $i }}</td>
                                <td>{{ $web->name }}</td>
                                <td>{{ $web->medium->name ?? '' }}</td>
                                <td>{{ $web->date }}</td>
                                <td>{{ $web->start_time.' - '.$web->end_time }}</td>
                                {{-- <td class="d-none">Status</td>--}}
                                <td>{{ $web->participants }}</td>
                                <td>{{ date('Y-m-d', strtotime($web->created_at)) }}</td>
                                <td style="min-width: 100px">
                                    <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline adminEditWebinar"
                                        data-id="{{ $web->id }}"
                                        data-name="{{ $web->name }}"
                                        data-link="{{ $web->link }}"
                                        data-date="{{ $web->date }}"
                                        data-start_time="{{ $web->start_time }}"
                                        data-end_time="{{ $web->end_time }}"
                                        data-cost="{{ $web->cost }}"
                                        data-participants="{{ $web->participants }}"
                                        data-speaker="{{ $web->speaker }}"
                                        data-speaker_bio="{{ $web->speaker_bio }}"
                                        data-description="{{ $web->description }}">Edit Detail</button>
                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-caret-down"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        {{-- <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#webinar">Edit</a>--}}
                                        <a class="dropdown-item font-12" href="{{ url('hr/webinar/invitees/'.$web->slug) }}">View Invitees</a>
                                        <!-- <a class="dropdown-item font-12" href="{{ url('hr/webinar/registrants/'.$web->slug) }}">View Registrants</a> -->
                                        <a class="dropdown-item font-12" href="{{ url('hr/webinar/attendees/'.$web->slug) }}">View Attendees</a>
                                        <!-- <a class="dropdown-item font-12" href="#">Disable</a> -->
                                        <a class="dropdown-item font-12" href="{{ url('hr/webinar/delete/'.$web->id) }}" onclick="return confirm('Are you sure, You want to proceed?')" onclick="return confirm('Are you sure?')">Delete</a>

                                    </div>
                                </td>
                                </tr>
                                <?php $i++; ?>
                                @endfor

                        </tbody>
                    </table>

                </div>
                @endif

            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ url('hr/webinar/add') }}" method="post" class="modal-content" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="companyId" name="companyId" value="{{$company->id}}">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create Webinar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="col-lg-12 mb-2">
                        <nav class="nav-chaningBg">
                            <div class="nav nav-fill" id="nav-tab" role="tablist">
                                <a class="nav-dash nav-item nav-link active  weight-semi-bold" id="nav-home-tab" data-toggle="tab" href="#nav-single-staff" role="tab" aria-controls="nav-single-staff" aria-selected="true" style="border-radius:10px">Add a single staff</a>

                                <a class="nav-item nav-link weight-semi-bold" id="nav-other-tab" data-toggle="tab" href="#nav-category" role="tab" aria-controls="nav-category" aria-selected="false" style="border-radius:10px">Add Staff by Category</a>
                            </div>
                        </nav>
                    </div>

                    <div class="col-lg-12 py-3">
                        <div class="tab-content my-1" id="nav-tabContent">

                            <div class="tab-pane fade show active px-3" id="nav-single-staff" role="tabpanel" aria-labelledby="nav-single-staff-tab">
                                <div class="row">
                                    <div class="form-group col-lg-9 select2-webinar">
                                        <select class="custom-select select-search-staff-user" name="staffs[]" id="select-contact" multiple="multiple">
                                            {{--@foreach($staffs as $item)
                                            <option value="{{ $item->id }}"> {{ $item->firstname.' '.$item->lastname }}</option>
                                            @endforeach--}}
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3">
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" name="send_to_all" value="yes" class="custom-control-input" id="check1">
                                            <label class="custom-control-label" for="check1">Send to all Staff</label><br>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane fade  px-3" id="nav-category" role="tabpanel" aria-labelledby="nav-category-tab">
                                <div class="">
                                    <div class="form-group row mt-2">
                                        <div class="form-group col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-4 col-4">
                                                    <div class="custom-checkky m-1" data-target="#category-view">
                                                        <span>Office/Department</span>
                                                        <input type="checkbox" class="select-tick">
                                                    </div>

                                                    <div class="mt-3" id="category-view" class="toggle-view" style="display: none;">
                                                        <select multiple class="custom-select select2" name="department[]" style="width: 100%; height: 40px !important" id="select-department">
                                                            <option value="">Select Office/Department</option>
                                                            {{-- @foreach($department as $dept)
                                                            <option value="{{ $dept->id }}">{{ $dept->name }}
                                                            @if(is_object($dept->staff))
                                                            ({{ $dept->staff->count() }})
                                                            @endif
                                                            </option>
                                                            @endforeach--}}
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-4">
                                                    <div class="custom-checkky m-1" data-target="#subsidiary-view">
                                                        <span>Job Title</span>
                                                        <input type="checkbox" class="select-tick">
                                                    </div>

                                                    <div class="mt-3" id="subsidiary-view" class="toggle-view" style="display: none;">
                                                        <select multiple class="custom-select select2" name="subsidiary[]" style="width: 100%; height: 40px !important" id="select-subsidiary">
                                                            <option value="">Select Job title</option>
                                                            {{-- @foreach($subsidiary as $subs)
                                                            <option value="{{ $subs->id }}">{{ $subs->name }}
                                                            @if(is_object($subs->staff))
                                                            ({{ $subs->staff->count() }})
                                                            @endif
                                                            </option>
                                                            @endforeach--}}
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-4 ">
                                                    <div class="custom-checkky m-1" data-target="#division-view">
                                                        <span>Group</span>
                                                        <input type="checkbox" class="select-tick">
                                                    </div>

                                                    <div class="mt-3" id="division-view" class="toggle-view" style="display: none;"> <select multiple class="custom-select select2" name="division[]" style="width: 100%; height: 40px !important" id="select-division">
                                                            <option value="">Select Group</option>
                                                            {{-- @foreach($division as $div)
                                                            <option value="{{ $div->id }}">{{ $div->name }}
                                                            @if(is_object($div->staff))
                                                            ({{ $div->staff->count() }})
                                                            @endif
                                                            </option>
                                                            @endforeach--}}
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group col-lg-9 select2-cat">
                        <input name="tag" type="text" placeholder="Tag" class="form-control">
                    </div>
                    <div class="form-group col-lg-5">
                        <input name="name" id="departmentModalInput" type="text" placeholder="Webinar Title" class="form-control">
                    </div>
                    <div class="form-group col-lg-4">
                        <input id="departmentModalInput" type="text" name="link" placeholder="Webinar Link" class="form-control">
                    </div>
                    <div class="form-group col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="medium" id="exampleRadios1" value="zoom" checked>
                            <label class="form-check-label" for="exampleRadios1">
                                Zoom
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="medium" id="exampleRadios2" value="microsoft-team">
                            <label class="form-check-label" for="exampleRadios2">
                                Microsoft Teams
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="medium" id="exampleRadios2" value="google-meet">
                            <label class="form-check-label" for="exampleRadios2">
                                Google Meet
                            </label>
                        </div>
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Webinar Date</label>
                        <input id="departmentModalInput" min="{{ $today }}" type="date" name="date" placeholder="Webinar Date" class="form-control " required>

                    </div>
                    <div class="form-group col-lg-4">
                        <label>Webinar Start Time</label>
                        <input type="time" name="start_time" placeholder="Webinar Start Time" class="form-control" required>
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Webinar End Time</label>
                        <input type="time" name="end_time" placeholder="Webinar End Time" class="form-control" required>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-group mb-3 col-sm-12 px-0">
                            <input id="departmentModalInput" type="number" name="participants" placeholder="Maximum Number of Participant" class="form-control w-100 mb-3">

                            {{-- <div class="input-group-prepend">--}}
                            {{-- <span class="input-group-text">&#x20A6;</span>--}}
                            {{-- </div>--}}
                            {{-- <input type="text" class="form-control cost check2" name="cost" placeholder="Price per user" aria-label="Amount (to the nearest naira)">--}}
                            {{-- <div class="input-group-append">--}}
                            {{-- <span class="input-group-text">.00</span>--}}
                            {{-- </div>--}}

                            {{-- <div class="custom-control custom-checkbox mt-2 ml-2">--}}
                            {{-- <input type="checkbox" name="free_webinar" value="yes" class="custom-control-input" id="check2">--}}
                            {{-- <label class="custom-control-label" for="check2">Free Webinar</label><br >--}}
                            {{-- </div>--}}
                        </div>
                        <textarea name="description" id="departmentModalInput" type="text" placeholder="Description about webinar" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="custom-file-container" data-upload-id="myUploader">

                            <label class="custom-file-container__custom-file">
                                <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                <input type="file" name="image" class="custom-file-container__custom-file__custom-file-input" accept="*" required>
                                <span class="custom-file-container__custom-file__custom-file-control"></span>
                            </label>

                            <div class="col--5 custom-file-container__image-preview">
                                <label>
                                    <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image">
                                        <img src="{{ asset('admin/img/close-button.svg') }}" class="img-fluid" style="width: 22px;" />
                                    </a>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12" id="webinar-speaker-wrapper">
                        <div class="row">
                            <div class="form-group col-lg-4">
                                <div class="input-group mb-3 col-sm-12 px-0">
                                    <input id="departmentModalInput" name="speaker[1]" type="text" placeholder="Enter Speaker's Name" class="form-control w-100 mb-3">
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <textarea name="speaker_bio[1]" id="departmentModalInput" type="text" placeholder="Enter Speaker's Bio" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group col-lg-2">
                                <button type="button" class="btn btn-success btn-block" id="webinar-speakeradd">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                        <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 ml-auto mx-0">
                        <button type="submit" class="btn btn-success btn-block">Create</button>
                    </div>
                </div>
        </form>
    </div>
</div>
</div>

<!-- Edit Webinar Modal -->
<div class="modal fade" id="editWebinar" tabindex="-1" role="dialog" aria-labelledby="dept-Modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ url('hr/webinar/edit') }}" method="post" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Webinar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-lg-6 select2-cat">
                        <input name="tag" type="text" placeholder="Tag" class="form-control" id="web_tag">
                    </div>
                    <div class="form-group col-lg-6">
                        <input name="webinar_id" id="web_id" type="hidden">
                        <input name="name" id="web_name" type="text" placeholder="Webinar Title" class="form-control">
                    </div>
                    <div class="form-group col-lg-12">
                        <input id="departmentModalInput" type="text" id="web_link" name="link" placeholder="Webinar Link" class="form-control">
                    </div>

                    <div class="form-group col-lg-4">
                        <input id="web_date" type="date" name="date" placeholder="Webinar Date" class="form-control " required>
                    </div>
                    <div class="form-group col-lg-4">
                        <input id="web_start_time" type="time" name="start_time" placeholder="Webinar Start Time" class="form-control" required>
                    </div>
                    <div class="form-group col-lg-4">
                        <input id="web_end_time" type="time" name="end_time" placeholder="Webinar End Time" class="form-control" required>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-group mb-3 col-sm-12 px-0">
                            <input id="web_participants" type="number" name="participants" placeholder="Maximum Number of Participant" class="form-control w-100 mb-3">

                            <div class="input-group-prepend">
                                <span class="input-group-text">&#x20A6;</span>
                            </div>
                            <input type="text" id="web_cost" class="form-control cost check2" name="cost" placeholder="Price per user" aria-label="Amount (to the nearest naira)">
                            <div class="input-group-append">
                                <span class="input-group-text">.00</span>
                            </div>

                            <div class="custom-control custom-checkbox mt-2 ml-2">
                                <input type="checkbox" name="free_webinar" value="yes" class="custom-control-input" id="check2">
                                <label class="custom-control-label" for="check2">Free Webinar</label><br>
                            </div>
                        </div>
                        <textarea name="description" id="web_description" type="text" placeholder="Description about webinar" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="custom-file-container" data-upload-id="myUploader2">

                            <label class="custom-file-container__custom-file">
                                <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                <input type="file" name="image" class="custom-file-container__custom-file__custom-file-input" accept="*" required>
                                <span class="custom-file-container__custom-file__custom-file-control"></span>
                            </label>

                            <div class="col--5 custom-file-container__image-preview">
                                <label>
                                    <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image">
                                        <img src="{{ asset('admin/img/close-button.svg') }}" class="img-fluid" style="width: 22px;" />
                                    </a>
                                </label>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group col-lg-6">
                        <div class="input-group mb-3 col-sm-12 px-0">
                            <input id="web_speaker" name="speaker" type="text" placeholder="Enter Speaker's Name" class="form-control w-100 mb-3">
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <textarea name="speaker_bio" id="web_speaker_bio" type="text" placeholder="Enter Speaker's Bio" class="form-control" rows="3"></textarea>
                    </div> -->
                    <div class="text-end my-2">
                        <button type="button" class="btn btn-secondary" id="edit-add-speaker">
                            Add Speaker
                        </button>
                    </div>
                    <div class="col-lg-12" id="edit-webinar-speaker-wrapper">

                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-3 ml-auto mx-0">
                        <button type="submit" class="btn btn-success btn-block">Save</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Webinar Modal End -->


@endsection