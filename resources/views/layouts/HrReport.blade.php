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
{{--    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">

</head>
<body class="dashboard-body">
<div id="addchat_app" data-baseurl="<?php echo url('') ?>" data-csrfname="<?php echo 'X-CSRF-Token' ?>"
     data-csrftoken="<?php echo csrf_token() ?>"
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

<div class="modal fade" id="sendReportToMaster" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Master Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url($master_report) }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="col-lg-6 my-2 border-right">
                            <div class="px-3 py-2">
                                <div class="form-row">
                                    <div class="form-group col-lg-11">
                                        <input type="text" value="" placeholder="Enter Emails" name="emails" class="form-control" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-row mt-3">
                        <div class="form-group col-lg-7">
                            <div class="px-3 py-2">
                                <button type="button" class="btn btn-outline--green ml-md-4 px-5 md-btn-block my-2">Cancel</button>
                                <button type="submit" class="btn btn-green px-5 md-btn-block my-2">Save</button>
                            </div>
                        </div>
                    </div>

            </form>
            </div>
            <div class="modal-footer">
{{--                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>--}}
                <button type="button" class="btn btn-primary">Send</button>
            </div>
        </div>
    </div>
</div>



<script src="{{ asset('hr/js/jquery.min.js') }}"></script>
<script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}" ></script>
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
<script src="{{ asset('hr/js/pick-a-color-1.2.3.min.js') }}"></script>
<script src="{{ asset('hr/js/tinycolor-0.9.15.min.js') }}"></script>
<script src="{{ asset('hr/js/jquery.minicolors.js') }}"></script>

<script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>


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


    $('.sendMasterReport').click(function() {
        var id = $(this).attr("data-id");

        // console.log("this is id")
        // console.log(id)

        // $('#ass_dept_id').val(id);
        $('#sendReportToMaster').modal('show');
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

        $('.inputdatepicker').datepick({dateFormat: 'yyyy-mm-dd'});
    });
</script>

<script type="text/javascript">
    $(document).on('click', '.help .dropdown-menu', function (e) {
        e.stopPropagation();
    });

    $(document).ready(function () {

        $('.js-example-basic-multiple').select2();

    });

    $(document).ready( function () {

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

@if(isset($report_staff_page) && $report_staff_page == 'yes')
    <script>
        $(document).ready( function () {
            var table = $('#staff').DataTable({
                initComplete: function () {
                    this.api().columns('.select-filter').every( function () {
                        var column = this;
                        var colTitle = this.header().innerHTML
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

                        column.data().unique().sort().each( function ( d, j ) {
                            select.children().append( '<option>'+d+'</option>' )
                        } );
                    } );
                    console.log("draw() callback; initializing Select2's.");
                    $('.fif').select2();
                },
                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
                // processing: true,
                // serverSide: true,
                // ajax: 'https://reqres.in/api/users',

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
@endif
@if(isset($reportpage) && $reportpage == 'yes')
    <script>
        $(document).ready( function () {
            var table = $('#staff').DataTable({
                initComplete: function () {
                    this.api().columns('.select-filter').every( function () {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><select class="custom-select fif font-14 w-100" name="department_filter"><option value="">'+colTitle+'</option></select></div>')
                            // .appendTo( $('#filters-area') )
                            .prependTo($('#filters-area'))
                            .on( 'change', function () {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).find(':selected').val()
                                );

                                column
                                    .search( val ? '^'+val+'$' : '', true, false )
                                    .draw();
                            } );

                        column.data().unique().sort().each( function ( d, j ) {
                            select.children().append( '<option>'+d+'</option>' )
                        } );
                    } );
                    console.log("draw() callback; initializing Select2's.");
                    $('.fif').select2();
                },
                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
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
@endif

<!-- 3. AddChat JS -->
<!-- Modern browsers -->
{{--<script type="module" src="{{ asset('assets/addchat/js/addchat.min.js') }}"></script>--}}
{{--<script nomodule src="{{ asset('assets/addchat/js/addchat-legacy.min.js') }} "></script>--}}
{{--<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
@include('layouts.firebasepush')
</body>
@include('layouts.notify')
</html>
