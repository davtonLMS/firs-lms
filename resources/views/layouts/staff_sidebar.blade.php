<nav id="sidebar" class="">
    <div class="sidebar-header">
        <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
            <img src="{{ asset('staff/img/hamburger.svg') }}" />
        </button>
    </div>


    <ul class="list-unstyled components">
{{--        <p class="text-dark text-left ml-4 mb-2 font-35">Hi Adeyemi Inc. </p>--}}
{{--        <p class="text-dull text-left ml-4 my-2 font-14 font-weight-light">Welcome to Davtonlearn.</p>--}}

        <li class="active">
            <a href="{{ url('sf/dashboard') }}">
                <img src="{{ asset('staff/img/dashboard.png') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
            </a>

        </li>

        <li>
            <a href="{{ url('sf/course') }}">
                <img src="{{ asset('staff/img/courses.png') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Courses
            </a>
        </li>

        <li>
            <a href="{{ url('sf/report') }}">
                <img src="{{ asset('staff/img/reports.png') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Communications</p>

{{--        <li>--}}
{{--            <a href="staff_message.html">--}}
{{--                <img src="{{ asset('staff/img/communication.png') }}" alt="Message" class="mb-1 mr-3 img-fluid" width="15" /> Message--}}
{{--            </a>--}}
{{--        </li>--}}

        <li>
            <a href="{{ url('sf/community') }}">
                <img src="{{ asset('staff/img/blog.png') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community
            </a>
        </li>

        <li>
            <a href="{{ url('sf/webinar') }}">
                <img src="{{ asset('staff/img/blog.png') }}" alt="Webinar" class="mb-1 mr-3 img-fluid" width="15" /> Webinar
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Account Management</p>

        <li>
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
