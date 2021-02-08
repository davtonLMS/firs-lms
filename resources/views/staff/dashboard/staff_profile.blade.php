@extends('layouts.Staff')
@section('content')
    <div id="content">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 mt-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/setting') }}">
                                <img src="{{ asset('hr/img/back_button.png') }}" alt="go back" class="img-fluid"/> Back</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mx-md-2">

            <div class="col-md-3 my-3">
                <div class="card--dashboard profile-height-default">
                    <div class="">
                        <form class="" action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="text-center" style="background: linear-gradient(180deg, #D7D7D7 25.21%, rgba(215, 215, 215, 0.2) 66.13%, rgba(164, 164, 164, 0) 100%); height: ; border-radius: 9px 9px 0px 0px;">
                                    <img src="{{ $image }}" class="img-fluid border-0" id="logo_placeholder" style="border-radius: 9px 9px 0px 0px;" />
                            </div>

                            <div class="px-2 text-center mt-3">
                                <div class="upload-btn-wrapper">
                                    <button class="btn btn-green font-11 py-1 px-3 mb-2">Upload Photo</button>
                                    <input id="logo_image" name="image" type="file" />
                                </div>


                                <div class="row my-3">
                                    <div class="font-12 col-lg-7 text-lg-left">Date Added:</div>
                                    <div class="font-12 col text-md-right">{{ date('d-m-Y', strtotime($user->created_at)) }}</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-8 text-lg-left">Courses:</div>
                                    <div class="font-12 col text-md-right">{{ $assigned_course }}</div>
                                </div>
{{--                                <div class="row my-3">--}}
{{--                                    <div class="font-12 col-lg-8 text-lg-left">Certificates:</div>--}}
{{--                                    <div class="font-12 col text-md-right">12</div>--}}
{{--                                </div>--}}
                                <div class="row my-3">
                                    <div class="font-12 col-lg-8 text-lg-left">Status:</div>
                                    <div class="font-12 col text-md-right">{{ $status }}</div>
                                </div>
                                <div class="row my-3">
                                    <div class="font-12 col-lg-5 text-lg-left">Department:</div>
                                    <div class="font-12 col-lg-7 text-md-right">{{ $department }}</div>
                                </div>
                            </div>

{{--                        </form>--}}
                    </div>
                </div>
            </div>

            <div class="col-md-8 my-3">
                <div class="card--dashboard profile-height-default">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">My Profile</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-12 mt-3 mb-5">
{{--                            <form class="">--}}
                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="first_name" class="text-grey small">First Name</label>
                                        <input type="text" class="form-control mb-2" id="first_name" name="firstname" value="{{ $user->firstname }}">
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="last_name" class="text-grey small">Last Name</label>
                                        <input type="text" class="form-control mb-2" id="last_name" name="lastname" value="{{ $user->firstname }}" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="staff_id" class="text-grey small">Staff ID</label>
                                        <input type="text" class="form-control mb-2" id="staff_id" name="staff_id" value="{{ $user->staffid }}" disabled>
                                    </div>                                            <div class="form-group col-md-5">
                                        <label for="email" class="text-grey small">Email</label>
                                        <input type="text" class="form-control mb-2" id="email" name="email" value="{{ $user->email }}" >
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="mobile_number" class="text-grey small">Mobile Number</label>
                                        <input type="text" class="form-control mb-2" id="mobile_number" name="phone" value="{{ $user->phone }}">
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="gender" class="text-grey small">Select Gender</label>
                                        <select type="text" class="custom-select mb-2 font-12" id="gender" name="gender_id" >
                                            <option value="">Select Gender</option>
                                            @foreach($gender as $item)
                                            <option @if($user->gender_id == $item->id) {{ 'selected="selected"' }} @endif value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col-md-7">
                                        <button type="submit" class="btn btn-green font-14 my-2 md-btn-block">Update Changes</button>

                                        <button type="reset" class="btn btn-outline--green font-14 ml-md-4 px-4 width-150 my-2 md-btn-block">Cancel</button>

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
