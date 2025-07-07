<nav id="sidebar" class="">
    <div class="sidebar-header">
        <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
            <img src="{{ asset('hr/img/hamburger.svg') }}" />
        </button>
    </div>

    <?php if(!isset($pagename)){ $pagename = '';}  echo $pagename; ?>


    <ul class="list-unstyled components">
        <li class="<?php echo setActivePage($pagename,'dashboard'); ?>">
            <a href="{{ url('hr/dashboard') }}">
                <img src="{{ asset('hr/img/dashboard.svg') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Company Management</p>

        <li class="<?php echo setActivePage($pagename,'staff'); ?>">
            <a href="{{ url('hr/staff') }}">
                <img src="{{ asset('hr/img/staff.svg') }}" alt="STAFF" class="mb-1 mr-3 img-fluid" width="15" /> Staff
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'learninggroup'); ?>">
            <a href="{{ url('hr/learninggroup') }}">
                <img src="{{ asset('hr/img/staff.svg') }}" alt="STAFF" class="mb-1 mr-3 img-fluid" width="15" /> Learning Group
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'subsidiary'); ?>">
            <a href="{{ url('hr/subsidiary') }}">
                <img src="{{ asset('hr/img/department_sidebar.svg') }}" alt="subsidiary" class="mb-1 mr-3 img-fluid" width="15" /> Subsidiary
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'division'); ?>">
            <a href="{{ url('hr/division') }}">
                <img src="{{ asset('hr/img/department_sidebar.svg') }}" alt="division" class="mb-1 mr-3 img-fluid" width="15" /> Division
            </a>
        </li>


        <li class="<?php echo setActivePage($pagename,'department'); ?>">
            <a href="{{ url('hr/department') }}">
                <img src="{{ asset('hr/img/department_sidebar.svg') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Department
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'courses'); ?>">
            <a href="{{ url('hr/courses') }}">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Courses
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'learningpath'); ?>">
            <a href="{{ url('hr/learningpath') }}">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Learning Path
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'requests'); ?>">
            <a href="{{ url('hr/course/requests') }}">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Course Requests
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'certificate'); ?>">
            <a href="{{ url('hr/certificate') }}">
                <img src="{{ asset('hr/img/activity.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Certificates
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'training-calender'); ?>">
            <a href="{{ url('hr/training-calender') }}">
                <img src="{{ asset('hr/img/calender.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Training Calendar
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'reports'); ?>">
            <a href="{{ url('hr/reports') }}">
                <img src="{{ asset('hr/img/reports.svg') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Communications</p>

        <li class="<?php echo setActivePage($pagename,'community'); ?>">
            <a href="{{ url('hr/community') }}">
                <img src="{{ asset('hr/img/blog.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community
            </a>
        </li>
        <li class="<?php echo setActivePage($pagename,'communitygroups'); ?>">
            <a href="{{ url('hr/community/groups') }}">
                <img src="{{ asset('hr/img/blog.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community Groups
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'webinar'); ?>">
            <a href="{{ url('hr/webinar') }}">
                <img src="{{ asset('hr/img/webinar.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Webinar
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'pushmsg'); ?>">
            <a href="{{ url('hr/pushmsg') }}">
                <img src="{{ asset('hr/img/webinar.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Push Messages
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'development'); ?>">
            <a href="{{ url('hr/development') }}">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Course Development
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Account Management</p>

        <li class="<?php echo setActivePage($pagename,'admins'); ?>">
            <a href="{{ url('hr/admins') }}">
                <img src="{{ asset('hr/img/admins.png') }}" alt="Admin" class="mb-1 mr-3 img-fluid" width="15" /> Admins
            </a>
        </li>
        <li class="<?php echo setActivePage($pagename,'billing'); ?>">
            <a href="{{ url('hr/billing') }}">
                <img src="{{ asset('hr/img/billing.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Billing & Subcription
            </a>
        </li>

        <li class="<?php echo setActivePage($pagename,'setting'); ?>">
            <a href="{{ url('hr/setting') }}">
                <img src="{{ asset('hr/img/Settings.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Settings
            </a>
        </li>

    </ul>
</nav>
