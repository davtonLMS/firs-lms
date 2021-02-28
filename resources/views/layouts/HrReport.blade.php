<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'Davton LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('hr/img/favicon.png') }}">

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

    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">
</head>

<body class="dashboard-body">
<!-- 2. AddChat widget -->
<div id="addchat_app" data-baseurl="<?php echo url('') ?>" data-csrfname="<?php echo 'X-CSRF-Token' ?>"
     data-csrftoken="<?php echo csrf_token() ?>"
></div>

<div class="top_nav">
    <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav py-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand py-0" href="#">
                <img src="{{ asset( $company->logo ?? '' ) }}" class="mt-2" alt="Davton logo" width="" /></a>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item px-md-1">
                        <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                            <img src="{{ asset('hr/img/notification.svg') }}" alt="user name" class="">
                        </a>
                    </li>

                    <li class="nav-item dropdown pr-md-4 pl-2">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->email }}&nbsp;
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
    <div class="" style="margin-top: 65px;z-index: 99999;width: 100%;">
        @if(isset($subscription) && is_object($subscription))
            <?php $days_expire = days_between(date('Y-m-d'), $subscription->enddate); ?>
                @if($days_expire < 15)
                <div class="alert alert-danger alert-dismissible fade show py-2 text-white font-14" role="alert" style="background: #F44336;border: 0;border-radius: 0;">
                    <i class="fa fa-exclamation-triangle mr-2"></i>
                    Your subscription expires in {{ $days_expire }} days
                    <a href="{{ url('hr/billing') }}" class="alert-link text-white ml-3">Pay Now!</a>
                    <button type="button" class="close py-1" data-dismiss="alert" aria-label="Close">
                        <span class="font-14 mt-3" aria-hidden="true"><i class="fa fa-times"></i></span>
                    </button>
                </div>
                @endif
        @endif

    </div>
    <!-- Sidebar  -->
    @include('layouts.hr_sidebar')
    <!-- Page Content  -->
    @yield('content')

</div>

<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('hr/js/jquery.min.js') }}"></script>
<script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}" ></script>


<!-- Bootstrap JS -->
<script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('hr/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('hr/js/dataTables.select.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('hr/js/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('hr/js/bootstrap-datepicker.js') }}"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>


<script src="{{ asset('hr/js/chart.js/dist/Chart.min.js') }}"></script>

<script src="{{ asset('hr/js/file-upload-with-preview.min.js') }}"></script>

<script src="{{ asset('hr/js/select2.min.js') }}"></script>
<script src="{{ asset('hr/js/typeahead.js') }}"></script>
<script src="{{ asset('hr/js/modal.js') }}"></script>
<script type="text/javascript" src="{{ asset('tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('hr/js/pick-a-color-1.2.3.min.js') }}"></script>
<script src="{{ asset('hr/js/tinycolor-0.9.15.min.js') }}"></script>
<script src="{{ asset('hr/js/jquery.minicolors.js') }}"></script>

<script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>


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

        $('.inputdatepicker').datepick({dateFormat: 'yyyy-mm-dd'});

    });
</script>

<script type="text/javascript">
    $(document).on('click', '.help .dropdown-menu', function (e) {
        e.stopPropagation();
    });

    $(document).ready(function () {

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

    });

    $(document).ready( function () {

        var table = $('.data_table').DataTable({
            initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var colTitle = this.header().innerHTML
                    var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
                        .prependTo( $('#filters-area') )
                        .on( 'change', function () {
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );

                            column
                                .search( val ? '^'+val+'$' : '', true, false )
                                .draw();
                        } );

                    column.data().unique().sort().each( function ( d, j ) {
                        // select.append( '<option>'+d+'</option>' )
                    } );
                } );
            },
        });

        $('#searchbox').on( 'keyup', function () {
            table.search( this.value ).draw();
        } );

        $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
        $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

        // Event listener to the two range filtering inputs to redraw on input
        $('#min, #max').change(function () {
            table.draw();
        });
    });

    $(document).ready( function () {
        $(".view").attr('disabled','disabled');
        $('#edit').on('click', function () {
            $(".view").removeAttr('disabled');
            $('#edit').hide();
            $('#submit').show();
        } );
        $('#edit-single-staff').on('hidden.bs.modal', function (event) {
            $(".view").attr('disabled','disabled');
            $('#edit').show();
            $('#submit').hide();
        });
    });
</script>

<!-- 3. AddChat JS -->
<!-- Modern browsers -->
<script type="module" src="{{ asset('assets/addchat/js/addchat.min.js') }}"></script>
<script nomodule src="{{ asset('assets/addchat/js/addchat-legacy.min.js') }} "></script>
</body>
@include('layouts.notify')
</html>
