@extends('layouts.Hr')
@section('content')
        <style type="text/css">
            .collapsible-link::before {
                content: '';
                width: 14px;
                height: 2px;
                background: #333;
                position: absolute;
                top: calc(50% - 1px);
                right: 1rem;
                display: block;
                transition: all 0.3s;
            }

            /* Vertical line */
            .collapsible-link::after {
                content: '';
                width: 2px;
                height: 14px;
                background: #333;
                position: absolute;
                top: calc(50% - 7px);
                right: calc(1rem + 6px);
                display: block;
                transition: all 0.3s;
            }

            .collapsible-link[aria-expanded='true']::after {
                transform: rotate(90deg) translateX(-1px);
            }

            .collapsible-link[aria-expanded='true']::before {
                transform: rotate(180deg);
            }

            button.dropdown-toggle::after{
                position: relative;
                margin: 10px 0 5px;
                right: 0px !important;
            }

        </style>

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
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url()->previous() }}">
                                <img src="{{ asset('hr/img/back_button.png') }}" alt="go back" class="img-fluid" /> Back
                            </a>
                        </p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col">
                            <h6 class="text-green my-2 font-weight-light">{{ $course->name }} </h6>
                        </div>
                    </div>
                    <div class="row">
                        <!-- <div class="col-md-4 border-right pr-0">
                            <div class="px-3 text-enter border-bottom">
                                <p class="my-2 font-13">Selected Course Topics </p>
                            </div>


                            <div class="border-bottom backgrond-muted question_detail">
                                <div class="px-3 position-relative">
                                    <p class="py-2 mb-0 font-13 weight-semi-bold">Project Management Professional (PMP) </p>
                                </div>

                                <div class="border-top pt-2 question_info_2">
                                    <div class="px-3">
                                        <p class="mb-3 font-13 text-muted">Course Document(s)</p>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/xls.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/pdf.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/xls.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                    </div>
                                    <div class="px-3 mb-3">
                                        <a href="staff_quiz.html" class="btn btn-green btn-sm font-12">Take Quiz</a>
                                    </div>
                                </div>
                            </div>

                            <div class="border-bottom backgrond-muted question_detail">
                                <div class="px-3 position-relative">
                                    <p class="py-2 mb-0 font-13 weight-semi-bold">Project Management Professional (PMP) </p>
                                </div>

                                <div class="border-top pt-2 question_info_2">
                                    <div class="px-3">
                                        <p class="mb-3 font-13 text-muted">Course Document(s)</p>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/xls.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/pdf.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                        <div class="px-3 col-lg-4 text-center">
                                            <img src="img/xls.svg" class="img-fluid" />
                                            <p class="small my-2 text-center"><a href="#" class="">Download</a></p>
                                        </div>
                                    </div>
                                    <div class="px-3 mb-3">
                                        <a href="staff_quiz.html" class="btn btn-green btn-sm font-12">Take Quiz</a>
                                    </div>
                                </div>
                            </div>


                        </div> -->



                        <div class="col-lg-4 mx-auto">
                            <!-- Accordion -->
                            <div id="accordionExample" class="accordion shadow">

                                @if(is_object($modules))
                                    <?php $mo = 0; ?>
                                    @foreach($modules as $mod)
                                    <!-- Accordion item 1 -->
                                    <div class="card">
                                        <div id="heading{{ $mod->id }}" class="card-header bg-white shadow-sm border-0">
                                            <h6 class="mb-0">
                                                <a href="#" data-toggle="collapse" data-target="#collapse{{ $mod->id }}" aria-expanded="true" aria-controls="collapse{{ $mod->id }}" class="d-block position-relative text-dark text-uppercase collapsible-link py-2 font-16">{{ $mod->name }}</a>
                                            </h6>
                                        </div>
                                        <div id="collapse{{ $mod->id }}" aria-labelledby="heading{{ $mod->id }}" data-parent="#accordionExample" class="collapse @if($mo == 0){{ 'show' }} @endif">
                                                @if($mod->topics->count() > 0)
                                                <ul class="list-unstyled px-4 py-2">
                                                    @foreach($mod->topics as $top)
                                                        <li class="py-2 border-bottom">
                                                                <a id="@if(is_object($top->pryResource)) {{ $top->pryResource->content }} @endif" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                                    <i class="fa fa-play mr-3"></i>
                                                                    <span>{{ $top->name }}</span>
                                                                </a>

                                                                @if($top->resources->count() > 0)
                                                                    <div class="text-right py-2">
                                                                    <div class="btn-group ml-auto">
                                                                        <button type="button" class="btn btn-outline-dark py-1 font-13">Resources</button>
                                                                        <button type="button" class="btn btn-outline-dark py-1 font-13 dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                            <span class="sr-only">Toggle Dropdown</span>
                                                                        </button>
                                                                        <div class="dropdown-menu dropdown-menu-right" style="min-width: 250px!important">
                                                                            @foreach($top->resources as $res)
                                                                                <a id="{{ $res->content }}" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">
                                                                                    <span>{{ $res->name }}</span>
                                                                                </a>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                <div>

                                                                @endif

                                                        </li>
                                                    @endforeach
                                            </ul>
                                            @endif
                                        </div>
                                    </div>
                                        <?php $mo++; ?>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="px-1 mt-3">
                                <div>
                                    <div class="">
                                        <iframe class="vid-player" src="{{ $primary_content->content ?? '' }}" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"></iframe>
                                    </div>
                                    <!-- <video
                                           id="vid1"
                                           class="video-js vjs-default-skin"
                                           controls
                                           autoplay
                                           width="640" height="350"
                                           data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", "src": "https://www.youtube.com/watch?v=xjS6SftYQaQ"}] }'
                                           >
                                    </video> -->

                                    <h6 class="mt-4 text-dark">{{ $course->name }} </h6>

                                    <p class="text-muted font-13">3,650,368 views • Uploaded {{ date('F d, Y', strtotime($course->created_at)) }}</p>

                                    <div class="d-flex flex-column flex-lg-row mt-4">
                                        <div class="col-lg-2">
                                            <img src="{{ asset('hr/img/user.png') }}" class="img-fluid" alt="user name" />
                                        </div>

                                        <div class="col-lg-10">
                                            <div class="form-row">
                                                <div class="form-group col-lg-12 mb-0">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control rounded-0 comment_input" id="" placeholder="Add pubilc comment...">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-4 text-right">
                                                <button class="btn btn-outline--green font-12 my-2 md-btn-block px-5 text-uppercase ">Cancel</button>
                                                <button class="btn btn-green font-12 px-4 text-uppercase ml-lg-3 my-2 md-btn-block">Comment</button>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="mt-4 text-dark">670 Comments</h6>
                                    <div class="d-flex flex-column flex-lg-row my-4">
                                        <div class="col-lg-2">
                                            <img src="{{ asset('hr/img/user.png') }}" class="img-fluid" alt="user name" />
                                        </div>

                                        <div class="col-lg-10">
                                            <h6 class="text-dark">Bella Henz <span class="font-12">2 hrs Ago</span> </h6>
                                            <p class="text-muted font-13">Can’t wait, I’ve been using the visualizer</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Notification Modal-->
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-left text-green">Notifications</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>

                <div class="onboarding-content with-radient px-3 pt-3">

                    <div class="row">
                        <div class="col-lg-2">
                            <img src="img/notify.png" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                    <hr class="mb-3 mt-0" />
                    <div class="row">
                        <div class="col-lg-2">
                            <img src="img/notify.png" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
