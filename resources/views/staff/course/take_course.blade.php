@extends('layouts.StaffCourse')
@section('content')
@php
$isPdf = Str::endsWith($primary_content, '.pdf');
@endphp
<!-- Page Content here  -->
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
                        <a href="{{ url('sf/course') }}">
                            <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a>
                    </p>
                </div>
            </div>

            <div class="card--dashboard">
                <div class="d-flex border-bottom justify-content-between px-3">
                    <div>
                        <h6 class="text-green my-2 font-weight-light">{{ $course->name }} </h6>
                    </div>
                    {{-- <div>--}}
                    {{-- <a class="btn btn-green" href="staff_quiz.html"><h6 class="my-0 font-weight-light font-14">Save Quiz</h6></a>--}}
                    {{-- </div>--}}

                    @if($showCompleteBtn == true)
                    <div>
                        <a class="btn btn-green"
                            onclick="return confirm('Clicking this button means you have completed this course')" href="{{ url('sf/course/complete/'.$course->slug) }}">
                            <h6 class="my-0 font-weight-light font-14">Click To Finish Course</h6>
                        </a>
                    </div>
                    @endif
                </div>
                <div class="row">


                    <div class="col-lg-4 mx-auto">
                        <!-- Accordion -->
                        <div id="accordionExample" class="accordion shadow">

                            @for($i=0; $i<count($modules); $i++)
                                <?php $mod = $modules[$i]; ?>
                                <!-- Accordion item 1 -->
                                <div class="card">
                                    <div id="heading{{ $mod->id }}" class="card-header bg-white shadow-sm border-0">
                                        <h6 class="mb-0">
                                            <a href="#" data-toggle="collapse"
                                                data-target="#collapse{{ $mod->id }}"
                                                aria-expanded="true"
                                                aria-controls="collapse{{ $mod->id }}"
                                                class="d-block position-relative text-dark text-uppercase collapsible-link py-2 font-16">{{ $mod->name }}</a>
                                        </h6>
                                    </div>
                                    <div id="collapse{{ $mod->id }}" aria-labelledby="heading{{ $mod->id }}" data-parent="#accordionExample" class="collapse @if($i == 0) show @endif">

                                        <ul class="list-unstyled px-4 py-2">
                                            @if(is_object($mod->topics))
                                            @foreach($mod->topics as $topic)
                                            <li class="py-2 border-bottom">

                                                <?php

                                                $categorySlug = '';

                                                if (is_object($topic->pryResource)) {
                                                    $resid = $topic->pryResource->id;
                                                    $pryResource = $topic->pryResource->content;
                                                    if (is_object($topic->pryResource->category)) {
                                                        $categorySlug = $topic->pryResource->category->slug;
                                                        if ($topic->pryResource->category->slug == 'text') {
                                                            $isPdf = Str::endsWith($topic->pryResource->content, '.pdf');
                                                            $pryResource = asset($topic->pryResource->content) . ($isPdf && $can_download != 1 ? '#toolbar=0' : '');
                                                        
                                                        } else {
                                                            $pryResource = $topic->pryResource->content;
                                                        }
                                                    }
                                                } else {
                                                    $resid = 0;
                                                    $pryResource = '';
                                                }
                                                ?>

                                                <a id="{{ $pryResource }}" data-resid="{{ $resid }}" data-cateoryType="{{ $categorySlug }}" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>{{ $topic->name }}</span>
                                                </a>

                                                @if(is_object($topic->resources))
                                                <div class="text-right py-2">
                                                    <div class="btn-group ml-auto">

                                                        <button type="button" class="btn btn-outline-dark py-1 font-13">Resources</button>
                                                        <button type="button" class="btn btn-outline-dark py-1 font-13 dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>

                                                        <div class="dropdown-menu dropdown-menu-right" style="min-width: 250px!important">

                                                            @foreach($topic->resources as $res)
                                                            <?php
                                                            $resContent = '';
                                                            if (is_object($res->category)) {
                                                                if ($res->category->slug == 'text') {
                                                                    $isPdf = Str::endsWith($res->content, '.pdf');
                                                                    $resContent = asset($res->content) . ($isPdf && $can_download != 1 ? '#toolbar=0' : '');
                                                                } else {
                                                                    $resContent = $res->content;
                                                                }
                                                            } else {
                                                                $resContent = $res->content;
                                                            }
                                                            ?>
                                                            <a id="{{ $resContent }}" data-resid="{{ $res->id }}" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">
                                                                <span>{{ $res->name }} </span>
                                                            </a>
                                                            @endforeach
                                                            {{-- <a id="https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">--}}
                                                            {{-- <span>Masters topic of the first module (Google Drive File)</span>--}}
                                                            {{-- </a>--}}
                                                            {{-- <a href="https://wtf.tw/ref/duckett.pdf" class="d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2" download target="_blank">--}}
                                                            {{-- <span>Downloadable resource of the first module</span>--}}
                                                            {{-- </a>--}}
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </li>
                                            @endforeach
                                            @endif


                                            @if(is_object($mod->quiz))
                                            @foreach($mod->quiz as $quiz)
                                            <li class="py-2 border-bottom">
                                                <a href="{{ url('sf/quiz/'.(int) $quiz->id.'/'.$course_user_id.'/'.$course->slug) }}" class="d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-clock mr-3"></i>
                                                    <span>{{ $quiz->name }}</span>
                                                </a>
                                            </li>
                                            @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                @endfor

                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="px-1 mt-3">
                            <div class="player-wrapper" style="position: relative;">

                                <a href="#" id="toggle_fullscreen" style="position: absolute;width: 100%;top: 11px;">
                                    <i class="fa fa-expand text-white font-weight-300 " style="position: absolute;top: 0;right: 15px;font-size: 45px;background: rgba(0,0,0,0.7);padding: 10px;"></i>
                                </a>


                                <div class="player" id="videoPlayer">
                                    @if($isPdf)
                                        @if($can_download == 1)
                                            <iframe class="sproutvideo-player"
                                                data-resource_id=""
                                                data-resume_time=""
                                                data-url="{{ $primary_content }}"
                                                data-user_id="{{ auth()->id() }}"
                                                data-course_user_id=""
                                                data-course_id=""
                                                data-company_id=""
                                                src="{{ $primary_content }}" height="400"
                                                style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"
                                                allow="fullscreen"
                                                allowfullscreen></iframe>
                                        @else

                                            <embed src="{{ $primary_content }}#toolbar=0" type="" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;" class="sproutvideo-player">
                                    
                                        @endif

                                    @else

                                    @if(is_object($primary_content))
                                        <iframe class="sproutvideo-player"
                                            data-resource_id="{{ $primary_content->id }}"
                                            data-resume_time="{{ $primary_content->progress ?? false }}"
                                            data-url="{{ $primary_content->content }}"
                                            data-user_id="{{ auth()->id() }}"
                                            data-course_user_id="{{ $course_user_id }}"
                                            data-course_id="{{ $primary_content->course_id }}"
                                            data-company_id="{{ $primary_content->company_id }}"
                                            src="{{ $primary_content->content }}" height="400"
                                            style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"
                                            allow="fullscreen"
                                            allowfullscreen></iframe>

                                    @else
                                        <iframe class="sproutvideo-player"
                                            data-resource_id=""
                                            data-resume_time=""
                                            data-url="{{ $primary_content }}"
                                            data-user_id="{{ auth()->id() }}"
                                            data-course_user_id=""
                                            data-course_id=""
                                            data-company_id=""
                                            src="{{ $primary_content }}" height="400"
                                            style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"
                                            allow="fullscreen"
                                            allowfullscreen></iframe>
                                    @endif
                                    @endif
                                </div>
                                {{-- <button onclick="makeFullScreen()">Make Full Screen</button>--}}


                                <h6 class="mt-4 text-dark">{{ $course->name }} </h6>
                                {{-- <button id="seek">Resume Video</button>--}}

                                <p class="text-muted font-13">{{ $view_count }} views • Uploaded {{ date('M d, Y', strtotime($course->created_at)) }}</p>
                                <div class="d-flex flex-column flex-lg-row mt-4">
                                    <div class="col-lg-12">
                                        <div class="form-row">
                                            <div class="form-group col-lg-12 mb-0">
                                                <div class="form-group">
                                                    <div id="comments-container"></div>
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
        </div>
    </div>
</div>

<input id="request_throttle" style="display: none;" type="hidden">

@endsection