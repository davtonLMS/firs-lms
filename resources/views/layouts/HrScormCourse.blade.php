<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('hr/img/firfavicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/drop.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/dataTables.bootstrap4.min.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('hr/js/solid.js') }}"></script>
    <script defer src="{{ asset('hr/js/fontawesome.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('hr/css/credit.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/file-upload-with-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/jquery.minicolors.css') }}">

    <!-- 1. Addchat css -->
{{--    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">

</head>

<body class="dashboard-body">
<div id="addchat_app"
     data-baseurl="<?= url('') ?>"
     data-csrfname="<?= 'X-CSRF-Token' ?>"
     data-csrftoken="<?= csrf_token() ?>"
></div>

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

    @include('layouts.hr_sidebar')
    <!-- Sidebar  -->

    @if(isset($scorm_page) && $scorm_page == 'yes')

    @include('layouts.scormAPI')
    <script src="{{ asset('scormjs/errors.js') }}"></script>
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

{{--<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
@include('layouts.firebasepush')
</body>
@include('layouts.notify')
@include('layouts.trackerJS')
@include('layouts.courseTrackerJS')
</html>
