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
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/mailbox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/drop.css') }}">

    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('admin/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/file-upload-with-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.datepick.css') }}">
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

<div class="top_nav">
    <img src="{{ asset('staff/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav py-0" style="">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand py-0" href="#">
                <img src="{{ asset('admin/img/logo.svg') }}" class="mt-2" alt="Davton logo" width="" />
            </a>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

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

<div class="wrapper">

    <nav id="sidebar" class="">
        <div class="sidebar-header">
            <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
                <img src="{{ asset('admin/img/hamburger.svg') }}" />
            </button>
        </div>

        @include('layouts.admin_sidebar')
    </nav>

    @if(isset($scorm_page) && $scorm_page == 'yes')
        @include('layouts.scormAPI')
        <script src="{{ asset('scormjs/errors.js') }}"></script>
{{--        <script src="{{ asset('scormjs/errors.js') }}"></script>--}}
{{--        @include('layouts.scorm-api-jsadapter')--}}
    @endif

    @yield('content')

</div>



<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('staff/js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

<script type="text/javascript">
    $(function() {
        $('#toggle_fullscreen').on('click', function(){
            // if already full screen; exit
            // else go fullscreen
            if (
                document.fullscreenElement ||
                document.webkitFullscreenElement ||
                document.mozFullScreenElement ||
                document.msFullscreenElement
            ) {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            } else {
                element = $('.vid-player').get(0);
                if (element.requestFullscreen) {
                    element.requestFullscreen();
                } else if (element.mozRequestFullScreen) {
                    element.mozRequestFullScreen();
                } else if (element.webkitRequestFullscreen) {
                    element.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
                } else if (element.msRequestFullscreen) {
                    element.msRequestFullscreen();
                }
            }
        });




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
