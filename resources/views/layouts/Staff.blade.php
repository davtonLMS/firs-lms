<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
    <meta name="description" content="DavtonLearn">
    <meta name="author" content="">
    <title>{{ $title ?? 'FIRS LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('staff/img/firfavicon.png') }}">

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap.min.css') }}">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="{{ asset('staff/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/star.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/tracking.css') }}">
    <link rel="stylesheet" href="{{ asset('hr/css/dataTables.bootstrap4.min.css') }}">

    <!-- Font Awesome JS -->
    <script defer src="{{ asset('staff/js/solid.js') }}"></script>
    <script defer src="{{ asset('staff/js/fontawesome.js') }}"></script>

    {{-- <link href="<?php echo asset('assets/addchat/css/addchat.min.css') ?>" rel="stylesheet">--}}
    <link href="<?= asset('addchat/css/addchat.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('staff/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('staff/css/custom.css') }}">

    <!-- Include Tippy.js CSS and JS -->
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6.3.7/dist/tippy.css" />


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

        .disable_atag {
            pointer-events: none;
            opacity: 0.5;
        }

        .theme-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-right: 20px;
        }

        .theme-toggle span {
            color: #fff;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 34px;
            height: 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 20px;
        }

        .slider::before {
            position: absolute;
            content: "";
            height: 14px;
            width: 14px;
            border-radius: 50%;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
        }

        input:checked+.slider {
            background-color: #4CAF50;
        }

        input:checked+.slider::before {
            transform: translateX(14px);
        }

        .bold-and-color {
            font-weight: bold;
            color: #4F4F4F;
        }

        .library-round {
            border: 1px solid #20A35433 !important;
            border-radius: 6px;
            background-color: #20A35433 !important;
            padding: 5px;
        }

        .staff-nav-avatar {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            width: 36px;
            height: 36px;
            max-width: 36px;
            max-height: 36px;
        }
        .staff-dropdown-avatar {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            width: 48px;
            height: 48px;
            min-width: 48px;
            max-width: 48px;
            flex-shrink: 0;
        }
        .top_nav .top_nav-strip {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-height: 120px;
            object-fit: cover;
            pointer-events: none;
        }
    </style>
</head>

<body class="dashboard-body">
    <!-- 2. AddChat widget  this is kust-->
    <div id="addchat_app"
        data-baseurl="<?= url('') ?>"
        data-csrfname="<?= 'X-CSRF-Token' ?>"
        data-csrftoken="<?= csrf_token() ?>"></div>

    <div class="top_nav">
        <img src="{{ asset('hr/img/top_strip.jpg') }}" class="top_nav-strip" alt="" onerror="this.style.display='none'">
        <div class="container-fluid dashboard_nav p-0" style="background-color: {{ $company->color ?? '' }};">
            <nav class="navbar navbar-expand-lg navbar-dark p-5 p-lg-0">
                <div class="logo-wrapper mx-auto text-center align-items-center d-flex">
                    <a class="navbar-brand px-4 mx-auto" href="#">
                        @if(!empty($company->logo))
                        <img src="{{ asset($company->logo) }}" class="mw-100" alt="Logo" onerror="this.style.display='none'">
                        @endif
                    </a>
                </div>
                <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; position: absolute;">
                    <span class="navbar-toggler-icon"></span>
                </button>


                <div class="collapse navbar-collapse p-3" id="navbarNav">
                    <ul class="nav navbar-nav ml-auto">
                        @if(request()->is('sf/training'))
                        <div class="theme-toggle">
                            <span>Light Mode</span>
                            <label class="switch">
                                <input type="checkbox" id="themeSwitch">
                                <span class="slider round"></span>
                            </label>
                            <span>Dark Mode</span>
                        </div>
                        @endif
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
                                <a class="dropdown-item font-12 py-2" href="{{ url('sf/profile') }}"><i class="fas fa-user mr-2 text-muted"></i>Profile</a>
                                <a class="dropdown-item font-12 py-2" href="{{ url('sf/setting') }}"><i class="fas fa-cog mr-2 text-muted"></i>Setting</a>
                                <!-- <a class="dropdown-item font-12 py-2" href="#" onclick="startFCM(); return false;"><i class="fas fa-bell mr-2 text-muted"></i>Allow notification</a> -->
                                @if(Auth::user()->sub_admin == '1')
                                <a class="dropdown-item font-12 py-2" href="{{ url('hr/dashboard') }}"><i class="fas fa-users-cog mr-2 text-muted"></i>Switch To Sub Admin</a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item font-12 py-2 text-danger" href="{{ url('logout') }}"><i class="fas fa-sign-out-alt mr-2"></i>Log Out</a>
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
    <script src="{{ asset('hr/js/jquery.min.js') }}"></script>
    <script src="{{ asset('hr/js/libs/popper.js/1.14.0/umd/popper.min.js') }}"></script>
    <!-- Popper.JS -->
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>--}}
    <!-- Bootstrap JS -->
    <script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>

    {{--<script src="{{ asset('staff/js/chart.js/dist/Chart.min.js') }}"></script>--}}
    {{--<script src="{{ asset('staff/js/utility.js') }}"></script>--}}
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
    <script src="{{ asset('hr/js/utility.js') }}"></script>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
    <!-- Include Popper.js (required for Tippy.js) -->
    <script src="https://unpkg.com/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

    <!-- Include Tippy.js CSS and JS -->
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6.3.7/dist/tippy.css" />
    <script src="https://unpkg.com/tippy.js@6.3.7/dist/tippy-bundle.umd.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6.3.7/dist/tippy-bundle.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>

    <script>
        // Set up the worker path — required for PDF.js to work properly
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    </script>

    @include('layouts.dynamic')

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

    <!-- @if(Auth::user()->password_update == 0 && @$pagename == "dashboard")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script type="text/javascript">
        let userName = "Welcome {{Auth::user()->firstname}}"
        Swal.fire({
            title: userName,
            html: 'Please change your password before continuing',
            // icon: 'error'
        }).then(function() {
            window.location = "{{ url('/sf/changepassword') }}";
        });
    </script>
    @endif -->

    <script>
        function initTheme() {
            const darkThemeSelected =
                localStorage.getItem('darkTheme') !== null &&
                localStorage.getItem('darkTheme') === 'dark';
            darkTheme.checked = darkThemeSelected;
            darkThemeSelected ? document.body.setAttribute('data-theme', 'dark') :
                document.body.removeAttribute('data-theme');
        }

        function resetTheme() {

            if (darkTheme.checked) {
                document.body.setAttribute('data-theme', 'dark');
                localStorage.setItem('darkTheme', 'dark');
            } else {
                document.body.removeAttribute('data-theme');
                localStorage.removeItem('darkTheme');
            }
        }
    </script>

    <script>
        const darkTheme = document.getElementById('themeSwitch');
        // this is here so we can get the body dark mode before the page displays
        // otherwise the page will be white for a second...
        initTheme();

        window.addEventListener('load', () => {
            if (darkTheme) {
                initTheme();
                darkTheme.addEventListener('change', () => {
                    resetTheme();
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".view").attr('disabled', 'disabled');
            $('#edit').on('click', function() {
                $("input").removeAttr('disabled');
                $('#edit').hide();
                $('#submit').show();
            });
            $('#edit-company').on('hidden.bs.modal', function(event) {
                $(".view").attr('disabled', 'disabled');
                $('#edit').show();
                $('#submit').hide();
            });


            // here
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
 height="700"
 style="width: 100%; background: url(https://thumbs.gfycat.com/DearWellinformedDalmatian-size_restricted.gif) center center no-repeat;">
`;
                } else {
                    preview.innerHTML = `<p class="text-warning">Unsupported file format</p>`;
                }
            }

            const $resourceDiv = $('#contentDivResources');
            if ($resourceDiv.length) {
                console.log("resourceDiv exits");
                const resourcePath = $resourceDiv.data('resources');

                if (resourcePath) {
                    console.log("Loading resource:", resourcePath);
                    DisplayLibraryFromUrl(`/${resourcePath}`, '#contentDivResources')
                }

            } else {
                console.log("It doesn't exist");
            }


        });
    </script>
    <script>
        $(document).ready(function() {
            var table = $('#leaders').DataTable({
                initComplete: function() {
                    this.api().columns('.select-filter').every(function() {
                        var column = this;
                        var colTitle = this.header().innerHTML
                        var select = $('<div class="col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="' + colTitle + '" placeholder="' + colTitle + '"/></div>')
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
                // processing: true,
                // serverSide: true,
                ajax: 'https://reqres.in/api/users',
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'last_name'
                    },
                    {
                        data: 'id',
                        render: function(dataField) {
                            return `<span class="px-3 py-1 text-white result--green">` + dataField + `0</span> `;
                        }
                    },
                    {
                        data: 'id',
                        render: function(dataField) {
                            return `
                         <div class="py-1 px-1 text-white trophy--blue m-0">
                             <img src="{{ asset('staff/img/cup.png') }}" class="img-fluid" />
                             <span class="ml-2">` + dataField + `9</span>
                         </div> `;
                        }
                    }
                ]
            });
            $('#searchbox').on('keyup', function() {
                table.search(this.value).draw();
            });



        });
    </script>

    <!-- download certificate -->
    @if (isset($allowDownload))
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>


    <script>
        $(document).on('click', '.generateCert', function() {
            const $btn = $(this);
            const courseUserId = $btn.data('course-user-id');
            const slug = $btn.data('course-slug');
            const certLink = $btn.data('downloadlink');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                }
            });

            $.ajax({
                url: `{{ route('tenant.staff.generateCert') }}`,
                method: 'POST',
                data: {
                    course_user_id: courseUserId,
                    slug
                },
                success: function(res) {
                    if (res.type === 'exist') {
                        Swal.fire({
                            title: 'Certificate already exists',
                            text: 'Would you like to regenerate or download the existing certificate?',
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonText: 'Regenerate',
                            cancelButtonText: 'Download',
                            customClass: {
                                cancelButton: "btn btn-success btn-sm",
                                confirmButton: "btn btn-info btn-sm",
                                title: "font-16",
                                htmlContainer: "font-14"
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Trigger regenerate request
                                $.ajax({
                                    url: `{{ route('tenant.staff.generateCert') }}`,
                                    method: 'POST',
                                    data: {
                                        course_user_id: courseUserId,
                                        slug,
                                        type: 'regenerate'
                                    },
                                    success: function(regRes) {
                                        showCountdown(regRes?.url);
                                    },
                                    error: function() {
                                        Swal.fire('Error', 'Could not regenerate certificate.', 'error');
                                    }
                                });
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                                window.open(certLink, '_blank');
                            }
                        });
                    } else {
                        // Handle new certificate generation case here
                        showCountdown(res.url);
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            });
        });

        // Countdown modal (45–60s)
        function showCountdown(certLink) {
            let seconds = 90;

            Swal.fire({
                title: 'Regenerating Certificate...',
                html: `
                    <p class="font-12">You can download your certificate in <strong><span id="countdown">${seconds}</span> seconds</strong>.</p>
                    <button id="downloadNow" class="btn btn-success btn-sm" style="display:inline-block;" disabled>Download</button>
                `,
                allowOutsideClick: false,
                showConfirmButton: false,
                showCancelButton: true,
                customClass: {
                    cancelButton: "btn btn-danger btn-sm",
                    title: "font-16"
                },

            });

            initiateCountdown(seconds, certLink)
            initiateDownload(certLink);
        }

        function initiateDownload(certlink) {
            const downloadBtn = document.getElementById('downloadNow');


            downloadBtn.addEventListener('click', () => {
                window.open(certlink, '_blank');
                Swal.close();
            });
        }

        function initiateCountdown(seconds, certlink) {
            const countdownEl = document.getElementById('countdown');
            const downloadBtn = document.getElementById('downloadNow');

            const interval = setInterval(() => {
                seconds--;
                countdownEl.textContent = seconds;

                if (seconds <= 0) {
                    clearInterval(interval);
                    downloadBtn.disabled = false;
                    downloadBtn.textContent = 'Download';
                }

                downloadBtn.attr("data-downloadlink", certlink);
            }, 1000);
        }
    </script>

    @endif


    @if(isset($staff_course_page) && $staff_course_page == 'yes')
    <script>
        $(document).ready(function() {

            $('.rateCourseModal').click(function() {
                var url = $(this).attr("data-url");

                $('#rateForm').get(0).setAttribute('action', url); //this works

                $('#rateCourseModal').modal('show');
            });

        });
    </script>
    @endif




    <!-- 3. AddChat JS -->
    <!-- Modern browsers -->
    {{--<script type="module" src="{{ asset('assets/addchat/js/addchat.min.js') }}"></script>--}}
    {{--<script nomodule src="{{ asset('assets/addchat/js/addchat-legacy.min.js') }} "></script>--}}




    {{--DISABLE 2023-05-22<script src="<?= asset('addchat/js/addchat.min.js') ?>"></script>--}}
    @include('layouts.firebasepush')
    {{--<script src="{{ asset('/firebase-messaging-sw.js') }}"></script>--}}
</body>
@include('layouts.notify')
@include('layouts.trackerJS')

</html>
