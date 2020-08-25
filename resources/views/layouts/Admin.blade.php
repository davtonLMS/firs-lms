<!DOCTYPE html>
<html>

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
        <meta name="description" content="DavtonLearn">
        <meta name="author" content="">
        <title>{{ $title ?? '' }}</title>
        <link rel="shortcut icon" href="{{ asset('admin/img/favicon.png') }}">

        <!-- Bootstrap CSS CDN -->
        <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/mailbox.css') }}">

        <!-- Our Custom CSS -->
        <link rel="stylesheet" href="{{ asset('admin/css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/file-upload-with-preview.min.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">



        <!-- Font Awesome JS -->
        <script defer src="{{ asset('admin/js/solid.js') }}"></script>
        <script defer src="{{ asset('admin/js/fontawesome.js') }}"></script>
    </head>

    <body class="dashboard-body">

        <div class="top_nav">
            <img src="{{ asset('admin/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
            <div class="container-fluid dashboard_nav py-0">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <a class="navbar-brand py-0" href="#"><img src="{{ asset('admin/img/logo.svg') }}" class="mt-2" alt="Davton logo" width="" /></a>
                    <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="nav navbar-nav ml-auto">

                            <li class="nav-item px-md-1">
                                <a class="nav-link text-dark" href="message.html" data-target="#">
                                    <img src="{{ asset('admin/img/mail.svg') }}" alt="Messages" class="mt-1">
                                </a>
                            </li>

                            <li class="nav-item px-md-1">
                                <a class="nav-link text-dark" href="#" data-target="#notifications" data-toggle="modal">
                                    <img src="{{ asset('admin/img/notification.svg') }}" alt="user name" class="">
                                </a>
                            </li>

                            <li class="nav-item dropdown pr-md-4 pl-2">
                                <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="py-1 px-2" style="border-radius: 3px; background-color: white; color: #14AD51">M</span>&nbsp; &nbsp;
                                    {{ Auth::user()->email }} &nbsp;
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                                    <a class="dropdown-item font-12" href="#">Log Out</a>
                                    <a class="dropdown-item font-12" href="settings.html">Setting</a>
                                </div>
                            </li>

                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <div class="wrapper">
            <!-- Sidebar  -->
            <nav id="sidebar" class="">
                <div class="sidebar-header">
                    <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
                        <img src="{{ asset('admin/img/hamburger.svg') }}" />
                    </button>
                </div>

                @include('layouts.admin_sidebar')
            </nav>
            @yield('content')
            <!-- Page Content  -->
        </div>


        <script src="{{ asset('admin/js/jquery.min.js') }}"></script>
        <script src="{{ asset('admin/js/libs/popper.js/1.14.0/umd/popper.min.js') }}" ></script>
        <script src="{{ asset('admin/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('admin/js/chart.js/dist/Chart.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('admin/js/jquery.dataTables.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('admin/js/dataTables.select.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('admin/js/dataTables.bootstrap4.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('admin/js/bootstrap-datepicker.js') }}"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>

        <script type="text/javascript" src="{{ asset('tinymce/tinymce.min.js') }}"></script>
        <script src="{{ asset('admin/js/select2.min.js') }}"></script>
        <script src="{{ asset('admin/js/utility.js') }}"></script>
        <script src="{{ asset('admin/js/file-upload-with-preview.min.js') }}"></script>

        <script>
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


            $(document).ready( function () {

                // $(document).ready(function() {
                    // $('.data_table').DataTable();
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
                        // processing: true,
                        // serverSide: true,
                        // ajax: 'https://reqres.in/api/users',
                        // columns: [
                        //     { data: 'id' },
                        //     { data: 'last_name' },
                        //     { data: 'id', render: function (dataField) { return dataField+'0'; } },
                        //     { data: 'id', render: function (dataField) { return dataField+'5'; } },
                        //     { data: 'id', render: function (dataField) { return dataField+'2'; } },
                        //     { data: 'last_name' },
                        //     { data: 'first_name' },
                        //     { data: 'id', render: function (dataField) { return '2020/04/0'+dataField; } },
                        //     {
                        //         "data": null,
                        //         "defaultContent": `
                        //                     <button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline" data-toggle="modal" data-target="#edit-company">View Detail</button>
                        //                     <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        //                         <i class="fa fa-caret-down"></i>
                        //                     </a>
                        //                     <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        //                         <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#edit-company">View</a>
                        //                         <a class="dropdown-item font-12" href="c_reports.html">Company Report</a>
                        //                         <a class="dropdown-item font-12" href="c_leaderboard.html">Leaderboard</a>
                        //                         <a class="dropdown-item font-12" href="c_staff.html">Staff</a>
                        //                         <a class="dropdown-item font-12" href="c_department.html">Departments</a>
                        //                         <a class="dropdown-item font-12" href="c_courses.html">Courses</a>
                        //                         <a class="dropdown-item font-12" href="#">Disable</a>
                        //                         <a class="dropdown-item font-12" href="#">Delete</a>
                        //                     </div>
                        //                     `
                        //     }
                        // ]
                    });



                // } );

                // var table = $('#leaders').DataTable({
                //     initComplete: function () {
                //         this.api().columns('.select-filter').every( function () {
                //             var column = this;
                //             var colTitle = this.header().innerHTML
                //             var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
                //                 .prependTo( $('#filters-area') )
                //                 .on( 'change', function () {
                //                     var val = $.fn.dataTable.util.escapeRegex(
                //                         $(this).val()
                //                     );
                //
                //                     column
                //                         .search( val ? '^'+val+'$' : '', true, false )
                //                         .draw();
                //                 } );
                //
                //             column.data().unique().sort().each( function ( d, j ) {
                //                 // select.append( '<option>'+d+'</option>' )
                //             } );
                //         } );
                //     },
                //     // processing: true,
                //     // serverSide: true,
                //     ajax: 'https://reqres.in/api/users',
                //     columns: [
                //         { data: 'id' },
                //         { data: 'last_name' },
                //         { data: 'last_name' },
                //         { data: 'id', render: function (dataField) { return '1'+dataField; } },
                //         { data: 'id', render: function (dataField) { return '2020/04/0'+dataField; } },
                //         {
                //             "data": null,
                //             "defaultContent": `<button class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline" data-toggle="modal" data-target="#edit-department">Edit Detail</button>
                //                                 <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                //                                 <i class="fa fa-caret-down"></i>
                //                             </a>
                //                                 <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                //                                     <a class="dropdown-item font-12 d-lg-none" href="#" data-toggle="modal" data-target="#edit-department">Edit</a>
                //                                     <a class="dropdown-item font-12" href="view_staff.html">View Staff</a>
                //                                     <a class="dropdown-item font-12" href="#">Delete</a>
                //                                 </div>`
                //         }
                //     ]
                // });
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
        </script>

    @if(isset($addcoursepage) && $addcoursepage == 'yes' )
        <script>
            var myUpload = new FileUploadWithPreview('myUploader',{
                text: {
                    chooseFile: 'Upload Course Photo..',
                    browse: 'Upload',
                    selectedCount: 'files selected'
                }
            })

            $('input.cost').keyup(function(event) {

                // skip for arrow keys
                if(event.which >= 37 && event.which <= 40) return;

                // format number
                $(this).val(function(index, value) {
                    return value
                        .replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
                        ;
                });
            });
        </script>
        <script>
            $("#free").change(function() {
                if(this.checked) {
                    $('.cost').prop('disabled','true')
                }
                else{
                    $('.cost').removeAttr('disabled')
                }
            });
        </script>
    @endif

    @if(isset($add_course_content) && $add_course_content == 'yes' )
        <script>
            $(document).ready(function(){
                $('.c-type').on('change', function() {
                    var c = $(this).val();
                    $(".d-text").hide();
                    $(".d-video").hide();
                    $(".d-scorm").hide();
                    if(c == "text"){
                        $(".d-text").show();
                    }
                    else if(c == "video"){
                        $(".d-video").show()
                    }
                    else if(c == "scorm"){
                        $(".d-scorm").show()
                    }
                })
            })
        </script>
    @endif

    @if(isset($reportpage) && $reportpage == 'yes')
        <script>

            var MONTHS = ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'];

            var barChartData = {
                labels: ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'],
                datasets: [{
                    label: 'Course Completion',
                    backgroundColor: "#20A354",
                    borderColor: "#20A354",
                    borderWidth: 1,
                    data: [20, 19, 13, 50, 95]
                }, {
                    label: 'Uncompleted Course ',
                    backgroundColor: "#E5E5E5",
                    borderColor: "#E5E5E5",
                    borderWidth: 1,
                    data: [
                        57, 79, 20, 47, 60,
                    ]
                }]

            };

            var ctx = document.getElementById('overall_data');

            new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontSize: '11',
                                fontColor: '#969da5'
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: 'rgba(0,0,0,0.05)'
                            },
                            barThickness: 5,
                            categoryPercentage: 0.2
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: '#6896f9'
                            }
                        }]
                    },
                    legend: {
                        display: false
                    },
                    animation: {
                        animateScale: true
                    }
                }
            });


        </script>
    @endif

    @if(isset($webinarpage) && $webinarpage == 'yes')
        <script>
            $(document).ready( function () {
                $(".view").attr('disabled','disabled');
                $('#edit').on('click', function () {
                    $(".view").removeAttr('disabled');
                    $('#edit').hide();
                    $('#submit').show();
                } );
                $('#webinar').on('hidden.bs.modal', function (event) {
                    $(".view").attr('disabled','disabled');
                    $('#edit').show();
                    $('#submit').hide();
                });
            });

            $('.js-data-example-ajax').select2({
                ajax: {
                    url: 'https://reqres.in/api/users',
                    dataType: 'json'
                    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                }
            });

            $("#check1").change(function() {
                if(this.checked) {
                    $('.check1').prop('disabled','true')
                }
                else{
                    $('.check1').removeAttr('disabled')
                }
            });

            $("#check2").change(function() {
                if(this.checked) {
                    $('.check2').prop('disabled','true')
                }
                else{
                    $('.check2').removeAttr('disabled')
                }
            });

            $("#check3").change(function() {
                if(this.checked) {
                    $('.check3').prop('disabled','true')
                }
                else{
                    $('.check3').removeAttr('disabled')
                }
            });

            $("#check4").change(function() {
                if(this.checked) {
                    $('.check4').prop('disabled','true')
                }
                else{
                    $('.check4').removeAttr('disabled')
                }
            });
        </script>
        <script>
            var myUpload = new FileUploadWithPreview('myUploader',{
                text: {
                    chooseFile: 'Upload Webinar Cover',
                    browse: 'Upload',
                    selectedCount: 'files selected'
                }
            })

            $('input.cost').keyup(function(event) {

                // skip for arrow keys
                if(event.which >= 37 && event.which <= 40) return;

                // format number
                $(this).val(function(index, value) {
                    return value
                        .replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
                        ;
                });
            });
        </script>
        <script>
            var myUpload = new FileUploadWithPreview('myUploaderUpdate',{
                text: {
                    chooseFile: 'Upload Webinar Cover',
                    browse: 'Upload',
                    selectedCount: 'files selected'
                }
            })

            $('input.cost').keyup(function(event) {

                // skip for arrow keys
                if(event.which >= 37 && event.which <= 40) return;

                // format number
                $(this).val(function(index, value) {
                    return value
                        .replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
                        ;
                });
            });
        </script>
    @endif


    @if(isset($course_report_page) && $course_report_page = 'yes')
        <script>
            var color = "20A354"

            var MONTHS = ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'];

            var barChartData = {
                labels: ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'],
                datasets: [{
                    label: 'Course Completion',
                    backgroundColor: `#${color}`,
                    borderColor: `#${color}`,
                    borderWidth: 1,
                    data: [20, 19, 13, 50, 95]
                }, {
                    label: 'Uncompleted Course ',
                    backgroundColor: "#E5E5E5",
                    borderColor: "#E5E5E5",
                    borderWidth: 1,
                    data: [
                        57, 79, 20, 47, 60,
                    ]
                }]

            };

            var ctx = document.getElementById('overall_data');

            new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontSize: '11',
                                fontColor: '#969da5'
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: 'rgba(0,0,0,0.05)'
                            },
                            barThickness: 5,
                            categoryPercentage: 0.2
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: '#6896f9'
                            }
                        }]
                    },
                    legend: {
                        display: false
                    },
                    animation: {
                        animateScale: true
                    }
                }
            });
        </script>
    @endif

    </body>
@include('layouts.notify')
</html>
