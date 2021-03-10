<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'Davton LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/favicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('staff/css/style.css') }}">

    <!-- Font Awesome JS -->
{{--    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>--}}
{{--    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>--}}
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">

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
</head>

<body class="dashboard-body">

@if(123==3)
<div class="top_nav">
    <img src="{{ asset('staff/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav py-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand py-0" href="#">
                <img src="{{ asset( $company->logo ?? '' ) }}" class="mt-2" alt="Davton logo" width="" />
            </a>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item px-md-1">
                        <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                            <img src="{{ asset('staff/img/notification.svg') }}" alt="user name" class="">
                        </a>
                    </li>

                    <li class="nav-item dropdown pr-md-4 pl-2">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
{{--                            <img src="{{ asset('images/tobi.jpg') }}" style="border-radius: 50%;width: 30px">&nbsp; &nbsp; --}}
                            {{ Auth::user()->email }}&nbsp; &nbsp;
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                            <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
                            <a class="dropdown-item font-12" href="{{ url('sf/setting') }}">Setting</a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>
@endif

<div class="top_nav">
    <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
            <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                <a class="navbar-brand px-4 mx-auto" href="#">
                    <img src="{{ asset( $company->logo ?? '' ) }}" class="mw-10" alt="Davton logo">
                </a>
            </div>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse p-3" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->email }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                            <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
                            <a class="dropdown-item font-12" href="{{ url('hr/setting') }}">Setting</a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>

<div class="wrapper">

    @include('layouts.staff_sidebar')
    <!-- Sidebar  -->

    @if(isset($scorm_page) && $scorm_page == 'yes')
        <script src="{{ asset('scormjs/errors.js') }}"></script>
        @include('layouts.scorm-api-jsadapter')
    @endif

    @yield('content')
    <!-- Page Content  -->

</div>

<!-- Modal -->
<div class="modal fade" id="refresher_quiz" tabindex="-1" role="dialog" aria-labelledby="refresher_quiz_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="mt-4 text-center">
                <img src="{{ asset('staff/img/modal_quiz_icon.png') }}" class="img-fluid" alt="Refresher Quiz" />
            </div>
            <div class="modal-body text-center">
                <h1 class="modal-title text_primary font-weight-bold text_primary" style="font-weight: 900;" id="refresher_quiz_title">Up for the Challenge ?</h1>

                <div class="px-lg-5 mt-3">
                    <p class="weight-semi-bold">We have a random 5mins quiz for you from you courses</p>
                </div>

                <p class="font-13">This quiz result wouldn’t reflect on you report....Just have fun!!! </p>

                <div class="row">
                    <div class="col-lg-6">
                        <button class="text-uppercase btn btn-outline--green btn-sm px-4 py-2 mt-5 mb-3" data-dismiss="modal" data-toggle="modal" data-target="#learning_path_draft">Chicken Out</button>
                    </div>

                    <div class="col-lg-6">
                        <a href="staff_quiz.html" class="btn btn-green text-uppercase btn-sm my-3 mt-lg-5 px-4 py-2">Get Started</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Modal -->



<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('staff/js/jquery.min.js') }}"></script>
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>--}}
{{--<script src="{{ asset('staff/js/bootstrap.min.js') }}"></script>--}}
{{--<script src="{{ asset('staff/js/utility.js') }}"></script>--}}
{{--<script src="https://vjs.zencdn.net/7.5.5/video.js"></script>--}}
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/videojs-youtube/2.6.0/Youtube.min.js"></script>--}}
<script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

<script type="text/javascript">
    $(function() {
        $('#comments-container').comments({
            <?php
//
                    $user_id = Auth::id();
//
                    if(is_file(asset(Auth::user()->user_image)))
                    {
                        $chat_image =  asset(Auth::user()->user_image);
                    } else {
                        $chat_image =  asset('hr/img/user.png');
                    }
                ?>
<!---->
            profilePictureURL: "<?php echo $chat_image; ?>",
            currentUserId: "<?php echo $user_id; ?>",
            roundProfilePictures: true,
            enablePinging: false,
            enableAttachments: false,
//
//
            getComments: function(success, error) {
                var course_id = "<?php echo $course_id; ?>";
                var post_url = "<?php echo url('fetchcomments'); ?>";
                setTimeout(function() {
//
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.post( post_url, {'id': course_id}, function(data){
                        console.log(data);
                        success(data);
                    }, "json");
                }, 500);
//
//
//
            },
//
            postComment: function(data, success, error) {
//
                console.log(data['created']);
                // console.log(data['content']);
                if(isNaN(data['id']) && isNaN(data['parent'])){
                    var url =  "<?php echo url('postcomment?jqcid=yes'); ?>";
                }else{
                    var url =  "<?php echo url('postcomment'); ?>";
//
                }
//
                setTimeout(function() {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
//
                    $.post( url, {
                            'course_id': "<?php echo $course_id; ?>",
                            'content':data['content'],
                            // 'content_pings':ping_data,
                            'parent':data['parent'],
                            'jqcid': data['id'],
                            'parent_jqcid': data['parent'],
                            'raw_created': data['created']},
//
                        success(data)
                    );
                }, 500);
//
//
            },
//
            upvoteComment: function(commentJSON, success, error) {
                console.log(commentJSON);
                if(isNaN(commentJSON.id)){
                    console.log('not a number');
//
                    var upvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $course_id?>";
//
                    var downvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes&jqcid=yes';
//
                }else{
//
                    console.log('a number');
                    var upvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id;
                    var downvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes';
                    console.log(downvotesURL);
                }
//
//
                console.log(commentJSON.user_has_upvoted);
//
                if(commentJSON.user_has_upvoted) {
                    $.ajax({
                        type: 'post',
                        url: upvotesURL,
                        data: {
                            comment: commentJSON.id
                        },
//
                        success: function() {
                            success(commentJSON)
                        },
//
                        error: error
                    });
//
                } else {
//
                    $.ajax({
                        type: 'post',
                        url: downvotesURL,
                        success: function() {
                            success(commentJSON)
                        },
//
                        error: error
                    });
                }
            },
//
        });
    });
</script>
</body>
@include('layouts.notify')
@include('layouts.trackerJS')
@include('layouts.courseTrackerJS')
</html>
{{----}}
