<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('admin/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>{{ $title ?? 'Admin'.' | '.getConfig('app.name') }}</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

    <!-- CSS Files -->
    <link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/css/now-ui-dashboard.css?v=1.0.1') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/css/now-ui-dashboard-pp.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/css/now-ui-kit.css') }}" rel="stylesheet" />
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="{{ asset('admin/assets/demo/demo.css') }}" rel="stylesheet" />
    <!-- CSS Just for Customising purpose -->
<!-- <link href="{{ asset('admin/assets/css/custom.css') }}" rel="stylesheet" /> -->
    <link href="{{ asset('admin/assets/css/custom-new.css') }}" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/css/jquery.datepick.css') }}">


    <!-- Related css to this page -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/morrisjs/css/morris.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/css/daterangepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/fullcalendar/css/fullcalendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/fullcalendar/css/fullcalendar.print.min.css') }}" media="print">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/select2/css/select2.min.css') }}">



    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jquery-datatables/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jquery-datatables/css/dataTables.responsive.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jquery-datatables/css/dataTables.tableTools.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jquery-datatables/css/dataTables.colVis.min.css') }}">

</head>

<body class="">
<div class="wrapper ">
    <div class="sidebar sidebar-custom" data-color="#9a7f37">

        <div class="logo">
            <a href="<?php echo url('admindashboard'); ?>" class="simple-text">
                <img src="{{ asset('admin/img/logo.svg') }}" class="img-responsive" alt="Image" style="height: 80px">
            </a>
        </div>

        @include('layouts.admin_sidebar')
    </div>
    <!-- Sidebar -->

    <div class="main-panel">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-transparent  navbar-absolute bg-primary fixed-top">
            <div class="container-fluid">
                <div class="navbar-wrapper">
                    <div class="navbar-toggle">
                        <button type="button" class="navbar-toggler">
                            <span class="navbar-toggler-bar bar1"></span>
                            <span class="navbar-toggler-bar bar2"></span>
                            <span class="navbar-toggler-bar bar3"></span>
                        </button>
                    </div>
                    <!-- BreadCrumb -->
                    <ul class="breadcrumb breadcrumb-custom">
                        <li class="breadcrumb-item">
                            <a href="" class="breadcrumb-active">Dashboard</a>
                        </li>
                    </ul>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-bar navbar-kebab"></span>
                    <span class="navbar-toggler-bar navbar-kebab"></span>
                    <span class="navbar-toggler-bar navbar-kebab"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navigation">
                    <ul class="navbar-nav">
                        <!--   -->
                        <!--  -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="text-transform: none">
                                <i class="now-ui-icons users_single-02"></i>
                                <?php echo Auth::user()->email; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                                <a class="dropdown-item" href="<?php echo url('logout'); ?>">Sign out</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    @yield('content')

    <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">

                <div class="copyright">
                    &copy;
                    <script>
                        document.write(new Date().getFullYear())
                    </script>, <?php echo config('app.name'); ?> All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</div>
</body>
<!--   Core JS Files   -->
<script src="{{ asset('admin/assets/js/core/jquery.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/core/bootstrap.min.js') }}"></script>

<script src="{{ asset('admin/assets/js/plugins/chartjs.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugins/bootstrap-notify.js') }}"></script>
<script src="{{ asset('admin/assets/js/now-ui-dashboard.js?v=1.0.1') }}"></script>
<script src="{{ asset('admin/assets/js/now-ui-kit.js') }}"></script>
<script src="{{ asset('admin/assets/js/custom.js') }}"></script>
<script src="{{ asset('admin/assets/demo/demo.js') }}"></script>

<!-- Related JavaScript Library to This Pagee -->
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-sparkline/js/jquery.sparkline.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/morrisjs/js/raphael.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/easy-pie-chart/js/jquery.easypiechart.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/momentjs/js/moment.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/js/daterangepicker.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-ui/js/jquery-ui.custom.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/fullcalendar/js/fullcalendar.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/select2/js/select2.min.js') }}"></script>


<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-datatables/js/dataTables.bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-datatables/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-datatables/js/dataTables.tableTools.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/jquery-datatables/js/dataTables.colVis.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/assets/vendors/tinymce/tinymce.min.js') }}"></script>


<script type="text/javascript" src="{{ asset('admin/js/jquery.plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('admin/js/jquery.datepick.js') }}"></script>

<script>

    function changeStatus(txn_id, status_id) {
        $("#statusNominalSelect option[value='"+status_id+"']").attr("selected","selected");
        $("#shareNominalInput").val(txn_id);
        $('#myNominalModal').modal({show: true })
    }

    $(function(){
        // bind change event to select
        $('.dynamic_select').on('change', function () {
            var url = $(this).val(); // get selected value
            if (url) { // require a URL
                window.location = url; // redirect
            }
            return false;
        });


        // Select Script
        $('.select2').select2({
            allowClear: true,
            width: '100%'
        });


        $(document).ready(function(){
            $('.inputdatepicker').datepick({dateFormat: 'yyyy-mm-dd'});
            // $('.koredatepicker').timepicker({});
        });

    });


    $(document).ready(function () {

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


    $(document).ready(function () {

        $('#datatable').DataTable({
            "pagingType": "full_numbers",
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records",
            }

        });

        var table = $('#datatable').DataTable();

        // Edit record
        table.on('click', '.edit', function () {
            $tr = $(this).closest('tr');

            var data = table.row($tr).data();
            alert('You press on Row: ' + data[0] + ' ' + data[1] + ' ' + data[2] + '\'s row.');
        });

        // Delete a record
        table.on('click', '.remove', function (e) {
            $tr = $(this).closest('tr');
            table.row($tr).remove().draw();
            e.preventDefault();
        });

        //Like record
        table.on('click', '.like', function () {
            alert('You clicked on Like button');
        });

        $("#datatable_wrapper").removeClass("form-inline");
    });



    // daterange picker
    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }
    cb(moment().subtract(29, 'days'), moment());

    $('#reportrange').daterangepicker({
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    // easy pie chart
    $('.piechart').easyPieChart({
        size: 60

    })

    /* Morris Area Chart */
    var data = [
            { y: '2014', a: 4, b: 1 },
            { y: '2015', a: 8, b: 0 },
            { y: '2016', a: 5, b: 2 },
            { y: '2017', a: 10, b: 0 },
            { y: '2018', a: 4, b: 1 },
            { y: '2019', a: 16, b: 3 },
            { y: '2020', a: 5, b: 1 },
            { y: '2021', a: 11, b: 5 },
            { y: '2022', a: 6, b: 2 },
            { y: '2023', a: 11, b: 3 },
            { y: '2024', a: 30, b: 2 },
            { y: '2025', a: 13, b: 0 },
            { y: '2026', a: 4, b: 2 },
            { y: '2027', a: 3, b: 8 },
            { y: '2028', a: 3, b: 0 },
            { y: '2029', a: 6, b: 0 },
        ],
        config = {
            data: data,
            xkey: 'y',
            ykeys: ['a', 'b'],
            labels: ['Total Income', 'Total Outcome'],
            fillOpacity: 0.6,
            hideHover: 'auto',
            behaveLikeLine: true,
            resize: true,
            pointFillColors: ['#ffffff'],
            pointStrokeColors: ['black'],
            lineColors: ['blue'],

            pointFillColors: ['#00ff00'],
            lineWidth: [1],
            pointSize: [.5],
            hideHover: 'always'
        };
    config.element = 'areaChart';
    Morris.Area(config);
    // Morris Area Chart



    $("#pie1").sparkline('html', {
        type: 'pie',
        width: '45%',
        height: '78px'
    });
    $("#pie2").sparkline('html', {
        type: 'pie',
        width: '45%',
        height: '78px'
    });




    // Processor
    $('#line-processorload').sparkline('html', {
        fillColor: false,

        height: '50px',
        width: '78px'
    });

    $('#line-memory').sparkline('html', {
        fillColor: false,

        height: '50px',
        width: '78px'
    });

    $('#line-bandwidth').sparkline('html', {
        fillColor: false,

        height: '50px',
        width: '78px'
    });

    $('#line-disk').sparkline('html', {
        fillColor: false,

        height: '50px',
        width: '78px'
    });
    // Processor
</script>
</html>
@include('layouts.notify')
