<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'Davton LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/favicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('staff/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/dataTables.bootstrap4.min.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('staff/js/solid.js') }}"></script>
    <script defer src="{{ asset('staff/js/fontawesome.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/custom.css') }}">
    <style>
        .form-control {
            font-size: 1rem;
            color: #B7B7B7;
        }
        .custom-select {
            color: #4F4F4F;
        }

        #learning_path_draft .modal-dialog {
            max-width: 440px !important;
        }

    </style>
</head>

<body class="dashboard-body">

<div class="top_nav">
    <img src="{{ asset('staff/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav py-0">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand py-0" href="#"><img src="{{ asset('staff/img/logo.svg') }}" class="mt-2" alt="Davton logo" width="" /></a>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item px-md-1">
                        <a class="nav-link text-dark" href="staff_message.html">
                            <img src="{{ asset('staff/img/mail.svg') }}" alt="Messages" class="mt-1">
                        </a>
                    </li>

                    <li class="nav-item px-md-1">
                        <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                            <img src="{{ asset('staff/img/notification.svg') }}" alt="user name" class="">
                        </a>
                    </li>

                    <li class="nav-item dropdown pr-md-4 pl-2">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="images/tobi.jpg') }}" style="border-radius: 50%;width: 30px">&nbsp; &nbsp; Hr247@asanta.com &nbsp;
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                            <a class="dropdown-item font-12" href="#">Log Out</a>
                            <a class="dropdown-item font-12" href="staff_settings.html">Setting</a>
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

    @yield('content')
    <!-- Page Content  -->

    <!--Notification Modal-->
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-left text-green">Notifications</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('staff/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>

                <div class="onboarding-content with-radient px-3 pt-3">

                    <div class="row">
                        <div class="col-lg-2">
                            <img src="{{ asset('staff/img/notify.png') }}" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('staff/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                    <hr class="mb-3 mt-0" />
                    <div class="row">
                        <div class="col-lg-2">
                            <img src="{{ asset('staff/img/notify.png') }}" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="{{ asset('staff/img/notification_time.png') }}" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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



<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="{{ asset('staff/js/jquery.min.js') }}"></script>
<!-- Popper.JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>
<!-- Bootstrap JS -->
<script src="{{ asset('staff/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('staff/js/chart.js/dist/Chart.min.js') }}"></script>
<script src="{{ asset('staff/js/utility.js') }}"></script>
<script type="text/javascript" src="{{ asset('staff/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('staff/js/dataTables.select.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('staff/js/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('staff/js/bootstrap-datepicker.js') }}"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
<script src="{{ asset('staff/js/utility.js') }}"></script>
<script>
    $(document).ready( function () {
        $(".view").attr('disabled','disabled');
        $('#edit').on('click', function () {
            $("input").removeAttr('disabled');
            $('#edit').hide();
            $('#submit').show();
        } );
        $('#edit-company').on('hidden.bs.modal', function (event) {
            $(".view").attr('disabled','disabled');
            $('#edit').show();
            $('#submit').hide();
        });
    });
</script>
<script>
    $(document).ready( function () {
        var table = $('#leaders').DataTable({
            initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var colTitle = this.header().innerHTML
                    var select = $('<div class="col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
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
            // processing: true,
            // serverSide: true,
            ajax: 'https://reqres.in/api/users',
            columns: [
                { data: 'id' },
                { data: 'last_name' },
                { data: 'id', render: function (dataField) { return `<span class="px-3 py-1 text-white result--green">`+dataField+`0</span> `; } },
                { data: 'id', render: function (dataField) { return  `
                                                        <div class="py-1 px-1 text-white trophy--blue m-0">
                                                            <img src="{{ asset('staff/img/cup.png') }}" class="img-fluid" />
                                                            <span class="ml-2">`+dataField+`9</span>
                                                        </div> `; } }
            ]
        });
        $('#searchbox').on( 'keyup', function () {
            table.search( this.value ).draw();
        } );



    });
</script>

</body>
@include('layouts.notify')
</html>
