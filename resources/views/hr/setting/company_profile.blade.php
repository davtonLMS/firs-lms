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
                            <h5 class="text-grey my-2 weight-semi-bold">Company Profile</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-10 mt-3 mb-5">
                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="company_name" class="text-grey small">Admin Name</label>

                                        <input type="text" class="form-control mb-2" disabled id="company_name" name="company_name" value="{{ $company->name }}">
                                        <label for="company_name" class="text-dim small weight-semi-bold text-italics">For your security, you cannot change your first name until you contact us on contact@davtonlms.com or 0700 113 911 966</label>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="email" class="text-grey small">Email</label>
                                        <input type="text" class="form-control mb-2" disabled id="email" name="email" value="{{ $company->email }}">

                                        <label for="email" class="text-dim small weight-semi-bold text-italics">For your security, you cannot change your first name until you contact us on contact@davtonlms.com or 0700 113 911 966</label>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="mobile_no" class="text-grey small">Phone Number</label>
                                        <input name="phone" type="tel" class="phone form-control element-block pl-5"  required value="{{ $company->phone }}">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="country_selector" class="text-grey small w-100">Location</label>
                                        <input class="form-control font-13" id="country_selector" type="text">
                                    </div>

                                    <div class="form-group col-md-6" id="show-state">
                                        <label class="control-label small w-100">State</label>
                                        <select
                                            onchange="toggleLGA(this);"
                                            name="state"
                                            id="state"
                                            class="form-control custom-select select2 font-12"
                                            style="height: 39px"
                                        >
                                            <option value="" selected="selected">- Select -</option>
                                            <option value="Abia">Abia</option>
                                            <option value="Adamawa">Adamawa</option>
                                            <option value="AkwaIbom">AkwaIbom</option>
                                            <option value="Anambra">Anambra</option>
                                            <option value="Bauchi">Bauchi</option>
                                            <option value="Bayelsa">Bayelsa</option>
                                            <option value="Benue">Benue</option>
                                            <option value="Borno">Borno</option>
                                            <option value="Cross River">Cross River</option>
                                            <option value="Delta">Delta</option>
                                            <option value="Ebonyi">Ebonyi</option>
                                            <option value="Edo">Edo</option>
                                            <option value="Ekiti">Ekiti</option>
                                            <option value="Enugu">Enugu</option>
                                            <option value="FCT">FCT</option>
                                            <option value="Gombe">Gombe</option>
                                            <option value="Imo">Imo</option>
                                            <option value="Jigawa">Jigawa</option>
                                            <option value="Kaduna">Kaduna</option>
                                            <option value="Kano">Kano</option>
                                            <option value="Katsina">Katsina</option>
                                            <option value="Kebbi">Kebbi</option>
                                            <option value="Kogi">Kogi</option>
                                            <option value="Kwara">Kwara</option>
                                            <option value="Lagos">Lagos</option>
                                            <option value="Nasarawa">Nasarawa</option>
                                            <option value="Niger">Niger</option>
                                            <option value="Ogun">Ogun</option>
                                            <option value="Ondo">Ondo</option>
                                            <option value="Osun">Osun</option>
                                            <option value="Oyo">Oyo</option>
                                            <option value="Plateau">Plateau</option>
                                            <option value="Rivers">Rivers</option>
                                            <option value="Sokoto">Sokoto</option>
                                            <option value="Taraba">Taraba</option>
                                            <option value="Yobe">Yobe</option>
                                            <option value="Zamfara">Zamafara</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="show-lga">
                                        <label class="control-label small w-100">LGA</label>
                                        <select
                                            name="lga"
                                            id="lga"
                                            class="form-control select2 custom-select select-lga font-12"
                                            style="height: 39px"
                                        >
                                        </select>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label for="address" class="text-grey small">Address</label>
                                        <input type="text" class="form-control mb-2" id="address" name="address" placeholder="Address">
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col-md-7 text-center text-md-left">
                                        <button type="submit" class="btn btn-green py-1 px-4 my-2 md-btn-block">Update Profile</button>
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
