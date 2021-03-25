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
    <link rel="stylesheet" href="{{ asset('css/drop.css') }}">

        <!-- Our Custom CSS -->
        <link rel="stylesheet" href="{{ asset('admin/css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/file-upload-with-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.datepick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />





    <!-- Font Awesome JS -->
        <script defer src="{{ asset('admin/js/solid.js') }}"></script>
        <script defer src="{{ asset('admin/js/fontawesome.js') }}"></script>

    @if(isset($webinarpage) && $webinarpage == 'yes')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
        <style type="text/css">
            .select2-container--default .select2-search--inline .select2-search__field{
                width: 100%!important;
            }
        </style>
    @endif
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
                            <li class="nav-item dropdown pr-md-4 pl-2">
                                <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->firstname.' '.Auth::user()->lastname }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                                    <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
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
        <script src="{{ asset('hr/js/modal.js') }}"></script>
        <script src="{{ asset('admin/js/file-upload-with-preview.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

        <script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>

    <script>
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

                $(".datepicker").datepick({dateFormat: 'yyyy-mm-dd'});


                $('.inputdatepicker').datepick({dateFormat: 'yyyy-mm-dd'});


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

                $('.js-example-basic-multiple').select2();

                $('#searchbox').on( 'keyup', function () {
                    table.search( this.value ).draw();
                } );

                // $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
                // $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

                $('#min').datepick({dateFormat: 'yyyy-mm-dd'});
                $('#max').datepick({dateFormat: 'yyyy-mm-dd'});

                // Event listener to the two range filtering inputs to redraw on input
                $('#min, #max').change(function () {
                    table.draw();
                });
            });



            const actualBtn = document.getElementById('pdf-upload');

            const fileChosen = document.getElementById('pdf-chosen');

            actualBtn.addEventListener('change', function(){
                fileChosen.textContent = this.files[0].name
            })
        </script>

    @include('layouts.dynamic')

    <script type="text/javascript">
            $(document).ready(function(){
                $('.play-item').on('click', function(){
                    id = $(this).attr('id');
                    $('.play-item').css('color','black')
                    $(this).css('color','#00923a')
                    $('.vid-player').attr('src',id)
                })
            })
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

            @if(isset($completed_courses))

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
            @endif

            @if(isset($totalCorrectQuizQuestion))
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


            });
            @endif


        </script>
    @endif

    @if(isset($company_course_page) && $company_course_page == 'yes')
        <script>
            $(document).ready(function (){
                $('.assignStaffToCoursee').click(function() {
                    var course_id = $(this).attr("data-cid");

                    $('#staff_course_id').val(course_id);
                    $('#assignCourseToStaff').modal('show');
                });
            });


        </script>
    @endif

    @if(isset($webinarpage) && $webinarpage == 'yes')
        <script>
            $(document).ready(function (){
                $('.adminEditWebinar').click(function() {
                    var id = $(this).attr("data-id");
                    var name = $(this).attr("data-name");
                    var link = $(this).attr("data-link");
                    var date = $(this).attr("data-date");
                    var start_time = $(this).attr("data-start_time");
                    var end_time = $(this).attr("data-end_time");
                    var cost = $(this).attr("data-cost");
                    var participants = $(this).attr("data-participants");
                    var speaker = $(this).attr("data-speaker");
                    var speaker_bio = $(this).attr("data-speaker_bio");
                    var description = $(this).attr("data-description");



                    $('#web_id').val(id);
                    $('#web_name').val(name);
                    $('#web_link').val(link);
                    $('#web_date').val(date);
                    $('#web_start_time').val(start_time);
                    $('#web_end_time').val(end_time);
                    $('#web_cost').val(cost);
                    $('#web_participants').val(participants);
                    $('#web_speaker').val(speaker);
                    $('#web_speaker_bio').val(speaker_bio);
                    $('#web_description').val(description);
                    $('#editWebinar').modal('show');
                });

                $('.adminEditPath').click(function() {
                    var level = $(this).attr("data-level");
                    var name = $(this).attr("data-name");
                    var id = $(this).attr("data-id");

                    $('#path_id').val(id);
                    $('#path_name').val(name);
                    $('#path_level').val(level);

                    $('#edit-path-Modal').modal('show');
                });

                $('.adminGroupAssignCourse').click(function() {
                    var group_id = $(this).attr("data-id");
                    var url = "{{ url('api/company/getgroup') }}" + "/" + group_id

                    //get courses
                    $.get( url, function( data ) {
                        // console.log(data)
                        var toAppend = '';
                        $.each(data.data, function(i,o){
                            toAppend += '<option value="'+o.id+'">'+o.name+'</option>';
                        });

                        $('#adminAssignCourse').append(toAppend);

                        $('#groupIdCourse').val(group_id);
                    }, "json" );


                    $('#assign_course_to_staff_group').modal('show');
                });
            });

            $(document).ready(function(){
                $('.chat-conversation').hide();

                function formatRepo (repo) {
                    if (repo.loading) {
                        return repo.text;
                    }

                    var $container = $(
                        "<div class='select2-result-repository clearfix'>" +
                        "<div class='select2-result-repository__title'></div>" +
                        "</div>" +
                        "</div>" +
                        "</div>"
                    );

                    $container.find(".select2-result-repository__title").text(repo.first_name);

                    return $container;
                }

                function formatRepoSelection (repo) {
                    return repo.first_name || repo.text;
                }

                $(".create-webinars").select2();

                $('.create-webinar').select2({
                    placeholder: "Select Users",
                    dropdownParent: $("#create-webinar"),
                    ajax: {
                        url: "{{ url('gethrs') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term, // search term
                                page: params.page
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.data,
                                pagination: {
                                    more: (params.page * 30) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    templateResult: formatRepo,
                    templateSelection: formatRepoSelection

                })
                $('.select-cat').select2({
                    placeholder: "Select Categories",
                    dropdownParent: $("#create-webinar"),
                    ajax: {
                        url: "https://reqres.in/api/users",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term, // search term
                                page: params.page
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.data,
                                pagination: {
                                    more: (params.page * 30) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    templateResult: formatRepo,
                    templateSelection: formatRepoSelection

                })

                $('.edit-cat').select2({
                    placeholder: "Select Categories",
                    dropdownParent: $("#edit-webinar"),
                    ajax: {
                        url: "https://reqres.in/api/users",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term, // search term
                                page: params.page
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.data,
                                pagination: {
                                    more: (params.page * 30) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    templateResult: formatRepo,
                    templateSelection: formatRepoSelection
                })
            })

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


            var myUpload = new FileUploadWithPreview('myUploader',{
                text: {
                    chooseFile: 'Upload Webinar Cover',
                    browse: 'Upload',
                    selectedCount: 'files selected'
                }
            })

            var myUpload2 = new FileUploadWithPreview('myUploader2',{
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


            var myUpload = new FileUploadWithPreview('myUploaderUpdate',{
                text: {
                    chooseFile: 'Upload Webinar Cover',
                    browse: 'Upload',
                    selectedCount: 'files selected'
                }
            })
            var myUpload2 = new FileUploadWithPreview('myUploaderUpdate',{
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

    @if(isset($staffpage) && $staffpage == 'yes')
            <script>
                $(document).ready(function (){
                    $('.adminEditStaff').click(function() {
                        var user_id = $(this).attr("data-uid");
                        var company_id = $(this).attr("data-cid");
                        var gender_id = $(this).attr("data-gid");

                        var url = "{{ url('api/company/userdepartment') }}" + "/" + user_id

                        //get and set gender options
                        $.get( "{{ url('api/get/gender') }}", function( data ) {
                            var appendGender = '';
                            $.each(data.data, function(i,o){
                                if(o.id == gender_id)
                                {
                                    appendGender += '<option selected value="'+o.id+'">'+o.name+'</option>';
                                } else {
                                    appendGender += '<option value="'+o.id+'">'+o.name+'</option>';
                                }
                            });

                            $('#genders').append(appendGender);
                        }, "json" );


                        //get departments
                        $.get( url, function( data ) {
                            // console.log(data)
                            var user = data.data.user
                            var toAppend = '';
                            $.each(data.data.department, function(i,o){
                                if(o.id == user.department_id)
                                {
                                    toAppend += '<option selected value="'+o.id+'">'+o.name+'</option>';
                                } else {
                                    toAppend += '<option value="'+o.id+'">'+o.name+'</option>';
                                }
                            });

                            $('#departments').append(toAppend);

                            //append user details
                            $('#fname').val(user.firstname);
                            $('#lname').val(user.lastname);
                            $('#email').val(user.email);
                            $('#uid').val(user.id);
                            $('#sid').val(user.staffid);
                            $('#sph').val(user.phone);
                            $('#staff_level').val(user.stafflevel);
                        }, "json" );


                        $('#edit-single-staff').modal('show');
                    });


                    $('.adminEditGroup').click(function() {
                        var group_id = $(this).attr("data-id");
                        var groupname = $(this).attr("data-name");

                        $('#groupId').val(group_id);
                        $('#groupName').val(groupname);

                        $('#edit-staff-group').modal('show');
                    });

                    $('.adminGroupAssignCourse').click(function() {
                        var group_id = $(this).attr("data-id");
                        var url = "{{ url('api/company/getgroup') }}" + "/" + group_id

                        //get courses
                        $.get( url, function( data ) {
                            // console.log(data)
                            var toAppend = '';
                            $.each(data.data, function(i,o){
                                toAppend += '<option value="'+o.id+'">'+o.name+'</option>';
                            });

                            $('#adminAssignCourse').append(toAppend);

                            $('#groupIdCourse').val(group_id);
                        }, "json" );


                        $('#assign_course_to_staff_group').modal('show');
                    });

                    $('.adminAssignCourseToStaff').click(function() {
                        var uid = $(this).attr("data-uid");

                        $('#uid').val(uid);

                        $('#assign_course_to_staff').modal('show');
                    });

                });
            </script>
        @endif

    @if(isset($company_page) && $company_page == 'yes')
            <script>
                $(document).ready(function (){
                    $('.adminEditCompany').click(function() {
                        var id = $(this).attr("data-id");
                        var name = $(this).attr("data-name");
                        var email = $(this).attr("data-email");
                        var phone = $(this).attr("data-phone");

                        $('#com_id').val(id);
                        $('#com_name').val(name);
                        $('#com_email').val(email);
                        $('#com_phone').val(phone);

                        $('#edit-company').modal('show');
                    });

                    $('.adminGroupAssignCourse').click(function() {
                        var group_id = $(this).attr("data-id");
                        var url = "{{ url('api/company/getgroup') }}" + "/" + group_id

                        //get courses
                        $.get( url, function( data ) {
                            // console.log(data)
                            var toAppend = '';
                            $.each(data.data, function(i,o){
                                toAppend += '<option value="'+o.id+'">'+o.name+'</option>';
                            });

                            $('#adminAssignCourse').append(toAppend);

                            $('#groupIdCourse').val(group_id);
                        }, "json" );


                        $('#assign_course_to_staff_group').modal('show');
                    });
                });
            </script>
    @endif

    @if(isset($course_page) && $course_page == 'yes')
            <script>
                $(document).ready(function (){
                    $('.adminEditCategory').click(function() {
                        var id = $(this).attr("data-id");
                        var name = $(this).attr("data-name");

                        $('#cat_id').val(id);
                        $('#cat_name').val(name);
                        $('#edit-category-modal').modal('show');
                    });

                    $('.adminEditPath').click(function() {
                        var level = $(this).attr("data-level");
                        var name = $(this).attr("data-name");
                        var id = $(this).attr("data-id");

                        $('#path_id').val(id);
                        $('#path_name').val(name);
                        $('#path_level').val(level);

                        $('#edit-path-Modal').modal('show');
                    });

                    $('.adminGroupAssignCourse').click(function() {
                        var group_id = $(this).attr("data-id");
                        var url = "{{ url('api/company/getgroup') }}" + "/" + group_id

                        //get courses
                        $.get( url, function( data ) {
                            // console.log(data)
                            var toAppend = '';
                            $.each(data.data, function(i,o){
                                toAppend += '<option value="'+o.id+'">'+o.name+'</option>';
                            });

                            $('#adminAssignCourse').append(toAppend);

                            $('#groupIdCourse').val(group_id);
                        }, "json" );


                        $('#assign_course_to_staff_group').modal('show');
                    });
                });
            </script>
        @endif

    @if(isset($dept_page) && $dept_page == 'yes')
            <script>
                $(document).ready(function (){
                    $('.editDept').click(function() {
                        var id = $(this).attr("data-id");
                        var name = $(this).attr("data-name");

                        $('#deptId').val(id);
                        $('#deptName').val(name);
                        $('#editDepartmentModal').modal('show');
                    });

                    // $('.adminEditPath').click(function() {
                    //     var level = $(this).attr("data-level");
                    //     var name = $(this).attr("data-name");
                    //     var id = $(this).attr("data-id");
                    //
                    //     $('#path_id').val(id);
                    //     $('#path_name').val(name);
                    //     $('#path_level').val(level);
                    //
                    //     $('#edit-path-Modal').modal('show');
                    // });

                });
            </script>
        @endif

    @if(isset($comment_page) && $comment_page =='yes')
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
            </script>
        @endif

    @if(isset($module_page) && $module_page == 'yes')
            <script>
                $(document).ready(function (){

                    $('.editModule').click(function() {
                        var name = $(this).attr("data-name");
                        var id = $(this).attr("data-id");

                        $('#mod_name').val(name);
                        $('#mod_id').val(id);

                        $('#edit_Module').modal('show');
                    });

                    $('.editCategory').click(function() {
                        var name = $(this).attr("data-name");
                        var id = $(this).attr("data-id");

                        $('#cat_name').val(name);
                        $('#cat_id').val(id);

                        $('#edit-category-modal').modal('show');
                    });


                    $('.editLearningGroup').click(function() {
                        var name = $(this).attr("data-name");
                        var id = $(this).attr("data-id");

                        $('#groupName').val(name);
                        $('#groupId').val(id);

                        $('#edit-staff-group').modal('show');
                    });
                });
            </script>
        @endif

    @if(isset($topic_page) && $topic_page == 'yes')
            <script>
                $(document).ready(function (){

                    $('.editTopicModal').click(function() {
                        var name = $(this).attr("data-name");
                        var id = $(this).attr("data-id");

                        $('#topic_name').val(name);
                        $('#topic_id').val(id);

                        $('#edit_topic').modal('show');
                    });

                });
            </script>
        @endif

    @if(isset($billing_page) && $billing_page == 'yes')
            <script>
                $('.pricing-select').niceSelect();

                $(document).ready(function() {
                    // cal_price();
                    function addCommas(nStr) {
                        nStr += '';
                        var x = nStr.split('.');
                        var x1 = x[0];
                        var x2 = x.length > 1 ? '.' + x[1] : '';
                        var rgx = /(\d+)(\d{3})/;
                        while (rgx.test(x1)) {
                            x1 = x1.replace(rgx, '$1' + ',' + '$2');
                        }
                        return x1 + x2;
                    }

                    function cal_price(){
                        var planArray = {!! str_replace('&quot;', '', $plan) !!};

                        size = $('#staff-size').val();
                        plan = $('#payment-plan').val();
                        currency = $('#currency').val();
                        cost = 0;
                        sign = '&#x20A6;';
                        ex = 1
                        plan_id = 0;

                        console.log(plan)

                        var annual_price = 0;
                        var biannual_price = 0;
                        var quarter_price = 0;

                        for (i = 0; i < planArray.length; i++) {

                            if(size >= planArray[i].min && size <= planArray[i].max){
                                annual_price = planArray[i].annual * size;
                                biannual_price = planArray[i].biannual * size;
                                quarter_price = planArray[i].quarter * size;
                                plan_id = planArray[i].id;
                            }

                            if(plan === 'annual'){
                                price = annual_price;
                                term = 'annually'
                            } else if(plan === 'biannual'){
                                price = biannual_price;
                                term = 'bi-annually'
                            } else {
                                price = quarter_price;
                                term = 'quarterly'
                            }
                        }

                        if (currency === '1') {
                            sign = '&#x24;'
                            ex = 0.0026
                        }
                        if (currency === '2'){
                            sign = 'C&#x24;'
                            ex = 0.0034
                        }
                        if (currency === '3'){
                            sign = '&#x20A6;'
                            ex = 1
                        }

                        cost = price * ex

                        $('#plan_cost').val(cost)
                        $('#plan_id').val(plan_id)
                        $('.paying').val(cost)
                        $('#total-cost').html('Your licence cost '+ sign + addCommas(cost) + ' ' + term)
                    }

                    $('#staff-size').on('input', function(){
                        cal_price();
                    })

                    $('#payment-plan').on('change', function(){
                        cal_price();
                    })

                    $('#currency').on('change', function(){
                        cal_price();
                    })

                    $(".curr .current").on('DOMSubtreeModified', function () {
                        $(this).addClass($(this).html())
                        // if ($(this).html() == 'USD')
                        //   (alert('uy'))
                    });
                })

                function validate(evt) {
                    var theEvent = evt || window.event;

                    // Handle paste
                    if (theEvent.type === 'paste') {
                        key = event.clipboardData.getData('text/plain');
                    } else {
                        // Handle key press
                        var key = theEvent.keyCode || theEvent.which;
                        key = String.fromCharCode(key);
                    }
                    var regex = /[0-9]|\./;
                    if( !regex.test(key) ) {
                        theEvent.returnValue = false;
                        if(theEvent.preventDefault) theEvent.preventDefault();
                    }
                }
            </script>
        @endif

    </body>
@include('layouts.notify')
</html>
