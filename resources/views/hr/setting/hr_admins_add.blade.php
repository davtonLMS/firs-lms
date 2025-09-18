@extends('layouts.Hr')
@section('content')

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
                    <div class="col px-0">
                        <p class="text-grey text-uppercase">
                            <a href="{{ url('hr/admins') }}" class="font-13">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="back button" class="img-fluid" /> Back
                            </a>
                        </p>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-green text-uppercase">ADMINS</p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="px-4 pt-4">
{{--                        <h5 class="font-weight-bold">Adeyemi Inc.  Admin</h5>--}}
                        <p class="small">You can invite a new user to access your DavtonLMS account. Only give access to people you trust, since users can see your information and other users data. Learn more about all user types and what they can do.</p>
                    </div>
                    <hr class="my-0" />
                    <div class="px-4">
                        <h6 class="font-weight-bold"></h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="mt-3 font-weight-bold">Give staff access to certain features.</h6> </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <form action="" method="post">
                                    @csrf
{{--                                    <div class="form-row">--}}
{{--                                        <div class="form-group col-lg-10">--}}
{{--                                            <label for="role" class="small text-green text-uppercase">User Role</label>--}}
{{--                                            <select class="custom-select custom-select-sm" id="role_option">--}}
{{--                                                <option value="HR">HR</option>--}}
{{--                                                <option value="Reviewer">Reviewer</option>--}}
{{--                                            </select>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    <div class="form-row">
                                        <div class="form-group col-lg-10">
                                            <label for="firstname" class="small">Name</label>
                                            <input type="text" class="form-control form-control-sm" placeholder="Name" name="firstname">
                                        </div>

                                        <div class="form-group col-lg-10">
                                            <label for="email" class="small">Email</label>
                                            <input type="email" class="form-control form-control-sm" id="email" placeholder="name@example.com" name="email">
                                        </div>

                                        {{--<div class="form-group col-lg-10">
                                            <select name="staffids[]" id="" class="custom-select select2 select-search-staff-user" multiple style="width:100%" data-placeholder="Select Staff">
                                                <option value="">Select staff</option>
                                                @foreach($staffs as $staff)
                                                    <!-- <option value="{{ $staff->id }}" >
                                                        {{ str_starts_with($staff->name, 'tenant.hr.') ? substr($staff->name, 10) : $staff->name }}
                                                    </option> -->
                                                    <option value="{{ $staff->id }}">
                                                        {{ $staff->firstname . ' '. $staff->lastname }}
                                                    </option>

                                                @endforeach
                                                
                                            </select>
                                        </div>--}}
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-lg-10">
                                            <select name="access_id[]" id="" class="select2" multiple style="width:100%" data-placeholder="Assign access points here">
                                                <option value="">Please select</option>
                                                @foreach($access as $item)
                                                    <!-- <option value="{{ $item->id }}" >
                                                        {{ str_starts_with($item->name, 'tenant.hr.') ? substr($item->name, 10) : $item->name }}
                                                    </option> -->
                                                    <option value="{{ $item->id }}">
    {{ $item->display_label }}
</option>

                                                @endforeach
                                                
                                            </select>

                                        </div>
                                    </div>

                                    <div class="form-row mt-4">
                                        <div class="form-group col-lg-10 text-md-left text-center">
{{--                                            <button class="btn btn-success px-4 mt-2 md-btn-block">Approve Admin</button>--}}
                                            <button class="btn btn-success px-4 mt-2 md-btn-block" id="close" type="submit">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-lg-4">

                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection
