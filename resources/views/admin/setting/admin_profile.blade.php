@extends('layouts.Admin')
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

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">Admin Profile</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-10 mt-3 mb-5">
                            <form class="" method="post" action="" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="company_name" class="text-grey small">Admin Name</label>

                                        <input type="text" class="form-control mb-2" disabled name="company_name" value="{{ $user->firstname ?? '' }}">
                                        <label for="company_name" class="text-dim small weight-semi-bold text-italics">For your security, you cannot change your first name until you contact us on contact@davtonlms.com or 0700 113 911 966</label>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="email" class="text-grey small">Email</label>
                                        <input type="text" class="form-control mb-2" disabled id="email" name="email" value="{{ $user->email ?? '' }}">

                                        <label for="email" class="text-dim small weight-semi-bold text-italics">For your security, you cannot change your first name until you contact us on contact@davtonlms.com or 0700 113 911 966</label>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="mobile_no" class="text-grey small">Phone Number</label>
                                        <input name="phone" value="{{ $user->phone ?? '' }}" type="tel" class="phone form-control"  required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="country_selector" class="text-grey small w-100">Country</label>
                                        <select name="country_id" id="country" class="form-control select2 font-12" style="height: 39px">
                                            <option value="" selected="selected">- Select -</option>
                                            @foreach($country as $cou)
                                                <option
                                                    @if(is_object($user))
                                                        @if($user->country_id == $cou->id)
                                                            {{ 'selected="selected"' }}
                                                        @endif
                                                    @endif
                                                    value="{{ $cou->id }}">{{ $cou->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="show-state">
                                        <label class="control-label small w-100">State</label>
                                        <select onchange="toggleLGA(this);" name="state_id"
                                            id="state"
                                            class="form-control custom-select select2 font-12" style="height: 39px">
                                            <option value="" selected="selected">- Select -</option>
                                            @foreach($state as $st)
                                                <option
                                                    @if(is_object($user))
                                                        @if($user->state_id == $st->id)
                                                            {{ 'selected="selected"' }}
                                                        @endif
                                                    @endif


                                                    value="{{ $st->id }}">{{ $st->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="show-lga">
                                        <label class="control-label small w-100">LGA</label>
                                        <input type="text" class="form-control mb-2" name="lga" placeholder="LGA" value="{{ $user->lga ?? '' }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label for="address" class="text-grey small">Address</label>
                                        <input type="text" class="form-control mb-2" id="address" name="address" placeholder="Address" value="{{ $user->address ?? '' }}">
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col-md-7 text-center text-md-left">
                                        <button type="submit" class="btn btn-green py-1 px-4 my-2 md-btn-block">Update</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
