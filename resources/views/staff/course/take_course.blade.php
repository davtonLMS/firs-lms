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
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13"><a href="staff_course.html"><img src="img/back_button.svg" alt="go back" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col">
                            <h6 class="text-green my-2 font-weight-light">Business Management </h6>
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

                                <!-- Accordion item 1 -->
                                <div class="card">
                                    <div id="headingOne" class="card-header bg-white shadow-sm border-0">
                                        <h6 class="mb-0"><a href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="d-block position-relative text-dark text-uppercase collapsible-link py-2 font-16">Module Title 1</a></h6>
                                    </div>
                                    <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse show">

                                        <ul class="list-unstyled px-4 py-2">

                                            <li class="py-2 border-bottom">
                                                <a id="https://www.youtube.com/embed/OaLK_Q0ey_w" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Introductory topic of the first module (Youtube Video)</span>
                                                </a>
                                                <div class="text-right py-2">
                                                    <div class="btn-group ml-auto">
                                                        <button type="button" class="btn btn-outline-dark py-1 font-13">Resources</button>
                                                        <button type="button" class="btn btn-outline-dark py-1 font-13 dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right" style="min-width: 250px!important">
                                                            <a id="pc/story.html" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">
                                                                <span>Expert topic of the first module (SCORM File)</span>
                                                            </a>
                                                            <a id="https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview" class="play-item d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2">
                                                                <span>Masters topic of the first module (Google Drive File)</span>
                                                            </a>
                                                            <a href="https://wtf.tw/ref/duckett.pdf" class="d-flex justify-contents-between align-items-center cursor font-14 border-bottom p-2" download target="_blank">
                                                                <span>Downloadable resource of the first module</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a id="https://player.vimeo.com/video/336812660" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Intermediate topic of the first module (Vimeo Video)</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a id="https://wtf.tw/ref/duckett.pdf" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Advanced topic of the first module (PDF File)</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a id="pc/story.html" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Expert topic of the first module (SCORM File)</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a id="https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Masters topic of the first module (Google Drive File)</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="https://wtf.tw/ref/duckett.pdf" class="d-flex justify-contents-between align-items-center cursor" download target="_blank">
                                                    <i class="fa fa-download mr-3"></i>
                                                    <span>Downloadable resource of the first module</span>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <!-- Accordion item 2 -->
                                <div class="card">
                                    <div id="headingTwo" class="card-header bg-white shadow-sm border-0">
                                        <h6 class="mb-0"><a href="" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" class="d-block position-relative text-dark text-uppercase collapsible-link py-2 font-16">Module Title 2</a></h6>
                                    </div>
                                    <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse">
                                        <ul class="list-unstyled px-4 py-2">

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://www.youtube.com/embed/OaLK_Q0ey_w" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Introductory topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://player.vimeo.com/video/336812660" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Intermediate topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://wtf.tw/ref/duckett.pdf" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Advanced topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="https://wtf.tw/ref/duckett.pdf" class="d-flex justify-contents-between align-items-center" download target="_blank">
                                                    <i class="fa fa-download mr-3"></i>
                                                    <span>Downloadable resource of the first module</span>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <!-- Accordion item 3 -->
                                <div class="card">
                                    <div id="headingThree" class="card-header bg-white shadow-sm border-0">
                                        <h6 class="mb-0"><a href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" class="d-block position-relative text-dark text-uppercase collapsible-link py-2 font-16">Module Title 3</a></h6>
                                    </div>
                                    <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample" class="collapse">
                                        <ul class="list-unstyled px-4 py-2">

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://www.youtube.com/embed/OaLK_Q0ey_w" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Introductory topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://player.vimeo.com/video/336812660" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Intermediate topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="#" id="https://wtf.tw/ref/duckett.pdf" class="play-item d-flex justify-contents-between align-items-center cursor">
                                                    <i class="fa fa-play mr-3"></i>
                                                    <span>Advanced topic of the first module</span>
                                                </a>
                                            </li>

                                            <li class="py-2 border-bottom">
                                                <a href="https://wtf.tw/ref/duckett.pdf" class="d-flex justify-contents-between align-items-center" download target="_blank">
                                                    <i class="fa fa-download mr-3"></i>
                                                    <span>Downloadable resource of the first module</span>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="px-1 mt-3">
                                <div>
                                    <div class="">
                                        <iframe class="vid-player" src="https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview" height="400" style="width: 100%;background:url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;"></iframe>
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

                                    <h6 class="mt-4 text-dark">Project Management Professional (PMP) </h6>

                                    <p class="text-muted font-13">3,650,368 views • Uploaded Sep 6, 2019</p>

                                    <div class="d-flex flex-column flex-lg-row mt-4">
                                        <div class="col-lg-2">
                                            <img src="img/user.png" class="img-fluid" alt="user name" />
                                        </div>

                                        <div class="col-lg-10">
                                            <div class="form-row">
                                                <div class="form-group col-lg-12 mb-0">                                                    <div class="form-group">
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
                                            <img src="img/user.png" class="img-fluid" alt="user name" />
                                        </div>

                                        <div class="col-lg-10">
                                            <h6 class="text-dark">Bella Henz <span class="font-12">2 hrs Ago</span> </h6>
                                            <p class="text-muted font-13">Can’t wait, I’ve been using the visualizer 😂😂❤️🇳🇦</p>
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
