<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/firfavicon.png') }}">

    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">

    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">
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

        button.dropdown-toggle::after {
            position: relative;
            margin: 10px 0 5px;
            right: 0px !important;
        }
    </style>
</head>

<body class="dashboard-body">
    <div id="addchat_app"
        data-baseurl="<?= url('') ?>"
        data-csrfname="<?= 'X-CSRF-Token' ?>"
        data-csrftoken="<?= csrf_token() ?>"></div>

    <div class="top_nav">
        <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
        <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
            <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
                <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                    <a class="navbar-brand px-4 mx-auto" href="#">
                        <img src="{{ asset( $company->logo ?? '' ) }}" class="mw-100" alt="Davton logo">
                    </a>
                </div>
                <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse p-3" id="navbarNav">
                    <ul class="nav navbar-nav ml-auto">

                        <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                            <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ Auth::user()->firstname.' '.Auth::user()->lastname }}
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
        @include('layouts.scormAPI')
        <script src="{{ asset('scormjs/errors.js') }}"></script>


        @endif

        @yield('content')
        <!-- Page Content  -->

    </div>

    <script src="{{ asset('staff/js/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

    @if (Auth::check())
    <script>
        (function() {
            let timeout;

            // Time (in milliseconds) before logout: 10 minutes
            const logoutDelay = 10 * 60 * 1000;

            function resetTimer() {
                clearTimeout(timeout);
                timeout = setTimeout(logoutUser, logoutDelay);
            }

            function logoutUser() {
                const shouldLogout = confirm("You have been inactive for a while. Do you want to log out?");

                if (shouldLogout) {
                    // Redirect to logout route
                    window.location.href = "{{ route('logout') }}";
                } else {
                    // Optional: reset the inactivity timer if the user wants to stay
                    resetTimer();
                }
            }


            // Events that count as activity
            ['mousemove', 'keydown', 'scroll', 'click', 'touchstart'].forEach(event => {
                window.addEventListener(event, resetTimer);
            });

            // Start the timer initially
            resetTimer();
        })();
    </script>

    @endif

    <script>
        // var show_close_alert = true;
        //
        // $("a").bind("mouseup", function() {
        //     show_close_alert = false;
        // });
        //
        // $("form").bind("submit", function() {
        //     show_close_alert = false;
        // });
        //
        // $(window).bind("beforeunload", function() {
        //     if (show_close_alert) {
        //         return "close...";
        //     }
        // });
        // localStorage.setItem("someVar","someValue");
        // window.onbeforeunload = function(){
        //     alert("don't close me");
        //     return "close...";
        //     localStorage.removeItem("someVar");
        // };
        //
        // document.addEventListener("visibilitychange", () => {
        //     console.log("lost focus")
        //     pop.style.display = "none";
        // });
    </script>

    <script type="text/javascript">
        $(function() {
            $('#comments-container').comments({
                <?php
                $user_id = Auth::id();
                if (is_file(asset(Auth::user()->user_image))) {
                    $chat_image =  asset(Auth::user()->user_image);
                } else {
                    $chat_image =  asset('hr/img/user.png');
                }
                ?>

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
                        $.post(post_url, {
                            'id': course_id
                        }, function(data) {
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
                    if (isNaN(data['id']) && isNaN(data['parent'])) {
                        var url = "<?php echo url('postcomment?jqcid=yes'); ?>";
                    } else {
                        var url = "<?php echo url('postcomment'); ?>";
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
                        $.post(url, {
                                'course_id': "<?php echo $course_id; ?>",
                                'content': data['content'],
                                // 'content_pings':ping_data,
                                'parent': data['parent'],
                                'jqcid': data['id'],
                                'parent_jqcid': data['parent'],
                                'raw_created': data['created']
                            },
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
                    if (isNaN(commentJSON.id)) {
                        console.log('not a number');
                        //
                        var upvotesURL = "<?php echo url('likecomment/'); ?>" + commentJSON.id + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $course_id ?>";
                        //
                        var downvotesURL = "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes&jqcid=yes';
                        //
                    } else {
                        //
                        console.log('a number');
                        var upvotesURL = "<?php echo url('likecomment/'); ?>" + commentJSON.id;
                        var downvotesURL = "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes';
                        console.log(downvotesURL);
                    }
                    //
                    //
                    console.log(commentJSON.user_has_upvoted);
                    //
                    if (commentJSON.user_has_upvoted) {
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
    <script type="text/javascript">
        $(document).on('click', '.help .dropdown-menu', function(e) {
            e.stopPropagation();
        });

        $(document).ready(function() {

            $('#toggle_fullscreen').on('click', function() {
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

        });
    </script>

    {{--<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
    @include('layouts.firebasepush')
</body>
@include('layouts.notify')
@include('layouts.trackerJS')
@include('layouts.courseTrackerJS')

</html>