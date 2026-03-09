<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('hr/img/firfavicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/drop.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/dataTables.bootstrap4.min.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">


    <link rel="stylesheet" href="{{ asset('hr/css/SETH_CUSTOM_STYLES.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('hr/js/solid.js') }}"></script>
    <script defer src="{{ asset('hr/js/fontawesome.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('hr/css/credit.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/billing.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/file-upload-with-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/jquery.minicolors.css') }}">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/zebra_datepicker@latest/dist/css/default/zebra_datepicker.min.css"
        type="text/css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />


    <!-- 1. Addchat css -->
    {{--
    <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-comments.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.datepick.css') }}">


    <link href="{{ asset('datetimepicker/datetimepicker.css') }}" rel="stylesheet">


    <style>
        #nav-home-tab.active {
            border-radius: 0px;
        }

        .datepicker {
            z-index: 99999 !important;
        }

        .library-round {
            border: 1px solid #20A35433 !important;
            border-radius: 6px;
            background-color: #20A35433 !important;
            padding: 5px;
        }

        .button-viewocontent {
            border: none !important;
            background: none;
            text-decoration: underline;
        }
    </style>

    @if(isset($course_staff) && $course_staff == 'yes')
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
    @endif

    @if(isset($preview_page) && $preview_page == 'yes')
    <link href="https://unpkg.com/video.js@7/dist/video-js.min.css" rel="stylesheet" />
    @endif

    @if(isset($webinarpage) && $webinarpage == 'yes')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
    <style type="text/css">
        .select2-container--default .select2-search--inline .select2-search__field {
            width: 100% !important;
        }
    </style>
    @endif
</head>

@php
$value = Cache::get('your_cache_key');
@endphp

<body class="dashboard-body">
    <!-- 2. AddChat widget -->
    <div id="addchat_app" data-baseurl="<?= url('') ?>" data-csrfname="<?= 'X-CSRF-Token' ?>"
        data-csrftoken="<?= csrf_token() ?>"></div>

    <div class="top_nav">
        <img src="{{ asset('hr/img/top_strip.jpg') }}" class="img-fluid position-absolute" />
        <div class="container-fluid dashboard_nav p-0" style="background-color: #eb2121">
            <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
                <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                    <a class="navbar-brand px-4 mx-auto" href="#">
                        <img src="{{ asset($company->logo ?? '') }}" class="mw-100" alt="Davton logo">
                    </a>
                </div>
                <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation"
                    style="right: 15px; position: absolute;">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse p-3" id="navbarNav">
                    <ul class="nav navbar-nav ml-auto">

                        <!-- <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                            <a class="nav-link text-white dropdown-toggle" href="#" id="userMenu" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                {{ Auth::user()->firstname . ' ' . Auth::user()->lastname }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                                <a class="dropdown-item font-12" href="{{ url('logout') }}">Log Out</a>
                                <a class="dropdown-item font-12" href="{{ url('hr/setting') }}">Setting</a>
                            </div>
                        </li> -->
                        @php
                            $navUser = Auth::user();
                            $navHasImage = $navUser->image && is_file(public_path($navUser->image));
                            $navAvatarUrl = $navHasImage ? asset($navUser->image) : null;
                            $navDisplayName = trim($navUser->firstname . ' ' . $navUser->lastname) ?: ($navUser->email ?? 'User');
                            $navInitials = '';
                            if (trim($navUser->firstname ?? '') && trim($navUser->lastname ?? '')) {
                                $navInitials = strtoupper(mb_substr($navUser->firstname, 0, 1) . mb_substr($navUser->lastname, 0, 1));
                            } elseif (!empty($navUser->email)) {
                                $navInitials = strtoupper(mb_substr($navUser->email, 0, 2));
                            } else {
                                $navInitials = '?';
                            }
                        @endphp
                        <li class="nav-item dropdown pr-md-4 pl-2" style="z-index: 9999999">
                            <a class="nav-link text-white dropdown-toggle d-flex align-items-center py-2" href="#" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="staff-nav-avatar rounded-circle d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0">
                                    @if($navAvatarUrl)
                                        <img src="{{ $navAvatarUrl }}" alt="" class="rounded-circle " style="object-fit: cover; position: absolute; width: 36px; height: 36px;" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none'); this.nextElementSibling.classList.add('d-flex');">
                                        <span class="text-white font-weight-bold d-none align-items-center justify-content-center w-100 h-100" style="font-size: 0.85rem;">{{ $navInitials }}</span>
                                    @else
                                        <span class="text-white font-weight-bold" style="font-size: 0.85rem;">{{ $navInitials }}</span>
                                    @endif
                                </span>
                                <span class="ml-2 d-none d-md-inline">{{ $navDisplayName }}</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow border-0" aria-labelledby="userMenu" style="min-width: 240px;">
                                <div class="dropdown-header py-3 border-bottom bg-light">
                                    <div class="d-flex align-items-center">
                                        <span class="staff-dropdown-avatar rounded-circle d-flex align-items-center justify-content-center overflow-hidden mr-3 position-relative">
                                            @if($navAvatarUrl)
                                                <img src="{{ $navAvatarUrl }}" alt="" class="rounded-circle position-absolute w-100 h-100" style="object-fit: cover; left: 0; top: 0;" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none'); this.nextElementSibling.classList.add('d-flex');">
                                                <span class="text-white font-weight-bold d-none align-items-center justify-content-center position-absolute w-100 h-100" style="font-size: 1.1rem; left: 0; top: 0;">{{ $navInitials }}</span>
                                            @else
                                                <span class="text-white font-weight-bold" style="font-size: 1.1rem;">{{ $navInitials }}</span>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-weight-bold text-dark text-truncate">{{ $navDisplayName }}</div>
                                            @if(!empty($navUser->email))
                                                <div class="small text-muted text-truncate">{{ $navUser->email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <a class="dropdown-item font-12 py-2" href="{{ url('hr/setting') }}"><i class="fas fa-cog mr-2 text-muted"></i>Setting</a>

                                <!-- <div class="dropdown-divider"></div> -->
                                <a class="dropdown-item font-12 py-2 text-danger" href="{{ url('logout') }}"><i class="fas fa-sign-out-alt mr-2"></i>Log Out</a>
                            </div>
                        </li>

                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <div class="wrapper">
        @if(isset($subscription) && is_object($subscription))
        <?php $days_expire = days_between(date('Y-m-d'), $subscription->enddate); ?>
        @if($days_expire < 15)

            <a href="{{ url('hr/billing') }}" class="billing-wrapper" style="">
            <div class="payment-alert alert alert-danger alert-dismissible fade show py-2 text-white font-14"
                role="alert">
                <i class="fa fa-exclamation-triangle mr-2"></i>
                Your subscription expires in {{ $days_expire }} days
                <button type="button" class="close py-1" data-dismiss="alert" aria-label="Close">
                    <span class="font-14 mt-3" aria-hidden="true"><i class="fa fa-times"></i></span>
                </button>
            </div>
            </a>
            @endif
            @endif

            <!-- Sidebar  -->
            @include('layouts.hr_sidebar')
            <!-- Page Content  -->
            @yield('content')

    </div>

    <!-- <script src="{{ asset('hr/js/jquery.min.js') }}"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}"></script>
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
    @if(isset($dashboard_view) && $dashboard_view == 'yes')

    @else
    <script src="{{ asset('hr/js/utility.js') }}"></script>
    @endif
    <script src="{{ asset('hr/js/file-upload-with-preview.min.js') }}"></script>

    <script src="{{ asset('hr/js/select2.min.js') }}"></script>
    <script src="{{ asset('hr/js/typeahead.js') }}"></script>
    <script src="{{ asset('hr/js/modal.js') }}"></script>
    <script type="text/javascript" src="{{ asset('tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('hr/js/pick-a-color-1.2.3.min.js') }}"></script>
    <script src="{{ asset('hr/js/tinycolor-0.9.15.min.js') }}"></script>
    <script src="{{ asset('hr/js/jquery.minicolors.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-comments.js') }}"></script>

    <script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery.datepick.js') }}"></script>


    <script src="{{ asset('datetimepicker/datetimepicker.js') }}"></script>
    {{--
    <script src="/path/to/cdn/jquery.min.js"></script>--}}
    <script src="{{ asset('datetimepicker/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('/pdfjs/lib/webviewer.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/zebra_datepicker@latest/dist/zebra_datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>

    <script>
        if ($('#startDateTimePicker').length) {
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
        }

        if ($('#endDateTimePicker').length) {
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
        }
    </script>


    <script>
        $('.inputdatepicker').Zebra_DatePicker({
            format: 'Y-m-d'
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
    <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script>
        // Set up the worker path — required for PDF.js to work properly
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    </script>

    @if(!isset($training))
    @include('layouts.staff_delete')
    @endif

    <script type="text/javascript">
        const actualBtn = document.getElementById('xlsx-upload');


        const fileChosen = document.getElementById('xlsx-chosen');
        if (actualBtn) {
            actualBtn.addEventListener('change', function () {
                    fileChosen.textContent = this.files[0].name
                })
        }

    </script>


    @if(isset($webinarpage) && $webinarpage == 'yes')
    <script>
        $(document).ready(function() {
            const baseUrl = "{{ url('api/company/' . $company->id) }}";

            function initSelect(selector, placeholder, endpoint, formatFn) {
                $(selector).select2({
                    placeholder,
                    minimumInputLength: 2,
                    ajax: {
                        url: `${baseUrl}/${endpoint}`,
                        dataType: 'json',
                        delay: 250,
                        data: params => ({
                            q: params.term
                        }),
                        processResults: data => ({
                            results: data.map(formatFn),
                        }),
                        cache: true
                    }
                });
            }

            initSelect(
                '#select-contact',
                'Search Staff',
                'staffs',
                item => ({
                    id: item.id,
                    text: `${item.firstname} ${item.lastname} (${item.staffid})`
                })
            );

            initSelect(
                '#select-department',
                'Search Department',
                'departments',
                item => ({
                    id: item.id,
                    text: `${item.name} (${item.staff_count})`
                })
            );

            initSelect(
                '#select-subsidiary',
                'Search Subsidiary',
                'subsidiaries',
                item => ({
                    id: item.id,
                    text: `${item.name} (${item.staff_count})`
                })
            );

            initSelect(
                '#select-division',
                'Search Division',
                'divisions',
                item => ({
                    id: item.id,
                    text: `${item.name} (${item.staff_count})`
                })
            );
        });
    </script>
    @endif

    <script type="text/javascript">
        $(document).on('click', '.help .dropdown-menu', function(e) {
            e.stopPropagation();
        });

        $(document).ready(function() {


            const headeractualBtn = document.getElementById('header-upload');

            const headerfileChosen = document.getElementById('header-chosen');

            headeractualBtn.addEventListener('change', function() {
                headerfileChosen.textContent = this.files[0].name
            })

            const resourceactualBtn = document.getElementById('resource-upload');

            const resourcefileChosen = document.getElementById('resource-chosen');

            resourceactualBtn.addEventListener('change', function() {
                resourcefileChosen.textContent = this.files[0].name
            })

            function DisplayLibraryFromUrl(fileUrl, previewSelector) {
                const preview = document.querySelector(previewSelector);

                if (!fileUrl || !preview) {
                    console.error("Missing file URL or selectors.");
                    return;
                }

                // Reset content
                preview.innerHTML = '';


                const ext = fileUrl.split('.').pop().toLowerCase();

                if (ext === 'docx') {
                    fetch(fileUrl)
                        .then(response => response.arrayBuffer())
                        .then(arrayBuffer => mammoth.convertToHtml({
                            arrayBuffer
                        }))
                        .then(result => {
                            preview.innerHTML = result.value;
                        })
                        .catch(err => {
                            preview.innerHTML = `<p class="text-danger">Error reading Word file</p>`;
                            console.error(err);
                        });

                } else if (ext === 'pdf') {
                    // fetch(fileUrl)
                    //     .then(response => response.arrayBuffer())
                    //     .then(arrayBuffer => {
                    //         const typedarray = new Uint8Array(arrayBuffer);
                    //         return pdfjsLib.getDocument(typedarray).promise;
                    //     })
                    //     .then(pdf => {
                    //         const totalPages = pdf.numPages;

                    //         const renderPages = (pageNum = 1) => {
                    //             pdf.getPage(pageNum).then(page => {
                    //                 const viewport = page.getViewport({
                    //                     scale: 1.5
                    //                 });
                    //                 const canvas = document.createElement("canvas");
                    //                 const context = canvas.getContext("2d");
                    //                 canvas.height = viewport.height;
                    //                 canvas.width = viewport.width;

                    //                 page.render({
                    //                     canvasContext: context,
                    //                     viewport
                    //                 }).promise.then(() => {
                    //                     preview.appendChild(canvas);
                    //                     if (pageNum < totalPages) {
                    //                         renderPages(pageNum + 1);
                    //                     }
                    //                 });
                    //             });
                    //         };

                    //         renderPages();
                    //     })
                    //     .catch(err => {
                    //         preview.innerHTML = `<p class="text-danger">Error reading PDF file</p>`;
                    //         console.error(err);
                    //     });
                    preview.innerHTML = `
                            <embed
                                src="${fileUrl}#toolbar=0"
                                type="application/pdf"
                                height="100%"
                                style="width: 100%; background: url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;">
                        `;

                } else {
                    preview.innerHTML = `<p class="text-warning">Unsupported file format</p>`;
                }
            }


            //Open library preview
            $('.Libray-preview').click(function() {
                console.log("clicked this part Libray-preview");
                var resources = $(this).attr("data-resources");

                console.log("resources", resources);
                DisplayLibraryFromUrl(
                    `/${resources}`,
                    '#preview_resources_modal',
                )
                $('#librarypreview-modal').modal('show');

            });

            // Edit library button
            $('.EditLibraryResource').click(function() {

                $('#edittitle').val('');
                $('#editdescription').val('');
                $('#edittag').val('');
                $('#editauthor').val('');
                $('#editid').val('');
                $('#editheader-chosen').text('');
                $('#editresource-chosen').text('');

                var title = $(this).attr("data-title");
                var author = $(this).attr("data-author");
                var tag = $(this).attr("data-tag");
                var description = $(this).attr("data-description");
                var editid = $(this).attr("data-editid");
                var header = $(this).attr("data-header");
                var resource = $(this).attr("data-resource");

                $('#edittitle').val(title);
                $('#editdescription').val(description);
                $('#edittag').val(tag).trigger('change');
                $('#editauthor').val(author);
                $('#editid').val(editid);
                $('#editheader-chosen').text(header);
                $('#editresource-chosen').text(resource);

                $('#Edit-Library-modal').modal('show');
            });

            const editheaderUpload = document.getElementById('editheader-upload');

            const editheaderChosen = document.getElementById('editheader-chosen');
            //changging files
            // Handle file selection for edit - show filename
            // document.getElementById('editheader-upload').addEventListener('change', function() {
            //     const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
            //     document.getElementById('editheader-chosen').textContent = fileName;
            // });
            editheaderUpload.addEventListener('change', function() {
                console.log("Her editheaderUpload");
                editheaderChosen.textContent = this.files[0].name
            })

            const editresourceUpload = document.getElementById('editresource-upload');

            const editresourceChosen = document.getElementById('editresource-chosen');

            // document.getElementById('editresource-upload').addEventListener('change', function() {
            //     console.log("Her heheheh");
            //     const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
            //     document.getElementById('editresource-chosen').textContent = fileName;

            // });

            editresourceUpload.addEventListener('change', function() {
                console.log("Her editresourceChosen");
                editresourceChosen.textContent = this.files[0].name
            })


            jQuery(document).ready(function() {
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
            })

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

            $('#nav-home-tab').click(function() {
                $('#training-idid').show();
                $('#staff-idid').hide();
            });

            $('#nav-other-tab').click(function() {
                $('#training-idid').hide();
                $('#staff-idid').show();
            });
            $('#addsingle-home-tab').click(function() {
                // $('#training-idid').show();
                // $('#staff-idid').hide();
            });

            $('#addcat-other-tab').click(function() {
                // $('#training-idid').hide();
                // $('#staff-idid').show();
            });

            $('.certy-main').click(function() {
                $('#normal-certy').show();
                $('#custom-certy').hide();
            });

            $('.certy-custom').click(function() {
                $('#custom-certy').show();
                $('#normal-certy').hide();
            });

            $('#certificate-proceed-btn').click(function() {
                $('#certify-first').hide();
                $('#certify-second').show();
                $('#back-btn-certy').show();
                $('#certify-new').hide();
                $('#newDialog-cert').removeClass('modal-dialog-new').addClass('modal-dialog');
            });

            $('#back-btn-certy').click(function() {
                $('#certify-first').show();
                $('#certify-second').hide();
                $('#back-btn-certy').hide();
                $('#certify-new').hide();
                $('#newDialog-cert').removeClass('modal-dialog').addClass('modal-dialog-new');
            });

            $('#new-certi-temp-upload').click(function() {
                $('#certify-first').hide();
                $('#certify-second').hide();
                $('#certify-new').show();
                $('#back-btn-certy').show();
            });

            $(".custom-checkky").click(function(event) {
                let checkbox = $(this).find(".select-tick");

                // Toggle checkbox state ONLY if clicking on the div, not the checkbox itself
                if (!$(event.target).is("input")) {
                    checkbox.prop("checked", !checkbox.prop("checked"));
                }

                let isChecked = checkbox.prop("checked");

                // Toggle background color (green when checked)
                $(this).toggleClass("active", isChecked);

                // Show or hide the corresponding view
                let targetView = $(this).data("target");
                $(targetView).toggle(isChecked);
            });

            // Handle direct checkbox clicks properly
            $(".select-tick").click(function(event) {
                event.stopPropagation(); // Prevent double triggering
                let parentDiv = $(this).closest(".custom-checkky");
                parentDiv.trigger("click"); // Simulate a div click
            });


            $('.modifyCalenderBtn').click(function() {

                var trainings = $(this).attr("data-training");
                var staffs = $(this).attr("data-staffs");
                var title = $(this).attr("data-title");
                var id = $(this).attr("data-id");

                $('#modal-trainings-list').empty();
                $('#modal-staff-list').empty();
                $('#TrainingCalTitle').empty();



                trainings = JSON.parse(trainings);
                staffs = JSON.parse(staffs);

                console.log("staffs", staffs);

                $('#TrainingCalTitle').text(`${title} Training Calendar`);
                $('.calendar_id').val(id);
                if (Array.isArray(trainings) && trainings.length > 0) {
                    trainings.forEach((training, index) => {
                        $('#modal-trainings-list').append(`
                                    <tr>
                                        <td class="">${index + 1}</td>
                                        <td class="">${training.title}</td>
                                        <td class="">${training.type}</td>
                                        <td class="">${training.instructor}</td>
                                        <td class="">${training.extra_material_link}</td>
                                        <td class="">${training.location}</td>
                                        <td class="">${training.start_date} - ${training.end_date}</td>
                                        <td class="">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 TrainingEditBtn" data-training="${training.start_date}" >Edit</a>
                                            </div>
                                        </td>
                                    </tr>

                    `);
                    });
                } else {
                    $('#modal-trainings-list').text('No training data available.');
                }

                if (Array.isArray(staffs) && staffs.length > 0) {
                    staffs.forEach((staff, index) => {
                        $('#modal-staff-list').append(`
                                    <tr>
                                        <td class="">${index + 1}</td>
                                        <td class="">${staff.users.firstname}</td>
                                        <td class="">${staff.users.lastname}</td>
                                        <td class="">${staff.users.email}</td>

                                  <td class="">
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Options <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12 text-danger DeleteStafftrain" data-staff-train ="${staff.users.id}" data-calender="${id}">Delete Staff</a>

                                            </div>
                                        </td>
                                    </tr>

                    `);
                    });
                } else {
                    $('#modal-staff-list').text('No staff training data available.');
                }


                $('#modify-calender-modal').modal('show');
            });

            $('.editCalenderBtn').click(function() {

                $('#start_date_edit').val('');
                $('#end_date_edit').val('');
                $('#edit_title').val('');
                $('#edit_id').val('');
                var start = $(this).attr("data-start");
                var end = $(this).attr("data-end");
                var title = $(this).attr("data-title");
                var id = $(this).attr("data-id");

                if (start) {
                    var formattedStart = start.split(" ")[0]; // Get only "YYYY-MM-DD"
                    $('#start_date_edit').val(formattedStart);

                }

                if (end) {
                    var formattedEnd = end.split(" ")[0]; // Get only "YYYY-MM-DD"
                    $('#end_date_edit').val(formattedEnd);
                }
                $('#edit_title').val(title);
                $('#edit_id').val(id);

                $('#edit-calender-modal').modal('show');
            });

            $('.EditLearningLevelBtn').click(function() {

                $('#learningpathlevel_id').val('');
                $('#learningpathlevel_name').val('');
                var id = $(this).attr("data-id");
                var slug = $(this).attr("data-slug");

                $('#learningpathlevel_id').val(id);
                $('#learningpathlevel_name').val(slug);

                $('#path-Modal-EditLevelName').modal('show');
            });

            $('.DeleteStafftrain').click(function() {
                console.log("clicked this DeleteStafftrain");

                // Access the data attribute if needed
                var staffTrainId = $(this).data("staff-train");
                var calId = $(this).data("calender");
                var traning_id = $(this).data("training");
                console.log("Staff ID for deletion:", calId);
                // Confirm action (optional)
                if (!confirm('Are you sure you want to delete this staff from training calender?')) {
                    return;
                }

                $.ajax({
                    url: '/hr/delete-staff-calender',
                    type: 'POST',
                    data: {
                        staff_train_id: staffTrainId,
                        calender_id: calId,
                        traning_id: traning_id
                    },

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // Handle success response
                        console.log(response.message);
                        alert('Staff deleted successfully!');
                        $(`[data-staff-train="${staffTrainId}"]`).closest('tr').remove();
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error('Error:', error);
                        alert('Failed to delete staff. Please try again.');
                    }
                });


                // $.ajaxSetup({
                //     headers: {
                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //     }
                // });
                // $.post("/hr/delete-staff-calender", {
                //     'staff_train_id': staffTrainId
                // }, function(data) {
                //     console.log(data);
                //     success(data);
                // }, "json");

            });

            $('#modal-tc-list').on('click', '.DeleteTC', function() {
                console.log("clicked this DeleteTC");

                // Access the data attribute if needed

                var calId = $(this).data("id");
                console.log("calender ID for deletion:", calId);
                // Confirm action (optional)
                if (!confirm('Are you sure you want to delete this training calender?')) {
                    return;
                }

                $.ajax({
                    url: '/hr/delete-training-calender',
                    type: 'POST',
                    data: {
                        calender_id: calId
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // Handle success response
                        console.log(response.message);
                        alert('Training deleted successfully!');

                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error('Error:', error);
                        alert('Failed to delete staff. Please try again.');
                    }
                });


            });

            $('.TrainingEditBtn').click(function() {
                console.log("clicked this part that's editable");

                // var training = $(this).attr("data-training");
                // console.log("training",training);
                // console.log("titletitletitle",training.title);

                $('#EditTitleTraining').val('');
                $('#EditModeTraining').val('');
                $('#EditInsTraining').val('');
                $('#EditTrainingIdTraining').val('');
                $('#EditMatLinkTraining').val('');
                $('#EditLocaTraining').val('');
                $('#EditStartTrainingE').val('');
                $('#EditDateTraining').val('');

                var start = $(this).attr("data-start");
                var end = $(this).attr("data-end");
                var title = $(this).attr("data-title");
                var id = $(this).attr("data-id");
                var type = $(this).attr("data-type");
                var instructor = $(this).attr("data-instructor");
                var location = $(this).attr("data-location");
                var extra_material_link = $(this).attr("data-extra_material_link");

                if (start) {
                    var formattedStart = start.split(" ")[0]; // Get only "YYYY-MM-DD"
                    $('#EditStartTrainingE').val(formattedStart);

                }

                if (end) {
                    var formattedEnd = end.split(" ")[0]; // Get only "YYYY-MM-DD"
                    $('#EditDateTraining').val(formattedEnd);
                }
                $('#EditTitleTraining').val(title);
                $('#EditTrainingIdTraining').val(id);
                $('#EditModeTraining').val(type);
                $('#EditInsTraining').val(instructor);
                $('#EditLocaTraining').val(location);
                $('#EditMatLinkTraining').val(extra_material_link);

                $('#update-training-modal').modal('show');

            });



            //adding and removing speaker in webinar part
            var max_fields = 5; //maximum input boxes allowed
            var wrapper = $("#webinar-speaker-wrapper"); //Fields wrapper
            var add_button = $("#webinar-speakeradd"); //Add button ID

            var x = 1; //initlal text box count
            $(add_button).click(function(e) { //on add input button click
                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    $(wrapper).append(`
                            <div class="row">
                                <div class="form-group col-lg-4">
                                    <div class="input-group mb-3 col-sm-12 px-0">
                                        <input
                                            name="speaker[${x}]"
                                            type="text"
                                            placeholder="Enter Speaker's Name"
                                            class="form-control w-100 mb-3"
                                        >
                                    </div>
                                </div>
                                <div class="form-group col-lg-6">
                                    <textarea
                                        name="speaker_bio[${x}]"
                                        placeholder="Enter Speaker's Bio"
                                        class="form-control"
                                        rows="3"
                                    ></textarea>
                                </div>
                                <div class="form-group col-lg-2">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-block remove_field_spk"
                                        id="webinar-speakeradd"
                                    >
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        `);
                }
            });

            $(wrapper).on("click", ".remove_field_spk", function(e) { //user click on remove text
                e.preventDefault();
                // $(this).parent('div').remove();
                $(this).closest('.row').remove();
                x--;
            })

        });

        $(document).ready(function() {
            $('#staff-select').select2({
                placeholder: 'Search Staff',
                minimumInputLength: 2,
                ajax: {
                    url: '{{ url("hr/staff/sort") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.firstname + ' ' + item.lastname + ' (' + item.staffid + ')'
                                };
                            })
                        };
                    },
                    cache: true
                }
            });


            $('#photoInput').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#photoPreview').html(`<img src="${e.target.result}" class="rounded-circle w-100 h-100" style="object-fit: cover;">`);
                    }
                    reader.readAsDataURL(file);
                }
            });

                $('#BioInputField').on('input', function() {
                    $('#bioCount').text($(this).val().length);
                });

        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#toggle-card').on('click', function() {
                $('#attendance-card').stop(true).slideToggle(300);
            });

            function updateSelectedCount() {
                const checkedCount = $('.list-item-8492 input[type="checkbox"]:checked').length;
                $('#excluded-count').text(`(${checkedCount}) Selected for Attendance`);
            }

            $('#search-input-8492').on('input', function() {
                const searchValue = $(this).val().toLowerCase();
                $('.list-item-8492').each(function() {
                    const name = $(this).text().toLowerCase().replace(/\s+/g, ' ');
                    $(this).toggle(name.includes(searchValue));
                });
            });

            $('#user-list').on('change', 'input[type="checkbox"]', function() {
                updateSelectedCount();
            });


            $('#select-all-btn').on('click', function() {
                const allChecked = $('.list-item-8492 input[type="checkbox"]:checked').length === $('.list-item-8492 input[type="checkbox"]').length;
                $('.list-item-8492 input[type="checkbox"]').prop('checked', !allChecked);
                $(this).text(allChecked ? 'Mark all student present' : 'Unmark all');
                updateSelectedCount();
            });

            updateSelectedCount();

            // the approve and decline process below
            function sendRequest(action, staffIds) {
                if (confirm(`Are you sure you want to ${action} attendance for the selected users?`)) {
                    var training_id = $("#training_id").val();
                    $.ajax({
                        url: '/hr/approve-attendance',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            action: action,
                            staff_ids: staffIds,
                            training_id: training_id,
                        },
                        success: function(response) {
                            alert('Attendance status changed successfully!');
                            console.log(response);
                            // location.reload();
                        },
                        error: function() {
                            alert('Something went wrong!');
                        }
                    });
                }
            }

            $('#selectAll').on('change', function() {
                $('.staff-checkbox').prop('checked', this.checked);
                toggleSelectedButtons();
            });

            $('.staff-checkbox').on('change', function() {
                toggleSelectedButtons();
            });

            function toggleSelectedButtons() {
                let selectedCount = $('.staff-checkbox:checked').length;
                if (selectedCount > 0) {
                    $('#approveSelected, #declineSelected').show();
                    $('#declineAll, #approveAll').hide();
                } else {
                    $('#approveSelected, #declineSelected').hide();
                    $('#approveAll, #declineAll').show();
                }
            }

            $('#approveAll').click(function() {
                sendRequest('approve', 'all');
            });

            $('#declineAll').click(function() {
                sendRequest('decline', 'all');
            });

            $('#approveSelected').click(function() {
                let selectedIds = $('.staff-checkbox:checked').map(function() {
                    return this.value;
                }).get();
                sendRequest('approve', selectedIds);
            });

            $('#declineSelected').click(function() {
                let selectedIds = $('.staff-checkbox:checked').map(function() {
                    return this.value;
                }).get();
                sendRequest('decline', selectedIds);
            });

        });
    </script>

    <script>
        // datatable
        function initServerSideTable(selector, ajaxUrl, columns) {
            return $(selector).DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: ajaxUrl,
                    data: function(d) {
                        d.search = $('.searchitem').val();
                    }
                },
                columns: columns,
                initComplete: function() {
                    this.api().columns('.select-filter').every(function() {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        column.data().unique().sort().each(function(d, j) {
                            // select.append( '<option>'+d+'</option>' )
                        });
                    });
                },
                order: [], // default no ordering
                lengthMenu: [5, 10, 25, 50, 100],
                pageLength: 10,
            });
        }


        $(document).ready(function() {
            // fetch user
            $(".select-search-staff-user").select2({
                placeholder: 'Search users...',
                minimumInputLength: 1,
                ajax: {
                    url: "{{ route('tenant.hr.staff.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(function(user) {
                                return {
                                    id: user.id,
                                    text: `${user.firstname} ${user.lastname} (${user.staffid})`
                                };
                            })
                        };
                    },
                    cache: true
                },
                templateResult: function(user) {
                    if (!user.id) return user.text; // For loading placeholder
                    return `${user.text}`;
                },
                templateSelection: function(user) {
                    return user.text || user.id;
                }
            });


        });
    </script>

    @if (isset($batchId))
    <script>
        $(document).ready(function() {
            $.ajax({
                type: 'get',
                url: "{{ route('tenant.hr.trackprogress', $batchId) }}",
                success: function(data) {
                    let status = "info";
                    if (data?.status == 'completed') {
                        status = data?.status;
                    }

                    // $.toast({
                    //     text: ``,
                    //     position: 'top-right',
                    //     loaderBg: '#FFFFFF',
                    //     showHideTransition: 'fade',
                    // });

                },
                error: (error) => console.log(error)
            });
        })
    </script>
    @endif

    @if(isset($topic_page) && $topic_page == 'yes')
    <script>
        $(document).ready(function() {

            $('.editTopicModal').click(function() {
                var name = $(this).attr("data-name");
                var id = $(this).attr("data-id");
                var position = $(this).attr("data-position");

                $('#topic_name').val(name);
                $('#topic_id').val(id);
                $('#topic_position').val(position);

                $('#edit_topic').modal('show');
            });

        });
    </script>
    @endif

    @if(isset($course_page) && $course_page == 'yes')
    <script>
        $(document).ready(function() {

            $('[data-toggle="tooltip"]').tooltip()
            var table = $('#courses').DataTable({
                initComplete: function() {
                    this.api().columns('.select-filter').every(function() {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="' + colTitle + '" placeholder="' + colTitle + '"/></div>')
                            .prependTo($('#filters-area'))
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        column.data().unique().sort().each(function(d, j) {
                            // select.append( '<option>'+d+'</option>' )
                        });
                    });
                },
                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
            });
            $('.searchitem').on('keyup', function() {
                table.column(1).search(this.value).draw();
                $(this).parent().parent().parent().find('.export-table').show();
                if ($(this).val() != '') {
                    $(this).parent().parent().parent().find('.export-table').hide();
                }
            });

            $('#min, #max').change(function() {
                table.draw();
            });


            $('.editPathModal').click(function() {
                var name = $(this).attr("data-name");
                var level = $(this).attr("data-level");
                var id = $(this).attr("data-id");

                $('#path_name').val(name);
                $('#path_id').val(id);
                $('#path_level').val(level);

                $('#edit-path-Modal').modal('show');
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

    @if(isset($module_page) && $module_page == 'yes')
    <script>
        $(document).ready(function() {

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

    @if((isset($staff_page) && $staff_page == 'yes') || (isset($staff)))
    <script>
        $(document).ready(function() {

            const currentPath = window.location.pathname;

            console.log(currentPath)

            var table = $('.staff_table').DataTable({
                initComplete: function() {

                    var api = this.api();

                    api.columns('.select-filter').every(function() {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        column.data().unique().sort().each(function(d, j) {
                            // select.append( '<option>'+d+'</option>' )
                        });
                    });

                    api.settings()[0]._fullnameIndex = api.columns().header().toArray()
                        .findIndex(function(th) {
                            var headerText = $(th).text().trim().toLowerCase();
                            return headerText.includes('name') || headerText.includes('username');
                        });

                },
                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
            });

            $('.searchitems').on('keyup', function() {

                var usernameColIndex = table.settings()[0]._fullnameIndex;

                // console.log(usernameColIndex)

                // table.column(2).search(this.value).draw();

                if (usernameColIndex !== -1) {
                    table.column(usernameColIndex).search(this.value).draw();
                } else {
                    // Fallback: global search if username column not found
                    table.search(this.value).draw();
                }

                $('.export-table').show();
                if ($(this).val() != '') {
                    $('.export-table').hide();
                }
            });


            // Event listener to the two range filtering inputs to redraw on input
            $('#min, #max').change(function() {
                table.draw();
            });

            $('.assignCourseToGroupModal').click(function() {
                var groupID = $(this).attr("data-id");

                // $('#groupName').val(name);
                $('#assignCourseGroupId').val(groupID);

                $('#assign_course_to_staff_group').modal('show');
            });

        });
    </script>
    <script>
        $(document).ready(function() {

            $(document).on('click', '.viewSingleStaff', function(e) {
                e.preventDefault();
                var $el = $(this);
                var firstname = $el.attr("data-fname") || '';
                var lastname = $el.attr("data-lname") || '';
                var image = ($el.attr("data-image") || '').toString().trim();

                $('#view_ess_fname').text(firstname || '—');
                $('#view_ess_lname').text(lastname || '—');
                $('#view_ess_email').text($el.attr("data-email") || '—');
                $('#view_ess_sid').text($el.attr("data-staff_id") || '—');
                $('#view_ess_phone').text($el.attr("data-phone") || '—');
                $('#view_ess_department').text($el.attr("data-department_name") || '—');
                $('#view_ess_subsidiary').text($el.attr("data-subsidiary_name") || '—');
                $('#view_ess_stafflevel').text($el.attr("data-staff_level") || '—');
                $('#view_ess_gender').text($el.attr("data-gender_name") || '—');
                $('#view_ess_jtitle').text($el.attr("data-job_title") || '—');
                $('#view_ess_division').text($el.attr("data-division_name") || '—');
                $('#view_ess_status').text($el.attr("data-status_name") || '—');
                $('#view_ess_created_at').text($el.attr("data-created_at") || '—');

                var $img = $('#view-staff-avatar-img');
                var $initials = $('#view-staff-avatar-initials');
                var hasImage = image && image.length > 0;


                if (hasImage) {
                    $img.attr('src', image).attr('alt', firstname + ' ' + lastname);
                    $img.css({ display: 'block', zIndex: 2 });
                    $initials.css({ display: 'none', zIndex: 1 });
                } else {
                    $img.attr('src', '');
                    $img.css({ display: 'none', zIndex: 1 });
                    $initials.css({ display: 'flex', zIndex: 2 });
                    var initials = ((firstname.charAt(0) || '') + (lastname.charAt(0) || '')).toUpperCase() || '?';
                    $initials.text(initials);
                }

                $('#view-single-staff').modal('show');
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

    <script>
        $(document).ready(function() {

            $('.editAdminUser').click(function() {

                var access_ids = $(this).attr("data-access");
                var id = $(this).attr("data-id");


                console.log(access_ids)

                // If it's a comma-separated string, convert to array
                if (typeof access_ids === "string") {
                    access_ids = access_ids.replace(/[\[\]\s]/g, "").split(",");
                }

                $('#ess_access').val(access_ids).trigger('change');
                $('#ess_id').val(id);

                $('#editAdminstaff').modal('show');
            });



        });
    </script>

    @if(isset($department_page) && $department_page == 'yes')
    <script>
        $(document).ready(function() {
            $('.editDept').click(function() {
                var name = $(this).attr("data-name");
                var id = $(this).attr("data-id");

                $('#edit_dept_name').val(name);
                $('#edit_dept_id').val(id);

                $('#edit-department').modal('show');
            });


        });
    </script>
    @endif

    @if(isset($set_course_duration) && $set_course_duration == 'yes')
    <script>
        // $(document).ready(function (){
        //     $('.setDuration').click(function() {
        //         var cid = $(this).attr("data-cid");
        //
        //         $('#cid').val(cid);
        //
        //         $('#duration').modal('show');
        //     });
        //
        //
        // });

        $(document).on('click', '.set_duration', function() {
            id = $(this).attr('data-cid');
            $('#cid').val(id);
            $('#duration').modal('show');
        });
    </script>
    @endif

    @if(isset($report_staff_page) && $report_staff_page == 'yes')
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

    @if(isset($course_staff) && $course_staff == 'yes')
    <script>
        $('[data-search]').on('keyup', function() {
            var searchVal = $(this).val();
            var filterItems = $('[data-filter-item]');

            if (searchVal != '') {
                filterItems.addClass('hidden');
                $('[data-filter-item][data-filter-name*="' + searchVal.toLowerCase() + '"]').removeClass('hidden');
            } else {
                filterItems.removeClass('hidden');
            }
        });
    </script>
    @endif



    @if(isset($course_staffs_page) && $course_staffs_page == 'yes')
    <script>
        $(document).ready(function() {
            var table = $('#staff').DataTable({

                initComplete: function() {
                    let api = this.api();

                    api.columns('.select-filter').every(function() {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        // var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
                        var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><select class="custom-select fif font-14 w-100" name="department_filter"><option value="">' + colTitle + '</option></select></div>')
                            // .appendTo( $('#filters-area') )
                            .prependTo($('#filters-area'))
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).find(':selected').val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        column.data().unique().sort().each(function(d, j) {
                            select.children().append('<option>' + d + '</option>')
                        });

                    });

                    api.settings()[0]._staffnameColIndex = api.columns().header().toArray()
                        .findIndex(function(th) {
                            var headerText = $(th).text().trim().toLowerCase();
                            return headerText.includes('name') || headerText.includes('username');
                        });
                    console.log("draw() callback; initializing Select2's.");
                    $('.fif').select2();
                },
                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
            });



            $('.searchitems').on('keyup', function() {
                // table.column(2).search(this.value).draw();

                var staffnameColIndex = table.settings()[0]._staffnameColIndex;

                if (staffnameColIndex !== -1) {
                    table.column(staffnameColIndex).search(this.value).draw();
                } else {
                    // Fallback: global search if username column not found
                    table.search(this.value).draw();
                }

                $(this).parent().parent().parent().find('.export-table').show();
                if ($(this).val() != '') {
                    $(this).parent().parent().parent().find('.export-table').hide();
                }
            });

            // check/uncheck all boxes
            $('#selectall').on('click', function() {
                var checked = this.checked;
                var selectedIds = [];

                // Loop through all rows
                table.rows().every(function() {
                    var checkbox = $(this.node()).find('input.row-checkbox');

                    // Set checkbox state
                    checkbox.prop('checked', checked);

                    // Collect user IDs if checked
                    if (checked) {
                        var userId = checkbox.data('userid');
                        if (userId !== undefined) {
                            selectedIds.push(userId);
                        }
                    }
                });

                // Update data-selectedids attribute
                $('#selectall').attr('data-selectedids', JSON.stringify(selectedIds));

                // Toggle visibility of #showaction
                if (checked) {
                    $('#showaction').removeClass('none');
                } else {
                    $('#showaction').addClass('none');
                }
            });


            // check/uncheck individual boxe
            $(document).on('change', '.row-checkbox', function() {
                let selectedIds = [];

                // Loop through all checked checkboxes
                $('.row-checkbox:checked').each(function() {
                    let userId = $(this).data('userid');
                    if (userId !== undefined) {
                        selectedIds.push(userId);
                    }
                });

                // Update data-selectedids attribute on #selectall
                $('#selectall').attr('data-selectedids', JSON.stringify(selectedIds));

                // Toggle #showaction based on selection
                if (selectedIds.length > 0) {
                    $('#showaction').removeClass('none');
                } else {
                    $('#showaction').addClass('none');
                }

                // Update #selectall checkbox based on whether all checkboxes are selected
                let total = $('.row-checkbox').length;
                let checked = $('.row-checkbox:checked').length;
                $('#selectall').prop('checked', total === checked);
            });

            function postRequest(path, data) {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: `/hr/${path}/course_users`,
                    method: 'post',
                    data: {
                        ids: data,
                        courseId: "{{$course_id}}"
                    },
                    success: (data) => {
                        console.log(data);

                        $.toast({
                            text: data?.message,
                            icon: 'info',
                            position: 'top-right',
                            loaderBg: '#ffffff',
                            hideAfter: 3000,
                        });
                        // window.location.reload();
                    },
                    error: () => {}
                })
            }

            $("#showaction .unassign").on('click', function() {
                var userIds = $('#selectall').attr('data-selectedids');
                var action = $(this).attr('data-action');

                // console.log(userIds, action);
                postRequest(action, JSON.parse(userIds))


            });

            $("#showaction .reassign").on('click', function() {
                var userIds = JSON.parse($('#selectall').attr('data-selectedids'));
                var action = $(this).attr('data-action');

                // console.log(userIds, action);

                // Show the modal (replace #yourModalId with your actual modal ID)
                var modal = $('#select-calendar');
                modal.modal('show');

                // let form = $()

                // Remove any previous userIds inputs inside the modal (to avoid duplicates)
                modal.find('#set-calendar-to-reassign input[name="userIds[]"]').remove();

                // Add the hidden input with userIds
                userIds.forEach(element => {

                    $('<input>')
                        .attr({
                            type: 'hidden',
                            name: 'ids[]',
                            value: element,
                            "data-ids": element
                        })
                        .appendTo(modal.find('#set-calendar-to-reassign'));
                });
            });






            // $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
            // $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

            // Event listener to the two range filtering inputs to redraw on input
            $('#min, #max').change(function() {
                table.draw();
            });


            $('.getCalendarForAssignmentModal').click(function() {
                console.log("getCalendarForAssignmentModal works");

                $("#getCalendarForAssignmentForm").attr("action", $(this).attr("data-url")); //Will set it


                $('#getCalendarForAssignment').modal('show');
            });




        });
    </script>
    @endif

    @if(isset($add_course) && $add_course == 'yes')
    <script>
        var myUpload = new FileUploadWithPreview('myUploader', {
            text: {
                chooseFile: 'Upload Course Photo..',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });
    </script>
    <script>
        $("#free").change(function() {
            if (this.checked) {
                $('.cost').prop('disabled', 'true')
            } else {
                $('.cost').removeAttr('disabled')
            }
        });
    </script>
    @endif


    @if(isset($add_resource) && $add_resource == 'yes')
    <script>
        $(document).ready(function() {
            $('.c-type').on('change', function() {
                var c = $(this).val();
                $(".group").hide();

                var placeholder = '';
                switch (c) {
                    case "youtube":
                        placeholder = 'Enter youtube embed link e.g https://www.youtube.com/embed/OaLK_Q0ey_w';
                        break;

                    case "vimeo":
                        placeholder = 'Enter vimeo embed link e.g https://player.vimeo.com/video/336812660';
                        break;

                    case "sprout":
                        placeholder = 'Enter sprout embed link e.g https://videos.sproutvideo.com/embed/2898d2bb141ce2c990/2a3ed5a6d9baecd1';
                        break;

                    case "google":
                        placeholder = 'Enter google drive embed link e.g https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                        break;

                    case "sharepoint":
                        placeholder = 'Enter sharepoint embed link e.g https://player.sharepoint.com/video/336812660';
                        break;
                }

                $("#input").attr("placeholder", placeholder);
                $("#input").show();

            })

            $('#file-upload').change(function() {
                var i = $(this).prev('label').clone();
                var file = $('#file-upload')[0].files[0].name;
                $(this).prev('label').text(file);
            });

        });
    </script>
    @endif

    @if(isset($preview_page) && $preview_page == 'yes')
    <script src="https://vjs.zencdn.net/7.5.5/video.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/videojs-youtube/2.6.0/Youtube.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.play-item').on('click', function() {
                var categoryType = $(this).attr('categoryType');
                id = $(this).attr('id');
                $('.play-item').css('color', 'black')
                $(this).css('color', '#00923a')
                $('.vid-player').attr('src', id)
            })
        })
    </script>
    @endif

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

    @if(isset($course_report_page) && $course_report_page == 'yes')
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

    @if(isset($webinar_page) && $webinar_page == 'yes')
    <script>
        $('[data-search]').on('keyup', function() {
            var searchVal = $(this).val();
            var filterItems = $('[data-filter-item]');

            if (searchVal != '') {
                filterItems.addClass('hidden');
                $('[data-filter-item][data-filter-name*="' + searchVal.toLowerCase() + '"]').removeClass('hidden');
            } else {
                filterItems.removeClass('hidden');
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".view").attr('disabled', 'disabled');
            $('#edit').on('click', function() {
                $(".view").removeAttr('disabled');
                $('#edit').hide();
                $('#submit').show();
            });
            $('#webinar').on('hidden.bs.modal', function(event) {
                $(".view").attr('disabled', 'disabled');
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
            if (this.checked) {
                $('.check1').prop('disabled', 'true')
            } else {
                $('.check1').removeAttr('disabled')
            }
        });

        $("#check2").change(function() {
            if (this.checked) {
                $('.check2').prop('disabled', 'true')
            } else {
                $('.check2').removeAttr('disabled')
            }
        });

        $("#check3").change(function() {
            if (this.checked) {
                $('.check3').prop('disabled', 'true')
            } else {
                $('.check3').removeAttr('disabled')
            }
        });

        $("#check4").change(function() {
            if (this.checked) {
                $('.check4').prop('disabled', 'true')
            } else {
                $('.check4').removeAttr('disabled')
            }
        });



        var myUpload = new FileUploadWithPreview('myUploader', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });



        var myUpload = new FileUploadWithPreview('myUploaderUpdate', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });
    </script>
    @endif

    @if(isset($webinarpage) && $webinarpage == 'yes')
    <script>
        $(document).ready(function() {

            var max_fields = 5;
            var x = 1;

            $('.adminEditWebinar').click(function() {
                var id = $(this).attr("data-id");
                var name = $(this).attr("data-name");
                var link = $(this).attr("data-link");
                var date = $(this).attr("data-date");
                var start_time = $(this).attr("data-start_time");
                var end_time = $(this).attr("data-end_time");
                var cost = $(this).attr("data-cost");
                var participants = $(this).attr("data-participants");
                var description = $(this).attr("data-description");
                // var speaker = $(this).attr("data-speaker");
                // var speaker_bio = $(this).attr("data-speaker_bio");

                var speaker = JSON.parse($(this).attr("data-speaker"));
                var speaker_bio = JSON.parse($(this).attr("data-speaker_bio"));

                console.log("speaker", speaker);
                console.log("speaker_bio", speaker_bio);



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


                $('#edit-webinar-speaker-wrapper').html(""); // clear first

                Object.keys(speaker).forEach(function(key) {
                    let name = speaker[key] ?? '';
                    let bio = speaker_bio[key] ?? '';
                    x++;
                    $('#edit-webinar-speaker-wrapper').append(`
                                <div class="row">
                                    <div class="form-group col-lg-4">
                                        <div class="input-group mb-3 col-sm-12 px-0">
                                            <input
                                                name="speaker[${key}]"
                                                type="text"
                                                value="${name}"
                                                placeholder="Enter Speaker's Name"
                                                class="form-control w-100 mb-3"
                                            >
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6">
                                        <textarea
                                            name="speaker_bio[${key}]"
                                            placeholder="Enter Speaker's Bio"
                                            class="form-control"
                                            rows="3"
                                        >${bio}</textarea>
                                    </div>
                                    <div class="form-group col-lg-2">
                                        <button
                                            type="button"
                                            class="btn btn-success btn-block remove_field_spk_edit"
                                        >
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            `);
                });
                $('#editWebinar').modal('show');
            });



            $("#edit-webinar-speaker-wrapper").on("click", ".remove_field_spk_edit", function(e) { //user click on remove text

                e.preventDefault();
                // $(this).parent('div').remove();
                $(this).closest('.row').remove();
                x--;
            })
            //initlal text box count
            $("#edit-add-speaker").click(function(e) { //on add input button click
                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    $("#edit-webinar-speaker-wrapper").append(`
                                    <div class="row">
                                        <div class="form-group col-lg-4">
                                            <div class="input-group mb-3 col-sm-12 px-0">
                                                <input
                                                    name="speaker[${x}]"
                                                    type="text"
                                                    placeholder="Enter Speaker's Name"
                                                    class="form-control w-100 mb-3"
                                                >
                                            </div>
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <textarea
                                                name="speaker_bio[${x}]"
                                                placeholder="Enter Speaker's Bio"
                                                class="form-control"
                                                rows="3"
                                            ></textarea>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <button
                                                type="button"
                                                class="btn btn-success btn-block remove_field_spk_edit"
                                                id="webinar-speakeradd"
                                            >
                                               <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                `);
                }
            });


            $('.chat-conversation').hide();

            function formatRepo(repo) {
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

            function formatRepoSelection(repo) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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


        $(document).ready(function() {
            $(".view").attr('disabled', 'disabled');
            $('#edit').on('click', function() {
                $(".view").removeAttr('disabled');
                $('#edit').hide();
                $('#submit').show();
            });
            $('#webinar').on('hidden.bs.modal', function(event) {
                $(".view").attr('disabled', 'disabled');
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
            if (this.checked) {
                $('.check1').prop('disabled', 'true')
            } else {
                $('.check1').removeAttr('disabled')
            }
        });

        $("#check2").change(function() {
            if (this.checked) {
                $('.check2').prop('disabled', 'true')
            } else {
                $('.check2').removeAttr('disabled')
            }
        });

        $("#check3").change(function() {
            if (this.checked) {
                $('.check3').prop('disabled', 'true')
            } else {
                $('.check3').removeAttr('disabled')
            }
        });

        $("#check4").change(function() {
            if (this.checked) {
                $('.check4').prop('disabled', 'true')
            } else {
                $('.check4').removeAttr('disabled')
            }
        });


        var myUpload = new FileUploadWithPreview('myUploader', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        var myUpload2 = new FileUploadWithPreview('myUploader2', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });


        var myUpload = new FileUploadWithPreview('myUploaderUpdate', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });
    </script>
    @endif

    @if(isset($comGroupPage) && $comGroupPage == 'yes')
    <script>
        $(document).ready(function() {

            $('.editGroupModal').click(function() {
                var id = $(this).attr("data-id");
                var name = $(this).attr("data-name");


                $('#grp_id').val(id);
                $('#grp_name').val(name);
                $('#editInterestGroup').modal('show');
            });


            $('.chat-conversation').hide();

            function formatRepo(repo) {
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

            function formatRepoSelection(repo) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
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


        $(document).ready(function() {
            $(".view").attr('disabled', 'disabled');
            $('#edit').on('click', function() {
                $(".view").removeAttr('disabled');
                $('#edit').hide();
                $('#submit').show();
            });
            $('#webinar').on('hidden.bs.modal', function(event) {
                $(".view").attr('disabled', 'disabled');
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
            if (this.checked) {
                $('.check1').prop('disabled', 'true')
            } else {
                $('.check1').removeAttr('disabled')
            }
        });

        $("#check2").change(function() {
            if (this.checked) {
                $('.check2').prop('disabled', 'true')
            } else {
                $('.check2').removeAttr('disabled')
            }
        });

        $("#check3").change(function() {
            if (this.checked) {
                $('.check3').prop('disabled', 'true')
            } else {
                $('.check3').removeAttr('disabled')
            }
        });

        $("#check4").change(function() {
            if (this.checked) {
                $('.check4').prop('disabled', 'true')
            } else {
                $('.check4').removeAttr('disabled')
            }
        });


        var myUpload = new FileUploadWithPreview('myUploader', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        var myUpload2 = new FileUploadWithPreview('myUploader2', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            });
        });


        var myUpload = new FileUploadWithPreview('myUploaderUpdate', {
            text: {
                chooseFile: 'Upload Webinar Cover',
                browse: 'Upload',
                selectedCount: 'files selected'
            }
        })

        $('input.cost').keyup(function(event) {

            // skip for arrow keys
            if (event.which >= 37 && event.which <= 40) return;

            // format number
            $(this).val(function(index, value) {
                return value
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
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

            function cal_price() {
                var planArray = {
                    !!str_replace('&quot;', '', $plan) !!
                };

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

                    if (size >= planArray[i].min && size <= planArray[i].max) {
                        annual_price = planArray[i].annual * size;
                        biannual_price = planArray[i].biannual * size;
                        quarter_price = planArray[i].quarter * size;
                        plan_id = planArray[i].id;
                    }

                    if (plan === 'annual') {
                        price = annual_price;
                        term = 'annually'
                    } else if (plan === 'biannual') {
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
                if (currency === '2') {
                    sign = 'C&#x24;'
                    ex = 0.0034
                }
                if (currency === '3') {
                    sign = '&#x20A6;'
                    ex = 1
                }

                cost = price * ex

                $('#plan_cost').val(cost)
                $('#plan_id').val(plan_id)
                $('.paying').val(cost)
                $('#total-cost').html('Your licence cost ' + sign + addCommas(cost) + ' ' + term)
            }

            $('#staff-size').on('input', function() {
                cal_price();
            })

            $('#payment-plan').on('change', function() {
                cal_price();
            })

            $('#currency').on('change', function() {
                cal_price();
            })

            $(".curr .current").on('DOMSubtreeModified', function() {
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
            if (!regex.test(key)) {
                theEvent.returnValue = false;
                if (theEvent.preventDefault) theEvent.preventDefault();
            }
        }
    </script>
    @endif

    @if(isset($dashboard_view) && $dashboard_view == 'yes')

    <script>
        $(document).ready(function() {

            $('.demo').each(function() {
                $(this).minicolors({
                    control: $(this).attr('data-control') || 'hue',
                    defaultValue: $(this).attr('data-defaultValue') || '',
                    format: $(this).attr('data-format') || 'hex',
                    keywords: $(this).attr('data-keywords') || '',
                    inline: $(this).attr('data-inline') === 'true',
                    letterCase: $(this).attr('data-letterCase') || 'lowercase',
                    opacity: $(this).attr('data-opacity'),
                    position: $(this).attr('data-position') || 'bottom',
                    swatches: $(this).attr('data-swatches') ? $(this).attr('data-swatches').split('|') : [],
                    change: function(value, opacity) {
                        if (!value) return;
                        if (opacity) value += ', ' + opacity;
                        if (typeof console === 'object') {
                            // console.log(value);
                        }
                    },
                    theme: 'bootstrap'
                });

            });

        });

        $(document).ready(function() {

            $('[data-toggle="tooltip"]').tooltip()
        });


        var fileInput = document.getElementById("logo_image");
        // listening on when someone selects a file
        fileInput.onchange = function(e) {
            e.preventDefault();

            // get the file someone selected
            var file = fileInput.files && fileInput.files[0];

            // create an image element with that selected file
            var img = new Image();
            img.src = window.URL.createObjectURL(file);

            // as soon as the image has been loaded
            img.onload = function() {
                var width = img.naturalWidth,
                    height = img.naturalHeight;

                // unload it
                window.URL.revokeObjectURL(img.src);

                // check its dimensions
                if (width <= 250 && height <= 40) {
                    //     // it fits
                } else {
                    //     // it doesn't fit, unset the value
                    //     // post an error
                    //     fileInput.value = ""
                    srcc = "{{ asset('hr/img/placeholder-logo.png') }}"
                    $('#logo_placeholder').attr('src', srcc)
                    //     alert("Logo dimensions must not exceed 250px x 40px")
                }
            };

        };
    </script>
    @endif

    @if(isset($comment_page) && $comment_page == 'yes')
    <script type="text/javascript">
        $(function() {
            $('#comments-container').comments({
                <?php

                $user_id = Auth::id();


                $chat_image = asset('hr/img/user.png');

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
                                'course_id': "<?php echo $course_id; ?>",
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
                    console.log(commentJSON);
                    if (isNaN(commentJSON.id)) {
                        console.log('not a number');

                        var upvotesURL = "<?php echo url('likecomment/'); ?>/" + commentJSON.id + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $course_id ?>";

                        var downvotesURL = "<?php echo url('likecomment/'); ?>/" + commentJSON.id + '?down=yes&jqcid=yes';

                    } else {

                        console.log('a number');
                        var upvotesURL = "<?php echo url('likecomment/'); ?>/" + commentJSON.id;
                        var downvotesURL = "<?php echo url('likecomment/'); ?>/" + commentJSON.id + '?down=yes';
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

                deleteComment: function(commentJSON, success, error) {
                    console.log(commentJSON);
                    if (isNaN(commentJSON.id)) {
                        var deleteURL = "<?php echo url('deletecomment/'); ?>/" + commentJSON.id + "?jqcid=yes";
                    } else {
                        var deleteURL = "<?php echo url('deletecomment/'); ?>/" + commentJSON.id;
                    }

                    $.ajax({
                        type: 'delete',
                        url: deleteURL,
                        data: {
                            comment: commentJSON.id
                        },

                        success: function() {
                            success(commentJSON)
                        },

                        error: error
                    });
                }

            });
        });
    </script>
    @endif



    <!-- 3. AddChat JS -->
    <!-- Modern browsers -->
    {{--
    <script type="module" src="{{ asset('assets/addchat/js/addchat.min.js') }}"></script>--}}
    {{--
    <script nomodule src="{{ asset('assets/addchat/js/addchat-legacy.min.js') }} "></script>--}}
    {{--DISABLE 2023-05-22
    <script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
    @include('layouts.firebasepush')
</body>
@include('layouts.notify')

</html>
