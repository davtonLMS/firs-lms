@extends('layouts.Hr')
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
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('hr/courses') }}">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom justify-content-between px-3">
                        <div>
                            <h6 class="text-green my-2 font-weight-light">{{ $course->name }} </h6>
                        </div>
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

                                                            if(is_object($topic->pryResource))
                                                            {
                                                                $pryResource = $topic->pryResource->content;

                                                                if(is_object($topic->pryResource->category)){
                                                                    $categorySlug = $topic->pryResource->category->slug;
                                                                    if($topic->pryResource->category->slug == 'text'){
                                                                        $pryResource = asset($topic->pryResource->content);
                                                                    } else {
                                                                        $pryResource = $topic->pryResource->content;
                                                                    }
                                                                }
                                                            } else {
                                                                $pryResource = '';
                                                            }
                                                            ?>
                                                            <a id="{{ $pryResource }}" data-cateoryType="{{ $categorySlug }}" class="play-item d-flex justify-contents-between align-items-center cursor">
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
                                                                                if(is_object($res->category))
                                                                                {
                                                                                    if($res->category->slug == 'text'){
                                                                                        $resContent = asset($res->content);
                                                                                    } else {
                                                                                        $resContent = $res->content;
                                                                                    }

                                                                                } else {
                                                                                    $resContent = $res->content;
                                                                                }
                                                                                ?>

                                                                                <a id="{{ $resContent }}" data-cateoryType="{{ $res->category->slug }}" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">
                                                                                    <span>{{ $res->name }}</span>
                                                                                </a>
                                                                            @endforeach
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
                                                            <a href="{{ url('sf/quiz/'.(int) $quiz->id.'/'.$course->slug) }}" class="d-flex justify-contents-between align-items-center cursor">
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

                                    <div class="player">
                                        <iframe class="vid-player" src="{{ $primary_content }}" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;" allowfullscreen></iframe>
                                    </div>

                                    {{--         y                           --}}


                                    <iframe class="vid-player" src="" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;" allowfullscreen=""></iframe>


                                    <object data="https://davtonlms.com/images/Q8ayb9ZCxefu96c7sms0NVaQWXWkKRTQ8oehfgME.pdf" type="application/pdf" width="100%" height="400px">

{{--                                    <div id='viewer' style="width:1024px; height:600px; margin:0 auto"></div>--}}
{{--                                    <script>--}}
{{--                                        WebViewer({--}}
{{--                                            path: '/pdfjs', // path to the PDF.js Express'lib' folder on your server--}}
{{--                                            licenseKey: 'kNpZh89X0dJyvaCVQ46C',--}}
{{--                                            initialDoc: 'https://pdftron.s3.amazonaws.com/downloads/pl/webviewer-demo.pdf',--}}
{{--                                            // initialDoc: '/path/to/my/file.pdf',  // You can also use documents on your server--}}
{{--                                        }, document.getElementById('viewer'))--}}
{{--                                            .then(instance => {--}}
{{--                                                // now you can access APIs through the WebViewer instance--}}
{{--                                                const { Core, UI } = instance;--}}

{{--                                                // adding an event listener for when a document is loaded--}}
{{--                                                Core.documentViewer.addEventListener('documentLoaded', () => {--}}
{{--                                                    console.log('document loaded');--}}
{{--                                                });--}}

{{--                                                // adding an event listener for when the page number has changed--}}
{{--                                                Core.documentViewer.addEventListener('pageNumberUpdated', (pageNumber) => {--}}
{{--                                                    console.log(`Page number is: ${pageNumber}`);--}}
{{--                                                });--}}
{{--                                            });--}}
{{--                                    </script>--}}


{{--                                    <h6 class="mt-4 text-dark">{{ $course->name }} </h6>--}}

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
@endsection
