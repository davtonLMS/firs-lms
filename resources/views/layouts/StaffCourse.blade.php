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
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
    <link href="https://unpkg.com/video.js@7/dist/video-js.min.css" rel="stylesheet" />

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>

{{--    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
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

        button.dropdown-toggle::after{
            position: relative;
            margin: 10px 0 5px;
            right: 0px !important;
        }

    </style>
    <script type="text/javascript" src="https://c.sproutvideo.com/player_api.js"></script>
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
    @include('layouts.staff_sidebar')

    @yield('content')
</div>

<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('staff/js/jquery.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>
<script src="{{ asset('staff/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('staff/js/chart.js/dist/Chart.min.js') }}"></script>
<script src="{{ asset('staff/js/utility.js') }}"></script>
<script src="https://vjs.zencdn.net/7.5.5/video.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/videojs-youtube/2.6.0/Youtube.min.js"></script>
<script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function () {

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
    });

    @if(isset($course_page) && $course_page =='yes')
    $(function() {
        $('#comments-container').comments({
            <?php

                    $user_id = Auth::id();

                    if(is_file(asset(Auth::user()->user_image)))
                    {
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


            getComments: function(success, error) {
                var course_id = "<?php echo $course_id; ?>";
                var post_url = "<?php echo url('fetchcomments'); ?>";
                setTimeout(function() {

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



            },

            postComment: function(data, success, error) {

                console.log(data['created']);
                // console.log(data['content']);
                if(isNaN(data['id']) && isNaN(data['parent'])){
                    var url =  "<?php echo url('postcomment?jqcid=yes'); ?>";
                }else{
                    var url =  "<?php echo url('postcomment'); ?>";

                }

                setTimeout(function() {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post( url, {
                            'course_id': "<?php echo $course_id; ?>",
                            'content':data['content'],
                            // 'content_pings':ping_data,
                            'parent':data['parent'],
                            'jqcid': data['id'],
                            'parent_jqcid': data['parent'],
                            'raw_created': data['created']},

                        success(data)
                    );
                }, 500);


            },

            upvoteComment: function(commentJSON, success, error) {
                console.log(commentJSON);
                if(isNaN(commentJSON.id)){
                    console.log('not a number');

                    var upvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $course_id?>";

                    var downvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes&jqcid=yes';

                }else{

                    console.log('a number');
                    var upvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id;
                    var downvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes';
                    console.log(downvotesURL);
                }


                console.log(commentJSON.user_has_upvoted);

                if(commentJSON.user_has_upvoted) {
                    $.ajax({
                        type: 'post',
                        url: upvotesURL,
                        data: {
                            comment: commentJSON.id
                        },

                        success: function() {
                            success(commentJSON)
                        },

                        error: error
                    });

                } else {

                    $.ajax({
                        type: 'post',
                        url: downvotesURL,
                        success: function() {
                            success(commentJSON)
                        },

                        error: error
                    });
                }
            },

        });
    });
    @endif


    // $(document).ready(function(){
    //     $('.play-item').on('click', function(){
    //         id = $(this).attr('id');
    //         resid = $(this).data('resid');
    //         // $(this).attr('resid');
    //         console.log(resid)
    //         $('#video_iframe').attr('data-resource_id',resid); //setter
    //         $('.play-item').css('color','black')
    //         $(this).css('color','#00923a')
    //         $('.vid-player').attr('src',id)
    //     })
    // })
</script>

<script>
    new Chart(document.getElementById("chartjs-2"), {
        "type": "horizontalBar",
        "data": {
            "labels": ["January", "February", "March", "April", "May", "June", "July"],
            "datasets": [{
                "label": "My First Dataset",
                "data": [65, 59, 80, 81, 56, 55, 40],
                "fill": false,
                "backgroundColor": ["rgba(255, 99, 132, 0.2)", "rgba(255, 159, 64, 0.2)", "rgba(255, 205, 86, 0.2)", "rgba(75, 192, 192, 0.2)", "rgba(54, 162, 235, 0.2)", "rgba(153, 102, 255, 0.2)", "rgba(201, 203, 207, 0.2)"],
                "borderColor": ["rgb(255, 99, 132)", "rgb(255, 159, 64)", "rgb(255, 205, 86)", "rgb(75, 192, 192)", "rgb(54, 162, 235)", "rgb(153, 102, 255)", "rgb(201, 203, 207)"],
                "borderWidth": 1
            }]
        },
        "options": {
            "scales": {
                "xAxes": [{
                    "ticks": {
                        "beginAtZero": true
                    }
                }]
            }
        }
    });
</script>
<script>

    var ctx = document.getElementById('overall_data');

    new Chart(ctx, {
        type: 'horizontalBar',
        data: {
            labels: ["Complete", "Incomplete"],
            datasets: [{
                label: "",
                data: [65, 59],
                fill: false,
                backgroundColor: ["rgba(255, 99, 132, 0.2)", "rgba(255, 159, 64, 0.2)"],
                borderColor: ["rgb(255, 99, 132)", "rgb(255, 159, 64)"],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                xAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }],
                // yAxes: [{
                //     stacked: false
                // }]
            },
            legend: {
                        display: false
                    },
        },
    });

</script>

<script>
    $(document).ready( function () {

        $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
        $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

        // Event listener to the two range filtering inputs to redraw on input
        $('#min, #max').change(function () {
            table.draw();
        });

    });
</script>


<!-- 3. AddChat JS -->
<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>
</body>
@include('layouts.notify')
@include('layouts.courseTrackerJS')


<script type="text/javascript">
        //  because we are only using sprout as video source
        //  Confirmed this from Mr Tobi.
        //  Warning!! Using other video sources will break this code
        function extract_sprout_video_id(url) {
            return  url.split("/")[4]
        }

        let _token = $('meta[name="csrf-token"]').attr("content");

        let laravelHeaders = {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": _token,
            "X-Requested-With": "XMLHttpRequest",
        };

        $(document).ready(function() {

            // $(document).ready(function(){
            $('.play-item').on('click', function(){
                id = $(this).attr('id');
                resid = $(this).data('resid');
                // $(this).attr('resid');
                // console.log(resid)
                $('#video_iframe').attr('data-resource_id',resid); //setter
                $('.play-item').css('color','black')
                $(this).css('color','#00923a')
                $('.vid-player').attr('data-url',id)
                $('.vid-player').attr('src',id)






                let progress_logging_interval = 10; // 10 secs
                let el = $('#video_iframe');
                let course_user_id = el.data('course_user_id')
                let company_id = el.data('company_id')
                let resume_time = el.data('resume_time')
                let resource_id = el.data('resource_id')
                let user_id = el.data('user_id')
                let course_id = el.data('course_id')
                let video_url = el.data('url')
                console.log("korede")
                console.log(video_url)
                let video_id = extract_sprout_video_id(video_url)
                console.log(video_id)

                if (video_id) {

                    let video_player = new SV.Player({ videoId: video_id });

                    function saveProgressToServer(payload) {

                        fetch("{{ route('tenant.mark_course_progress') }}", {
                            method: "POST",
                            body: JSON.stringify(payload),
                            headers: laravelHeaders,
                        })
                    }

                    function saveCompletedToServer(payload) {

                        fetch("{{ route('tenant.mark_course_completed') }}", {
                            method: "POST",
                            body: JSON.stringify(payload),
                            headers: laravelHeaders
                        })
                    }

                    video_player.bind("play", function () {

                        if (!!resume_time) {
                            player.seek(parseFloat(resume_time));
                            resume_time = false;
                        }
                    });

                    video_player.bind("completed", function () {
                        saveCompletedToServer({
                            "resource_id": resource_id,
                            "user_id": user_id
                        });
                    });

                    video_player.bind("progress", function (e) {

                        console.log("progress")

                        let throttleel = $('#request_throttle');

                        let current = throttleel.val();

                        let time = e.data.time;

                        if ((Math.floor(time) % progress_logging_interval) == 0) {

                            if (current != Math.floor(time)) {

                                saveProgressToServer({
                                    "progress": e.data.time,
                                    "resource_id": resource_id,
                                    "user_id": user_id,
                                    "course_id": course_id
                                })

                                let percentage = Math.round(video_player.getPercentLoaded() * 100)

                                console.log(video_player)
                                console.log(video_player.getPercentLoaded())
                                console.log(percentage)

                                if (percentage === 90) { // complete video if greater than 90%
                                    saveCompletedToServer({
                                        "company_id": company_id,
                                        "course_user_id": course_user_id,
                                        "course_id": course_id,
                                        "resource_id": resource_id,
                                        "user_id": user_id
                                    });
                                }

                            }

                            throttleel.val(Math.floor(time));
                        }
                    });
                    return;
                }












            })
            // })


            // this is more like a timer for when the currently playing video should be sent to the server for logging
            {{--let progress_logging_interval = 10; // 10 secs--}}
            {{--let el = $('#video_iframe');--}}
            {{--let course_user_id = el.data('course_user_id')--}}
            {{--let company_id = el.data('company_id')--}}
            {{--let resume_time = el.data('resume_time')--}}
            {{--let resource_id = el.data('resource_id')--}}
            {{--let user_id = el.data('user_id')--}}
            {{--let course_id = el.data('course_id')--}}
            {{--let video_url = el.data('url')--}}
            {{--console.log("korede")--}}
            {{--console.log(video_url)--}}
            {{--let video_id = extract_sprout_video_id(video_url)--}}
            {{--console.log(video_id)--}}

            {{--if (video_id) {--}}

            {{--    let video_player = new SV.Player({ videoId: video_id });--}}

            {{--    function saveProgressToServer(payload) {--}}

            {{--        fetch("{{ route('tenant.mark_course_progress') }}", {--}}
            {{--            method: "POST",--}}
            {{--            body: JSON.stringify(payload),--}}
            {{--            headers: laravelHeaders,--}}
            {{--        })--}}
            {{--    }--}}

            {{--    function saveCompletedToServer(payload) {--}}

            {{--        fetch("{{ route('tenant.mark_course_completed') }}", {--}}
            {{--            method: "POST",--}}
            {{--            body: JSON.stringify(payload),--}}
            {{--            headers: laravelHeaders--}}
            {{--        })--}}
            {{--    }--}}

            {{--    video_player.bind("play", function () {--}}

            {{--        if (!!resume_time) {--}}
            {{--            player.seek(parseFloat(resume_time));--}}
            {{--            resume_time = false;--}}
            {{--        }--}}
            {{--    });--}}

            {{--    video_player.bind("completed", function () {--}}
            {{--        saveCompletedToServer({--}}
            {{--            "resource_id": resource_id,--}}
            {{--            "user_id": user_id--}}
            {{--        });--}}
            {{--    });--}}

            {{--    video_player.bind("progress", function (e) {--}}

            {{--        console.log("progress")--}}

            {{--        let throttleel = $('#request_throttle');--}}

            {{--        let current = throttleel.val();--}}

            {{--        let time = e.data.time;--}}

            {{--        if ((Math.floor(time) % progress_logging_interval) == 0) {--}}

            {{--            if (current != Math.floor(time)) {--}}

            {{--                saveProgressToServer({--}}
            {{--                    "progress": e.data.time,--}}
            {{--                    "resource_id": resource_id,--}}
            {{--                    "user_id": user_id,--}}
            {{--                    "course_id": course_id--}}
            {{--                })--}}

            {{--                let percentage = Math.round(video_player.getPercentLoaded() * 100)--}}

            {{--                console.log(video_player)--}}
            {{--                console.log(video_player.getPercentLoaded())--}}
            {{--                console.log(percentage)--}}

            {{--                if (percentage === 90) { // complete video if greater than 90%--}}
            {{--                    saveCompletedToServer({--}}
            {{--                        "company_id": company_id,--}}
            {{--                        "course_user_id": course_user_id,--}}
            {{--                        "course_id": course_id,--}}
            {{--                        "resource_id": resource_id,--}}
            {{--                        "user_id": user_id--}}
            {{--                    });--}}
            {{--                }--}}

            {{--            }--}}

            {{--            throttleel.val(Math.floor(time));--}}
            {{--        }--}}
            {{--    });--}}
            {{--    return;--}}
            {{--}--}}

            console.warn(`VIDEO with URL ${url} will not track progress!`)

        })

    </script>
</html>
