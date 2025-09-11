<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/firfavicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">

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

        /**/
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

        /**/
        .collapsible-link[aria-expanded='true']::after {
            transform: rotate(90deg) translateX(-1px);
        }

        /**/
        .collapsible-link[aria-expanded='true']::before {
            transform: rotate(180deg);
        }

        /**/
        button.dropdown-toggle::after {
            position: relative;
            margin: 10px 0 5px;
            right: 0px !important;
        }

        /**/
    </style>
    <script src="{{ asset('staff/js/jquery.min.js') }}"></script>
    <script type="text/javascript" src="https://c.sproutvideo.com/player_api.js"></script>

    <script type="text/javascript">
        //  because we are only using sprout as video source
        //  Confirmed this from Mr Tobi.
        //  Warning!! Using other video sources will break this code
        function extract_sprout_video_id(url) {
            return url.split("/")[4]
            // return "cd8cf2e796aa69d3";
        }

        // let _token = jQuery('meta[name="csrf-token"]').attr("content");

        // let laravelHeaders = {
        // "Content-Type": "application/json",
        // "X-CSRF-TOKEN": _token,
        // "X-Requested-With": "XMLHttpRequest",
        // };

        jQuery(document).ready(function() {

            // $('#toggle_fullscreen').on('click', function(){
            //     console.log("Clicked toggle fullscreen");

            //     // if already full screen; exit
            //     // else go fullscreen
            //     if (
            //         document.fullscreenElement ||
            //         document.webkitFullscreenElement ||
            //         document.mozFullScreenElement ||
            //         document.msFullscreenElement
            //     ) {
            //         if (document.exitFullscreen) {
            //             document.exitFullscreen();
            //         } else if (document.mozCancelFullScreen) {
            //             document.mozCancelFullScreen();
            //         } else if (document.webkitExitFullscreen) {
            //             document.webkitExitFullscreen();
            //         } else if (document.msExitFullscreen) {
            //             document.msExitFullscreen();
            //         }
            //     } else {
            //         // element = $('.vid-player').get(0);
            //         element = $('#videoPlayer').get(0);
            //         if (element.requestFullscreen) {
            //             element.requestFullscreen();
            //         } else if (element.mozRequestFullScreen) {
            //             element.mozRequestFullScreen();
            //         } else if (element.webkitRequestFullscreen) {
            //             element.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
            //         } else if (element.msRequestFullscreen) {
            //             element.msRequestFullscreen();
            //         }
            //     }
            // });

            $('#toggle_fullscreen').on('click', function(e) {
                console.log("Clicked toggle fullscreen");
                e.preventDefault(); // Prevent default anchor click behavior

                const element = document.getElementById('videoPlayer');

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
                    if (element.requestFullscreen) {
                        element.requestFullscreen();
                    } else if (element.mozRequestFullScreen) {
                        element.mozRequestFullScreen();
                    } else if (element.webkitRequestFullscreen) {
                        element.webkitRequestFullscreen();
                    } else if (element.msRequestFullscreen) {
                        element.msRequestFullscreen();
                    }
                }
            });


            $(".play-item").bind("click", function(e) {
                id = jQuery(this).attr('id');
                resid = jQuery(this).data('resid');
                $('.sproutvideo-player').attr('data-resource_id', resid); //setter
                $('.play-item').css('color', 'black');
                $(this).css('color', '#00923a');
                $('.sproutvideo-player').attr('data-url', id);
                $('.sproutvideo-player').attr('src', id);
                // e.stopPropagation();
            });

            //
            // jQuery('.play-item').on('click', function(){
            //     id = jQuery(this).attr('id');
            //     resid = jQuery(this).data('resid');
            //     jQuery('.sproutvideo-player').attr('data-resource_id',resid); //setter
            //     jQuery('.play-item').css('color','black');
            //     jQuery(this).css('color','#00923a');
            //     jQuery('.sproutvideo-player').attr('data-url',id);
            //     jQuery('.sproutvideo-player').attr('src',id);
            //
            // });


            function saveProgressToServer(payload) {

                fetch("{{ route('tenant.mark_course_progress') }}", {
                    method: "POST",
                    body: JSON.stringify(payload),
                    // headers: laravelHeaders,
                })
            }

            function saveCompletedToServer(payload) {
                fetch("{{ route('tenant.mark_course_completed') }}", {
                    method: "POST",
                    body: JSON.stringify(payload),
                    // headers: laravelHeaders
                })
            }



            // this is more like a timer for when the currently playing video should be sent to the server for logging
            let progress_logging_interval = 10; // 10 secs
            let el = jQuery('.sproutvideo-player');

            console.log(el);
            console.log('korede');

            let course_user_id = el.data('course_user_id');
            let company_id = el.data('company_id');
            let resume_time = el.data('resume_time');
            let resource_id = el.data('resource_id');
            let user_id = el.data('user_id');
            let course_id = el.data('course_id');
            let video_url = el.data('url');
            let video_id = extract_sprout_video_id(video_url);

            // if (video_id) {

            var video_player = new SV.Player({
                videoId: video_id
            });
            // var video_player = new SV.Player({videoId: 'cd8cf2e796aa69d3'});


            // video_player.bind("play", function () {
            // if (!!resume_time) {
            //     console.log("in_resume_time: " + parseFloat(resume_time))
            //     video_player.seek(110);
            //     video_player.play();
            //     resume_time = false;
            // }
            // });


            video_player.bind('play', function() {
                // if (!!resumeTime) {
                //     video_player.seek(50);
                // resumeTime = false;
                // }
            });

            jQuery('#seek').bind('click', function(e) {
                // console.log('first seek');
                // console.log(video_player.seek(50));
                // video_player.seek(50);
                video_player.play();
                // console.log(video_player);
            });

            video_player.bind("completed", function() {
                saveCompletedToServer({
                    "resource_id": resource_id,
                    "user_id": user_id
                });
            });

            video_player.bind("progress", function(e) {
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


            var events = ['ready', 'seek', 'play', 'pause', 'loading', 'progress', 'completed', 'volume', 'rateChange'];

            for (var i = 0; i < events.length; i++) {
                video_player.bind(events[i], function(e) {
                    var count = parseInt($('#' + e.type + '_count').text());
                    $('#' + e.type + '_count').html(count + 1);
                    $('#' + e.type + '_data').html(JSON.stringify(e.data));
                });
            }

            // return;
            // }
            // console.warn(`VIDEO with URL ${url} will not track progress!`)

        })
    </script>
</head>

<body class="dashboard-body">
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





    <script src="{{ asset('hr/js/jquery.min.js') }}"></script>
    <script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}"></script>
    <script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>





    {{--<script src="{{ asset('hr/js/file-upload-with-preview.min.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/select2.min.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/typeahead.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/modal.js') }}"></script>--}}
    {{--<script type="text/javascript" src="{{ asset('tinymce/tinymce.min.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/pick-a-color-1.2.3.min.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/tinycolor-0.9.15.min.js') }}"></script>--}}
    {{--<script src="{{ asset('hr/js/jquery.minicolors.js') }}"></script>--}}
    <script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

    <script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>


    <script src="{{ asset('datetimepicker/datetimepicker.js') }}"></script>
    {{--<script src="/path/to/cdn/jquery.min.js"></script>--}}
    <script src="{{ asset('datetimepicker/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('/pdfjs/lib/webviewer.min.js') }}"></script>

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
        // $('#picker').dateTimePicker();
        $('#startDateTimePicker').dateTimePicker({
            dateFormat: "YYYY-MM-DD HH:mm",
            locale: 'en',
            showTime: true,
            selectData: "now",
            positionShift: {
                top: 20,
                left: 0
            },
            title: "Select Date and Time",
            buttonTitle: "Select"
        });

        $('#endDateTimePicker').dateTimePicker({
            dateFormat: "YYYY-MM-DD HH:mm",
            locale: 'en',
            showTime: true,
            selectData: "now",
            positionShift: {
                top: 20,
                left: 0
            },
            title: "Select Date and Time",
            buttonTitle: "Select"
        });

        function requestFullScreen(element) {
            // Supports most browsers and their versions.
            var requestMethod = element.requestFullScreen || element.webkitRequestFullScreen || element.mozRequestFullScreen || element.msRequestFullscreen;

            if (requestMethod) { // Native full screen.
                requestMethod.call(element);
            } else if (typeof window.ActiveXObject !== "undefined") { // Older IE.
                var wscript = new ActiveXObject("WScript.Shell");
                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
        }

        function makeFullScreen() {

            // document.getElementsByClassName("sproutvideo-player");
            // var elem = document.body;
            // requestFullScreen(elem);

            var video = document.getElementById('videoPlayer');
            // video.style.height = window.innerHeight;
            var elem = document.body;
            requestFullScreen(elem);
        }
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>






    <script type="text/javascript">
        const actualBtn = document.getElementById('xlsx-upload');

        const fileChosen = document.getElementById('xlsx-chosen');

        actualBtn.addEventListener('change', function() {
            fileChosen.textContent = this.files[0].name
        })
    </script>
    <script type="text/javascript">
        $(document).on('click', '.help .dropdown-menu', function(e) {
            e.stopPropagation();
        });

        $(document).ready(function() {

            // $('#toggle_fullscreen').on('click', function(){
            //     // if already full screen; exit
            //     // else go fullscreen
            //     if (
            //         document.fullscreenElement ||
            //         document.webkitFullscreenElement ||
            //         document.mozFullScreenElement ||
            //         document.msFullscreenElement
            //     ) {
            //         if (document.exitFullscreen) {
            //             document.exitFullscreen();
            //         } else if (document.mozCancelFullScreen) {
            //             document.mozCancelFullScreen();
            //         } else if (document.webkitExitFullscreen) {
            //             document.webkitExitFullscreen();
            //         } else if (document.msExitFullscreen) {
            //             document.msExitFullscreen();
            //         }
            //     } else {
            //         element = $('.vid-player').get(0);
            //         if (element.requestFullscreen) {
            //             element.requestFullscreen();
            //         } else if (element.mozRequestFullScreen) {
            //             element.mozRequestFullScreen();
            //         } else if (element.webkitRequestFullscreen) {
            //             element.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
            //         } else if (element.msRequestFullscreen) {
            //             element.msRequestFullscreen();
            //         }
            //     }
            // });

            $('.inputdatepicker').datepick({
                dateFormat: 'yyyy-mm-dd'
            });

            $('.js-example-basic-multiple').select2();

            // TinyMCE editor Script
            tinymce.init({
                selector: ".tinymce",
                menubar: false,
                skin: 'light',
                plugins: [
                    "advlist autolink link image lists charmap print preview hr anchor pagebreak code  ",
                    "searchreplace wordcount visualblocks visualchars insertdatetime nonbreaking spellchecker",
                    "fullscreen table contextmenu directionality emoticons paste textcolor  "
                ],
                image_advtab: true,
                toolbar1: "bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | insertdatetime nonbreaking spellchecker contextmenu directionality paste textcolor codemirror | image | link unlink anchor | print preview |  forecolor backcolor | hr anchor pagebreak searchreplace wordcount visualblocks visualchars | code | fullscreen |  styleselect | fontselect fontsizeselect | table | cut copy paste",
                image_advtab: true,
            });

            const actualBtn = document.getElementById('pdf-upload');

            const fileChosen = document.getElementById('pdf-chosen');

            actualBtn.addEventListener('change', function() {
                fileChosen.textContent = this.files[0].name
            })
        });


        $(document).ready(function() {
            $(".view").attr('disabled', 'disabled');
            $('#edit').on('click', function() {
                $(".view").removeAttr('disabled');
                $('#edit').hide();
                $('#submit').show();
            });
            $('#edit-single-staff').on('hidden.bs.modal', function(event) {
                $(".view").attr('disabled', 'disabled');
                $('#edit').show();
                $('#submit').hide();
            });

            $('.assignToDepartment').click(function() {
                var id = $(this).attr("data-id");

                console.log("this is id")
                console.log(id)

                $('#ass_dept_id').val(id);
                $('#assign_course_to_dept').modal('show');
            });

            $('.assignToSubsidiary').click(function() {
                var id = $(this).attr("data-id");

                $('#ass_dept_id').val(id);
                $('#assign_course_to_subs').modal('show');
            });

            $('.assignToDivision').click(function() {
                var id = $(this).attr("data-id");

                $('#ass_dept_id').val(id);
                $('#assign_course_to_divs').modal('show');
            });

        });
    </script>

    {{--@if(isset($comment_page) && $comment_page =='yes')--}}
    <script type="text/javascript">
        $(function() {
            $('#comments-container').comments({
                <?php

                $user_id = Auth::id();


                $chat_image =  asset('hr/img/user.png');

                ?>

                profilePictureURL: "<?php echo $chat_image; ?>",
                currentUserId: "<?php echo $user_id; ?>",
                roundProfilePictures: true,
                enablePinging: false,
                enableAttachments: false,


                getComments: function(success, error) {
                    var course_id = "<?php echo $course->id; ?>";
                    var post_url = "<?php echo url('fetchcomments'); ?>";
                    setTimeout(function() {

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



                },

                postComment: function(data, success, error) {

                    console.log(data['created']);
                    // console.log(data['content']);
                    if (isNaN(data['id']) && isNaN(data['parent'])) {
                        var url = "<?php echo url('postcomment?jqcid=yes'); ?>";
                    } else {
                        var url = "<?php echo url('postcomment'); ?>";

                    }

                    setTimeout(function() {
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(url, {
                                'course_id': "<?php echo $course->id; ?>",
                                'content': data['content'],
                                // 'content_pings':ping_data,
                                'parent': data['parent'],
                                'jqcid': data['id'],
                                'parent_jqcid': data['parent'],
                                'raw_created': data['created']
                            },

                            success(data)
                        );
                    }, 500);


                },

                upvoteComment: function(commentJSON, success, error) {
                    console.log("a: ",commentJSON);
                    if (isNaN(commentJSON.id)) {
                        console.log('not a number');

                        var upvotesURL = "<?php echo url('likecomment'); ?>" + `/${commentJSON.id }` + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $course->id ?>";

                        var downvotesURL = "<?php echo url('likecomment'); ?>" + `/${commentJSON.id}` + '?down=yes&jqcid=yes';

                    } else {

                        console.log('a number');
                        var upvotesURL = "<?php echo url('likecomment'); ?>" + `/${commentJSON.id}`;
                        var downvotesURL = `<?php echo url('likecomment') . '/'; ?>${commentJSON.id}?down=yes`;

                        console.log(downvotesURL);
                    }


                    console.log(commentJSON.user_has_upvoted);

                    if (commentJSON.user_has_upvoted) {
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
    </script>
    {{--@endif--}}


</body>
@include('layouts.firebasepush')

@include('layouts.notify')
@include('layouts.courseTrackerJS')

</html>