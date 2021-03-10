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
    <link rel="stylesheet" href="{{ asset('staff/css/star.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/tracking.css') }}">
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
@if(12==2)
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

{{--                    <li class="nav-item px-md-1">--}}
{{--                        <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">--}}
{{--                            <img src="{{ asset('staff/img/notification.svg') }}" alt="user name" class="">--}}
{{--                        </a>--}}
{{--                    </li>--}}

                    <li class="nav-item dropdown pr-md-4 pl-2">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
@endif

<div class="top_nav">
    <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
    <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
        <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
            <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                <a class="navbar-brand px-4 mx-auto" href="#">
                    <img src="{{ asset( $company->logo ?? '' ) }}" class="mw-10" alt="Davton logo">
                </a>
            </div>
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse p-3" id="navbarNav">
                <ul class="nav navbar-nav ml-auto">

                    <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->email }}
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

    @yield('content')
    <!-- Page Content  -->

</div>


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



@if(isset($staff_course_page) && $staff_course_page == 'yes')
    <script>
        $(document).ready(function (){

            $('.rateCourseModal').click(function() {
                var url = $(this).attr("data-url");

                $('#rateForm').get(0).setAttribute('action', url); //this works

                $('#rateCourseModal').modal('show');
            });

        });
    </script>
@endif

</body>
@include('layouts.notify')
@include('layouts.trackerJS')
</html>
