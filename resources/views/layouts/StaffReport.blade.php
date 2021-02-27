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
    <link href="https://unpkg.com/video.js@7/dist/video-js.min.css" rel="stylesheet" />

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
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
{{--<script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>--}}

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
    // var barChartData = {
    //     // labels: ['Completed', 'Incomplete'],
    //     datasets: [{
    //         label: 'Completed Courses',
    //         backgroundColor: "#20A354",
    //         borderColor: "#20A354",
    //         borderWidth: 5,
    //         data: [3]
    //     }, {
    //         label: 'Incomplete Courses',
    //         backgroundColor: "#E5E5E5",
    //         borderColor: "#E5E5E5",
    //         borderWidth: 5,
    //         data: [7]
    //     }]
    //
    // };

    var ctx = document.getElementById('overall_data');

    new Chart(ctx, {
        type: 'horizontalBar',
        data: {
            labels: ["Complete", "Incomplete"],
            datasets: [{
                label: "",
                data: [{{ $completed_courses }}, {{ $incomplete_courses }}],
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

    $(document).ready(function () {
        var color = "20A354"
        document.documentElement.style.setProperty('--theme-color', `#${color}`);
        document.documentElement.style.setProperty('--primary-color', `#${color}`);
        $(".btn-success").css("background", `#${color}`);
        $(".btn--outline-success").css({"border": `#${color}`, "color": `#${color}`});
        $("#sidebar ul li a:hover").css("color", `#${color}`);
        $(".custom-file-container__custom-file__custom-file-control__button").css("background-color", `#${color}`);

        console.log('set')
        $('.navbar-toggler').on('click', function () {
            $('#sidebar').toggleClass('active');
            $('body').toggleClass('no-scroll');
        });
        $('#sidebarCollapse-1').on('click', function () {
            $('#sidebar').toggleClass('active');
            $('#navbar').addClass('d-block');
        });
        $('#add_user').click(function () {
            $('#show_user_form').show("slow")
        })
        $('#close').click(function () {
            $('#show_user_form').hide("slow")
        })
        if (document.getElementById("role_option") !== null) {
            var role_option = document.getElementById("role_option");
            role_option.addEventListener('change', setValue);
        }

        function setValue() {
            var content_options_value = role_option.options[role_option.selectedIndex].value;
            switch (content_options_value) {
                case 'HR':
                    $('#hr_roles').show()
                    $('#reviewer_roles').hide()
                    break;
                case 'Reviewer':
                    // code block
                    $('#reviewer_roles').show()
                    $('#hr_roles').hide()
                    break;
                default:
                    $('#hr_roles').show()
            }
        }
        if (document.getElementById("departmentSubmit")) {
            let dept_button = document.getElementById("departmentSubmit");
            dept_button.onclick = addDepartment;
        }

        function addDepartment() {
            let textInput = document.getElementById("departmentModalInput");
            let text = textInput.value;
            if (text === "") return;
            let node = document.createElement("input");
            node.value = text;
            node.setAttribute("readonly", true)
            node.setAttribute("class", "form-control form-control-sm my-2 col-lg-5 mr-2 add-input-close")
            node.onclick = function () {
                this.remove();
            }
            document.getElementById("departmentModalItems").appendChild(node);
            textInput.value = "";
        }

        $('.edit_course').click(function () {
            $('.course_form').show("slow")
        })
        $('.close_course_form').click(function () {
            $('.course_form').hide("slow")
        })
        $('.set_color').click(function (e) {
            var set_color = e.currentTarget.dataset.color;
            window.localStorage.setItem('color', `${set_color}`)
        })
        $('#show_settings').click(function () {
            $('#sidebar').animate({
                scrollTop: $(document).height()
            }, 1000)
        });
        $('#choose_template').click(function () {
            console.log('clea')
            if ($('#card_one').is(":visible")) {
                console.log($('#card_one').is(":visible"))
                $('#card_one').hide('slow');
                $('#card_two').show('slow');
            }
            else if ($('#card_two').is(":visible")) {
                $('#card_two').hide('slow');
                $('#card_three').show('slow');
                $('#choose_template').text('Finish');
            }
            else if ($('#card_three').is(":visible")) {
                window.location.href = `/dashboard/index.html`;
            }
        })
        if ($(".support_button").length) {
            $('.support_button').click(function () {
                $('.support-links').toggle('slow');
                $('#sidebar').animate({
                    scrollTop: $(document).height()
                }, 1000)
            })
        }
        if ($(".hide_upload").length) {
            $('.hide_upload').click(function () {
                $('.blog_upload').hide('slow');
                $('.text_upload').show('slow');
                $('.hide_upload').hide('slow');
            })
        }
        if ($(".display_image_upload").length) {
            $('.display_image_upload').click(function () {
                $('.blog_upload').show('slow');
                $('.hide_upload').show('slow');
                $('.text_upload').hide('slow');
                $('.dropzone').get(0).dropzone.hiddenFileInput.click();
            })
        }
        // bar chart if element exists
        if ($("#barChart").length) {
            var barChart1 = $("#barChart");
            var original = Chart.defaults.global.legend.onClick;
            Chart.defaults.global.legend.onClick = function (e, legendItem) {
                update_caption(legendItem);
                original.call(this, e, legendItem);
            };
            var data = {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sept", "Oct", "Nov", "Dec"]
                , datasets: [{
                    label: "Active Users"
                    , data: [20, 19, 30, 17, 28, 24, 72, 24, 25, 10, 50, 80]
                    , borderColor: "#20A354"
                    , backgroundColor: "rgba(0, 0, 0, 0)"
                    , borderWidth: 1
                }, {
                    label: "Enrolled Courses"
                    , data: [45, 29, 50, 5, 20, 83, 10, 47, 38, 24, 7, 14]
                    , borderColor: "#DD346B"
                    , backgroundColor: "rgba(0, 0, 0, 0)"
                    , borderWidth: 1
                }
                    , {
                        label: "Completed Courses"
                        , data: [70, 19, 13, 57, 79, 20, 47, 14, 50, 10, 50, 80]
                        , borderColor: "#238AC5"
                        , backgroundColor: "rgba(0, 0, 0, 0)"
                        , borderWidth: 1
                    }]
            };
            var myChart = new Chart(barChart1, {
                type: 'line'
                , data: data
                , options: {
                    scales: {
                        xAxes: [{
                            display: true
                            , ticks: {
                                fontSize: '11'
                                , fontColor: '#969da5'
                            }
                            , gridLines: {
                                color: 'rgba(0,0,0,0.05)'
                                , zeroLineColor: 'rgba(0,0,0,0.05)'
                            }
                        }]
                    }
                    , scaleLabel: function (label) {
                        return '$' + label.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                    , legend: {
                        display: true
                    }
                    , animation: {
                        animateScale: true
                    }
                }
            });
            var labels = {
                "Active Users": true
                , "Enrolled Courses": true
                , "Completed Courses": true
            };
            var caption = document.getElementById("caption");
            var update_caption = function (legend) {
                labels[legend.text] = legend.hidden;
                var selected = Object.keys(labels).filter(function (key) {
                    return labels[key];
                });
                var text = selected.length ? selected.join(" & ") : "nothing";
                caption.innerHTML = "The chart is displaying " + text;
            };
        }


        // staff chart if element exists
        if ($("#staffBarChart").length) {
            var barChart1 = $("#staffBarChart");
            var original = Chart.defaults.global.legend.onClick;
            Chart.defaults.global.legend.onClick = function (e, legendItem) {
                update_caption(legendItem);
                original.call(this, e, legendItem);
            };
            var data = {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sep", "Oct", "Nov", "Dec"]
                , datasets: [{
                    label: "Course Completion"
                    , data: [20, 19, 30, 17, 28, 24, 72, 24, 25, 10, 30, 40]
                    , borderColor: "#20A354"
                    , backgroundColor: "rgba(0, 0, 0, 0)",
                    borderWidth: 1
                }
                    , {
                        label: "Completed Courses"
                        , data: [70, 19, 13, 57, 79, 20, 47, 14, 50, 10, 50, 80]
                        , borderColor: "#238AC5"
                        , backgroundColor: "rgba(0, 0, 0, 0)",
                        borderWidth: 1
                    }]
            };


            var myChart = new Chart(barChart1, {
                type: 'line'
                , data: data
                , options: {
                    scales: {
                        xAxes: [{
                            display: true
                            , ticks: {
                                fontSize: '11'
                                , fontColor: '#969da5'
                            }
                            , gridLines: {
                                color: 'rgba(0,0,0,0.05)'
                                , zeroLineColor: 'rgba(0,0,0,0.05)'
                            }
                        }]
                    }
                    , scaleLabel: function (label) {
                        return '$' + label.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                    , legend: {
                        display: true
                    }
                    , animation: {
                        animateScale: true
                    }
                }
            });
            var labels = {
                "Course Completion": true
                , "Uncompleted Course": true
            };
            var caption = document.getElementById("caption");
            var update_caption = function (legend) {
                labels[legend.text] = legend.hidden;
                var selected = Object.keys(labels).filter(function (key) {
                    return labels[key];
                });
                var text = selected.length ? selected.join(" & ") : "nothing";
                caption.innerHTML = "The chart is displaying " + text;
            };
        }
        //			Pie chart
        if ($("#donutChart").length) {
            var ctx = document.getElementById("donutChart").getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'doughnut'
                , data: {
                    labels: ["Correct Answers", "Wrong Answers"]
                    , datasets: [{
                        backgroundColor: [
                            "#20A354"
                            , "#E5E5E5"
                        ]
                        , data: [70, 19]
                    }]
                }
                , option: {
                    legend: {
                        display: false,
                        position: 'bottom'
                    }
                    , animation: {
                        animateScale: true
                    }
                    , cutoutPercentage: 80
                }
            });
        }



        // staff chart if element exists
        if ($("#procastination").length) {
            var procastination = $("#procastination");
            var original = Chart.defaults.global.legend.onClick;
            Chart.defaults.global.legend.onClick = function (e, legendItem) {
                update_caption(legendItem);
                original.call(this, e, legendItem);
            };
            var data = {
                labels: ["Mon", "Tue", "Wed", "Thur", "Fri"]
                , datasets: [{
                    label: "Average Procrastination"
                    , data: [20, 5, 50, 17, 28]
                    , borderColor: `#${color}`
                    , backgroundColor: "rgba(0, 0, 0, 0)",
                    borderWidth: 2
                }]
            };


            var myChart = new Chart(procastination, {
                type: 'line'
                , data: data
                , options: {
                    scales: {
                        xAxes: [{
                            display: true
                            , ticks: {
                                fontSize: '11'
                                , fontColor: '#969da5'
                            }
                            , gridLines: {
                                color: 'rgba(0,0,0,0.05)'
                                , zeroLineColor: 'rgba(0,0,0,0.05)'
                            }
                        }]
                    }
                    , scaleLabel: function (label) {
                        return '$' + label.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                    , legend: {
                        display: false
                    }
                    , animation: {
                        animateScale: true
                    }
                }
            });


        }

        if ($("#progress_data").length) {
            var progress_data = $("#progress_data");

            // donut chart data
            var data = {
                labels: ["Correct Answers", "Wrong Answers"],
                datasets: [{
                    data: [{{ $totalCorrectQuizQuestion }}, {{ $totalWrongQuizQuestion }}],
                    backgroundColor: [`#${color}`,"#E5E5E5"],
                    hoverBackgroundColor: [`#${color}`, "#EFEFEF"],
                    borderWidth: 0
                }]
            };

            // -----------------
            // init donut chart
            // -----------------
            new Chart(progress_data, {
                type: 'doughnut',
                data: data,
                options: {
                    legend: {
                        display: false
                    },
                    animation: {
                        animateScale: true
                    },
                    cutoutPercentage: 80
                }
            });
        }


        if ($('.popular').length) {
            $('.popular').slick({
                slidesToShow: 5
                , slidesToScroll: 1
                , autoplay: false
                , autoplaySpeed: 1500
                , arrows: true
                , dots: false
                , pauseOnHover: true
                , responsive: [{
                    breakpoint: 768
                    , settings: {
                        slidesToShow: 4
                    }
                }, {
                    breakpoint: 520
                    , settings: {
                        slidesToShow: 1
                    }
                }]
                , nextArrow: '<button class="btn right-slide-arrow"><img src="img/right_arrow.svg" class="img-fluid px-2" alt="slide right"></button>'
                , prevArrow: '<button class="btn left-slide-arrow d-none"><i class="fa fa-angle-left fa-1x"></i></button>'
            });
        }

        if ($('.compose_message').length) {
            $('.compose_message').click(function(){
                $('.new_message').show()
                $('.chat_history').hide()
            });
        }

        if ($('.message_detail').length) {
            $('.message_detail').click(function(){
                $('.new_message').hide()
                $('.chat_history').show()
            });
        }

        if ($('#assign_staff').length) {
            $('#assign_staff').modal('show');
        }


        if ($('.select2').length) {
            $('.select2').select2();
        }

        if ($('#twemoji-picker').length) {
            $('#twemoji-picker').twemojiPicker();
            $('#twemoji-picker-1').twemojiPicker();
        }



        if($('.myUploader').length){
            var myUpload = new FileUploadWithPreview('myUploader', {
                text: {
                    chooseFile: 'Upload Photo..'
                    , browse: 'Upload'
                    , selectedCount: 'files selected'
                }
            })
        }

    });


    $(document).ready( function () {

        $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
        $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

        // Event listener to the two range filtering inputs to redraw on input
        $('#min, #max').change(function () {
            table.draw();
        });


        // if ($("#progress_data").length) {
        //     var progress_data = $("#progress_data");
        //     var progress_data = document.getElementById('progress_data');
        //
        //     // donut chart data
        //     var data = {
        //         labels: ["Correct Answerlos", "Wrong Answerlos"],
        //         datasets: [{
        //             data: [24, 70],
        //             backgroundColor: [`#${color}`,"#E5E5E5"],
        //             hoverBackgroundColor: [`#${color}`, "#EFEFEF"],
        //             borderWidth: 0
        //         }]
        //     };

            // -----------------
            // init donut chart
            // -----------------
            // new Chart(progress_data, {
            //     type: 'doughnut',
            //     data: data,
            //     options: {
            //         legend: {
            //             display: false
            //         },
            //         animation: {
            //             animateScale: true
            //         },
            //         cutoutPercentage: 80
            //     }
            // });
            //
            //
            // console.log()
        // }

    });
</script>



</body>
@include('layouts.notify')
@include('layouts.trackerJS')
</html>
