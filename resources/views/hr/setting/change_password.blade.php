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
                                <img src="img/back_button.svg" alt="back button" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">Manage Password</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-10 mt-3 mb-5">
                            <form class="" action="" method="post">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="current_password" class="text-grey small">Enter current password</label>
                                        <input type="password" required class="form-control   mb-2" id="current_password" name="current_password" placeholder="">
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="new_password" class="text-grey small">Create new password</label>
                                        <input type="password" required class="form-control   mb-2" id="new_password" name="password" placeholder="">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-5 mr-md-4">
                                        <label for="verify_password" class="text-grey small">Verify new Password</label>
                                        <input type="password" required class="form-control mb-2" id="verify_password" name="password_confirmation" placeholder="">
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col-md-7">
                                        <button type="submit" class="btn btn-green px-4 my-2 md-btn-block">Update</button>

                                        <button type="reset" class="btn btn-outline--green ml-md-4 px-4 my-2 md-btn-block">Cancel</button>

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
