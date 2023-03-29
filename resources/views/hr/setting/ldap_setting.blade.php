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
                            <a href="{{ url('hr/setting') }}" class="font-13">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="back button" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">Set LDAP Settings</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-10 mt-3 mb-5">
                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="company_name" class="text-grey small">Host</label>

                                        <input type="text" class="form-control mb-2" id="company_name"  name="host" value="{{ @$setting->host }}">
                                        <label for="company_name" class="text-dim small weight-semi-bold text-italics"></label>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="email" class="text-grey small">Port</label>
                                        <input type="text" class="form-control mb-2" id="email" name="port" value="{{ @$setting->port }}">

                                        <label for="email" class="text-dim small weight-semi-bold text-italics"></label>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="mobile_no" class="text-grey small">BASE DN</label>
                                        <input name="base_dn" type="text" class="form-control mb-2"  required value="{{ @$setting->basedn }}">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="address" class="text-grey small">Username</label>
                                        <input type="text" class="form-control mb-2" id="address" name="username" value="{{ @$setting->username }}" placeholder="Set Admin Username Here">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="address" class="text-grey small">Password</label>
                                        <input type="password" class="form-control mb-2" id="address" name="password" value="{{ @$setting->password }}" placeholder="Set Admin Password Here">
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
