@extends('layouts.CompanyAdmin')
@section('content')
            <div id="content">
                <div class="dasboard-top-wrapper">

                </div>
                <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
                    <div class="container-fluid">
                        <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                            <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                        </button>
                    </div>
                </nav>

                <div class="row mx-md-1 mt-4">
                    <div class="col-md-12">

                        <div class="row">

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="{{ url('company') }}">
                                    <div class="step-cards step-card--green">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Companies</p>
                                            <p class="mb-0 text-white--dim">You have {{ $company_count ?? 0 }} companies.</p>
                                            <img src="{{ asset('admin/img/department_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Companies</button>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 px-md-2 my-3">
                                <a href="{{ url('courses') }}">
                                    <div class="step-cards step-card--blue">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Courses</p>
                                            <p class="mb-0 text-white--dim">You have {{ $courses_count ?? 0 }} courses.</p>
                                            <img src="{{ asset('admin/img/courses_card.png') }}" class="img-fluid position-absolute card-image" />
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Courses</button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-4 px-md-2 my-3">
                                <a href="{{ url('staffs') }}">
                                    <div class="step-cards step-card--green">
                                        <div class="px-3 pt-4 pb-2 position-relative">
                                            <p class="weight-semi-bold font-35 text-white mb-0 mt-4">Staff</p>
                                            <p class="mb-0 text-white--dim">You have {{ $staff_count ?? 0 }} staff.</p>
                                            <!-- <img src="{{ asset('admin/img/staff_card.png') }}" class="img-fluid position-absolute card-image" /> -->
                                            <button class="btn btn-white mt-1 font-12 py-1">Manage Staff</button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
{{--                    <div class="col-md-4 px-md-2 my-3">--}}
{{--                        <a href="{{ url('reports') }}">--}}
{{--                            <div class="step-cards step-card--orange">--}}
{{--                                <div class="px-3 pt-4 pb-2 position-relative">--}}
{{--                                    <p class="weight-semi-bold font-35 text-white mb-0 mt-1">Revenue</p>--}}
{{--                                    <img src="{{ asset('admin/img/learning_group.png') }}" class="img-fluid position-absolute card-image" />--}}
{{--                                    <button class="btn btn-card--green mt-2 font-12 py-1">View Revenue</button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                    </div>--}}
                </div>
       </div>
@endsection
