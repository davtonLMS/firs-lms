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
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
    <link href="https://unpkg.com/video.js@7/dist/video-js.min.css" rel="stylesheet" />

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
{{--    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">--}}
{{--    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">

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



<script src="{{ asset('staff/js/chart.js/dist/Chart.min.js') }}"></script>
<script src="{{ asset('staff/js/utility.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>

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

<script>
    $(document).ready( function () {
        var table = $('#staff').DataTable({
            initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var colTitle = this.header().innerHTML
                    // var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
                    //     .prependTo( $('#filters-group') )
                    //     .on( 'change', function () {
                    //         var val = $.fn.dataTable.util.escapeRegex(
                    //             $(this).val()
                    //         );

                    var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><select class="custom-select fif font-14 w-100" name="department_filter"><option value="">'+colTitle+'</option></select></div>')
                        // .appendTo( $('#filters-area') )
                        .prependTo($('#filters-group'))
                        .on( 'change', function () {
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).find(':selected').val()
                            );


                            column
                                .search( val ? '^'+val+'$' : '', true, false )
                                .draw();
                        } );

                    // column.data().unique().sort().each( function ( d, j ) {
                    //     // select.append( '<option>'+d+'</option>' )
                    // } );

                    column.data().unique().sort().each( function ( d, j ) {
                        select.children().append( '<option>'+d+'</option>' )
                    } );

                } );
            },
            lengthMenu: [5, 10, 20, 50, 100, 200, 500],
            // processing: true,
            // serverSide: true,
            // ajax: 'https://reqres.in/api/users',
            // ajax: {'url' : 'https://jsonplaceholder.typicode.com/users/', "dataSrc": ""},
            // columns: [
            //     { data: 'id' },
            //     { data: 'name' },
            //     { data: 'id' },
            //     { data: 'company.name' },
            //     { data: 'company.name' },
            // ]
        });

        $('.searchitem').on('keyup', function () {
            table.column(1).search( this.value ).draw();
            $(this).parent().parent().parent().find('.export-table').show();
            if($(this).val() != ''){
                $(this).parent().parent().parent().find('.export-table').hide();
            }
        });


        // $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
        // $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

        // Event listener to the two range filtering inputs to redraw on input
        $('#min, #max').change(function () {
            table.draw();
        });



    });
</script>


{{--<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
@include('layouts.firebasepush')
</body>
@include('layouts.notify')
@include('layouts.trackerJS')
</html>
