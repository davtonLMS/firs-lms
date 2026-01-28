<nav id="sidebar" class="">
    <div class="sidebar-header">
        <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
            <img src="{{ asset('staff/img/hamburger.svg') }}" />
        </button>
    </div>

    <?php if(!isset($pagename)){ $pagename = ''; } ?>


    <ul class="list-unstyled components">

        <li class="<?php echo setActivePage($pagename,'dashboard'); ?>">
            <a href="{{ url('sf/dashboard') }}">
                <img src="{{ asset('staff/img/dashboard.png') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
            </a>

        </li>

        <li class="<?php echo setActivePage($pagename,'course'); ?>">
            <a href="{{ url('sf/course') }}">
                <img src="{{ asset('staff/img/courses.png') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Courses
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'inprogress'); ?>">
            <a href="{{ url('sf/courses/inprogress') }}">
                <img src="{{ asset('staff/img/courses.png') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Courses In-Progress
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'report'); ?>">
            <a href="{{ url('sf/report') }}">
                <img src="{{ asset('staff/img/reports.png') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'training'); ?>">
            <a href="{{ url('sf/training') }}">
                <img src="{{ asset('staff/img/calendar.png') }}" alt="calender" class="mb-1 mr-3 img-fluid" width="15" /> Training Calendar
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'library'); ?>">
            <a href="{{ url('sf/library') }}">
                <img src="{{ asset('staff/img/library.png') }}" alt="library" class="mb-1 mr-3 img-fluid" width="15" /> Open Library
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'reports'); ?>">
            <a href="{{ url('sf/trainers') }}">
                <img src="{{ asset('hr/img/training-calender.svg') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Trainers
            </a>
        </li>

        <!-- <li class="<?php echo setActivePage($pagename,'report'); ?>">
            <a href="{{ url('sf/training/upcoming') }}">
                <img src="{{ asset('staff/img/bell.png') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Upcoming Training
            </a>
        </li> -->

        <p class="text-dull text-left ml-4 my-2 font-12">Communications</p>

        <li class="<?php echo setActivePage($pagename,'community'); ?>" >
            <a href="{{ url('sf/community') }}">
                <img src="{{ asset('staff/img/blog.png') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'webinar'); ?>" >
            <a href="{{ url('sf/webinar') }}">
                <img src="{{ asset('staff/img/blog.png') }}" alt="Webinar" class="mb-1 mr-3 img-fluid" width="15" /> Webinar
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Account Management</p>

        <li class="<?php echo setActivePage($pagename,'setting'); ?>" >
            <a href="{{ url('sf/setting') }}">
                <img src="{{ asset('staff/img/Settings.png') }}" alt="Admin" class="mb-1 mr-3 img-fluid" width="15" /> Settings
            </a>
        </li>

        <li>
            <a href="{{ url('logout') }}">
                <img src="{{ asset('staff/img/logout.png') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Log Out
            </a>
        </li>
    </ul>

</nav>
