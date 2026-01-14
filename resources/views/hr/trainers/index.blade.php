@extends('layouts.Hr')
@section('content')
<div id="content">

    <div class="position-relative"></div>
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"> <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
        </div>
    </nav>
    <div class="row mx-md-2 my-5 ">
        <div class="col-md-12">
            <div class="row">
                <div class="col-lg-12 my-2">
                    <div class="row">
                        <div class="col-lg-6">
                            <p class="text-green text-uppercase mb-0">Trainers</p>
                        </div>
                        <div class="col-lg-4">

                        </div>
                        <div class="col-lg-2">
                            <a href="{{ url('hr/trainers/add') }}" class="btn btn-green font-13  btn-block"> <i class="fa fa-plus"></i> Add Trainer </a>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-lg-12 mt-2">
                            <form action="{{ url('hr/trainers') }}" method="get" class="row justify-content-end">
                                <div class="col-lg-4 col-md-4 mb-2">
                                    <input name="search_trainer" type="text" placeholder="Search Trainer"
                                        value="{{ request('search_trainer') }}"
                                        class="form-control form-control-sm font-13 form-border-default bg-trans"
                                        style="height: 40px;" />
                                </div>
                                <div class="col-lg-2 col-md-4 mb-2">
                                    <input name="expertise" type="text" placeholder="Search Expertise"
                                        value="{{ request('expertise') }}"
                                        class="form-control form-control-sm font-13 form-border-default bg-trans"
                                        style="height: 40px;" />
                                </div>
                                <div class="col-lg-2 col-md-4 mb-2">
                                    <select class="custom-select select2 filter font-14 w-100" name="job_title">
                                        <option value="">Job Title</option>
                                        <option value="Data Scientist" {{ request('job_title') == 'Data Scientist' ? 'selected' : '' }}>Data Scientist</option>
                                        <option value="Software Engineer" {{ request('job_title') == 'Software Engineer' ? 'selected' : '' }}>Software Engineer</option>
                                        <option value="Product Manager" {{ request('job_title') == 'Product Manager' ? 'selected' : '' }}>Product Manager</option>
                                        <option value="UX Designer" {{ request('job_title') == 'UX Designer' ? 'selected' : '' }}>UX Designer</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-4 mb-2">
                                    <input name="date_added"
                                        class="inputdatepicker w-100 form-control font-13 form-border-default"
                                        type="text"
                                        placeholder="Date Added:"
                                        value="{{ request('date_added') }}">
                                </div>

                                <div class="col-lg-2 col-md-4 mb-2">
                                    <button type="submit" class="btn btn-green font-13 w-100" style="min-width: 110px;height: 39px">
                                        <i class="fa fa-search mr-1"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="trainersGrid">
                @forelse($trainers as $trainer)
                <div class="col-md-3 mt-3">
                    <div class="card border-0 shadow-sm h-100 trainer-card"
                        style="cursor: pointer;"
                        onclick="window.location='{{ url('hr/trainers', $trainer->id) }}'">
                        <div class="card-body text-center">
                            <div class="mx-auto mb-3" style="width: 120px; height: 120px;">
                                @if($trainer->photo)
                                <img src="{{ asset( $trainer->photo) }}"
                                    class="rounded-circle w-100 h-100"
                                    style="object-fit: cover;"
                                    alt="{{ $trainer->name }}">
                                @else
                                <div class="rounded-circle w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                    <span class="fs-2 text-muted fw-bold">
                                        {{ strtoupper(substr($trainer->name, 0, 2)) }}
                                    </span>
                                </div>
                                @endif
                            </div>
                            <h5 class="card-title mb-1">{{ $trainer->name }}</h5>
                            <p class="card-text text-muted small">{{ $trainer->job_title }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center">No trainers found.</div>
                </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $trainers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<style>
    .trainer-card {
        transition: transform 0.2s;
    }

    .trainer-card:hover {
        transform: translateY(-5px);
    }
</style>