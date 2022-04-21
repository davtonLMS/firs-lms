@extends('layouts.Hr')
@section('content')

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
                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-grey text-uppercase font-13">
                                <a href="{{ url()->previous() }}">
                                    <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back</a>
                            </p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-green text-uppercase">Edit Quiz Duration</p>
                        </div>
                    </div>

                    <div class="card--dashboard">
                        <div class="row">
                            <div class="col-md-5 border-right pr-0">
                                <div class="px-3 mt-4"></div>

                                <form action="" method="post">
                                    @csrf
                                <div class="form-group px-3 mt-4">
                                    <label>Total Quiz Duration(in seconds)</label>
                                    <input name="duration" type="number" class="form-control rounded-0" id="" placeholder="Enter Quiz Duration (in seconds)">
                                </div>


                                <div class="form-group px-3 mt-4">
                                    <button type="submit" class="btn btn-green font-12 px-4 text-uppercase ml-md-5">Save</button>
                                </div>
                                </form>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection
