<ul class="list-unstyled components">

    <?php if(!isset($pagename)){ $pagename = ''; } ?>

    <li class="<?php echo setActivePage($pagename,'dashboard'); ?>">
        <a href="{{ url('dashboard') }}">
            <img src="{{ asset('admin/img/dashboard.svg') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
        </a>
    </li>
    <p class="text-dull text-left ml-4 my-2 font-12">Company Management</p>
    <li class="<?php echo setActivePage($pagename,'company'); ?>">
        <a href="{{ url('company') }}">
            <img src="{{ asset('admin/img/company.svg') }}" alt="company" class="mb-1 mr-3 img-fluid" width="15" /> Company
        </a>
    </li>
    <li class="<?php echo setActivePage($pagename,'staffs'); ?>">
        <a href="{{ url('staffs') }}">
            <img src="{{ asset('admin/img/staff.svg') }}" alt="staff" class="mb-1 mr-3 img-fluid" width="15" /> Staff
        </a>
    </li>
    <li class="<?php echo setActivePage($pagename,'courses'); ?>">
        <a href="{{ url('courses') }}">
            <img src="{{ asset('admin/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Courses
        </a>
    </li>
    <li class="<?php echo setActivePage($pagename,'certificate'); ?>">
        <a href="{{ url('certificate') }}">
            <img src="{{ asset('admin/img/activity.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Certificates
        </a>
    </li>
    <li class="<?php echo setActivePage($pagename,'reports'); ?>">
        <a href="{{ url('reports') }}">
            <img src="{{ asset('admin/img/reports.svg') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
        </a>
    </li>

    <li class="<?php echo setActivePage($pagename,'survey-response'); ?>">
        <a href="{{ url('survey-response') }}">
            <img src="{{ asset('admin/img/staff.svg') }}" alt="staff" class="mb-1 mr-3 img-fluid" width="15" /> Survey Response
        </a>
    </li>
    <button type="button" class="btn btn-green px-4 position-relative support_button"><img src="{{ asset('admin/img/question.png') }}" class="img-fluid"> Support</button>
    <div class="support-links pt-4 none">
    </div>
</ul>
