@extends('layouts.Staff')
@section('content')
    <!-- Page Content  -->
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
                    <div class="col px-0 my-3">
                        <a href="{{ url('sf/webinar') }}" class="text-grey" class="font-13">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back
                        </a>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div>
                        <div style="background: rgba(196, 196, 196, 0.14);">
                            <div class="row">
                                <div class="col-lg-9">
                                    <div class="p-4">
                                        <h5>{{ $webinar->name }} </h5>
                                        <p class="text-muted small mb-1">{{ date('d M Y',strtotime($webinar->date)).' | '.$webinar->speaker }}</p>
                                        <p class="font-12">{{ $webinar->speaker_bio }}</p>

                                        <p>
                                            <a href="#" data-name="Johnny Bravo" data-bio="Johnny Bravo is a very good copper"
                                               class="font-14 font-weight-500 text-green about-speaker">By {{ $webinar->speaker }}</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-4">

                            <div class="row">
                                <div class="col-lg-8">
                                    <h6 class="mt-3">Description </h6>

                                    <p class="font-14">{{ $webinar->description }}</p>

                                    @if($webinar->date == date('Y-m-d'))
                                    <div class="mb-3">
                                        <a class="btn btn-green font-12 px-4 btn-block" href="{{ url('webinar/register/'.$webinar->slug) }}" >Join Now</a>
                                    </div>
                                        @endif
                                </div>
                                <div class="col-lg-4 d-none d-md-block mt-2">

                                    <div class="course_detail_right">
                                        <div class="course_detail_img" style="background-image: url({{ asset($webinar->image) }}); border-radius: 10px; height: 180px">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="about-speaker" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title speaker-name"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="speaker-bio"></p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form action="jhkjhkj" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Invite Users</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-lg-8 select2-webinar">
                            <select class="js-example-basic-single w-100 contact check1" name="state" id="select-contact"  multiple="multiple">
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group col-lg-4">
                            <div class="custom-control custom-checkbox mt-2">
                                <input type="checkbox" class="custom-control-input" id="check1">
                                <label class="custom-control-label" for="check1">Invite all staff</label><br >
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 ml-auto mx-0">
                            <button type="button" class="btn btn-success btn-block">Save/Pay</button>
                        </div>
                    </div>
            </form>
        </div>
    </div>
    </div>

@endsection
