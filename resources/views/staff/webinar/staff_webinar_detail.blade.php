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
                                    <h5>{{ $webinar->name }} ({{ $webinar->tags }}) </h5>
                                    <p class="text-muted small mb-1"> <span class="bold-and-color">Meeting Date</span> : {{ date('d M Y',strtotime($webinar->date))}} |
                                    @foreach($webinar->speaker as $speaker)
                                        {{ $speaker }}@if (!$loop->last), @endif
                                    @endforeach
                                    </p>
                                    <p class="font-12"><span class="bold-and-color">Speaker bio</span> : 
                                    @foreach($webinar->speaker_bio as $bio)
                                        {{ $bio }}@if (!$loop->last), @endif
                                    @endforeach
                                    </p>
                                    <p class="font-12"> <span class="bold-and-color"> Start time</span> : {{ $webinar->start_time }}</p>
                                    <p class="font-12 "> <span class="bold-and-color"> End time</span> : {{ $webinar->end_time }}</p> 

                                    <p>
                                        <a href="#" data-name="Johnny Bravo" data-bio="Johnny Bravo is a very good copper"
                                            class="font-14 font-weight-500 text-green about-speaker">By    
                                            @foreach($webinar->speaker as $speaker)
                                                {{ $speaker }}@if (!$loop->last), @endif
                                            @endforeach
                                </a>
                                    </p>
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
                                <div class="row">
                                    <div class="col-lg-2">
                                        
                                        @if($webinar->medium->name == 'Zoom') 
                                        <div class="mb-3">
                                            <svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="48" height="48" rx="8" fill="#2D8CFF" />
                                                <path d="M32.5 23.1L37 19.85V28.15L32.5 24.9V29C32.5 30.1 31.6 31 30.5 31H18.5C17.4 31 16.5 30.1 16.5 29V19C16.5 17.9 17.4 17 18.5 17H30.5C31.6 17 32.5 17.9 32.5 19V23.1Z" fill="white" />
                                            </svg>
                                        </div>
                                        @endif

                                        @if($webinar->medium->name == 'Google Meet')
                                        <div class="mb-3">
                                            <svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M17 14H29V19L34 14H39C40.1 14 41 14.9 41 16V32C41 33.1 40.1 34 39 34H34L29 29V34H17C15.9 34 15 33.1 15 32V16C15 14.9 15.9 14 17 14Z" fill="#34A853" />
                                                <path d="M29 19L34 14V34L29 29V19Z" fill="#4285F4" />
                                            </svg>
                                        </div>
                                        @endif

                                        @if($webinar->medium->name == 'Microsoft Team')
                                        <div class="mb-3">
                                            <svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                                <path fill="#5059C9" d="M20 14H34C35.1 14 36 14.9 36 16V32C36 33.1 35.1 34 34 34H20C18.9 34 18 33.1 18 32V16C18 14.9 18.9 14 20 14Z" />
                                                <path fill="#7B83EB" d="M38 18H40C41.1 18 42 18.9 42 20V28C42 29.1 41.1 30 40 30H38V18Z" />
                                                <text x="23" y="30" font-size="10" fill="white" font-family="Arial, sans-serif" font-weight="bold">T</text>
                                            </svg>

                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-3">
                                            <a class="btn btn-green font-12 px-4 btn-block" href="{{ url($webinar->link) }}">Join Now</a>
                                        </div>
                                    </div>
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
                        <select class="js-example-basic-single w-100 contact check1" name="state" id="select-contact" multiple="multiple">
                            <option></option>
                        </select>
                    </div>
                    <div class="form-group col-lg-4">
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="check1">
                            <label class="custom-control-label" for="check1">Invite all staff</label><br>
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