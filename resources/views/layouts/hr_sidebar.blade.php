<nav id="sidebar" class="">
    <div class="sidebar-header">
        <button type="button" id="sidebarCollapse-1" class="btn bg-trans d-none">
            <img src="{{ asset('hr/img/hamburger.svg') }}" />
        </button>
    </div>


    <ul class="list-unstyled components">
{{--        <p class="text-dark text-left ml-4 mb-2 font-35">Hi Adeyemi Inc. </p>--}}
{{--        <p class="text-dull text-left ml-4 my-2 font-14 font-weight-light">Hr247@asanta.com</p>--}}

        <li class="active">
            <a href="{{ url('hr/dashboard') }}">
                <img src="{{ asset('hr/img/dashboard.svg') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Company Management</p>

        <li>
            <a href="{{ url('hr/staff') }}">
                <img src="{{ asset('hr/img/staff.svg') }}" alt="STAFF" class="mb-1 mr-3 img-fluid" width="15" /> Staff
            </a>
        </li>

        <li>
            <a href="{{ url('hr/department') }}">
                <img src="{{ asset('hr/img/department_sidebar.svg') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Department
            </a>
        </li>

        <li>
            <a href="{{ url('hr/courses') }}">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Courses
            </a>
        </li>

        <li>
            <a href="{{ url('hr/certificate') }}">
                <img src="{{ asset('hr/img/activity.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Certificates
            </a>
        </li>

        <li>
            <a href="{{ url('hr/reports') }}">
                <img src="{{ asset('hr/img/reports.svg') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
            </a>
        </li>

{{--        <li>--}}
{{--            <a href="c_quizes.html">--}}
{{--                <img src="{{ asset('hr/img/department_sidebar.svg') }}" alt="quizes" class="mb-1 mr-3 img-fluid" width="15" /> Quizzes--}}
{{--            </a>--}}
{{--        </li>--}}

        <p class="text-dull text-left ml-4 my-2 font-12">Communications</p>

{{--        <li>--}}
{{--            <a href="message.html">--}}
{{--                <img src="{{ asset('hr/img/communication.svg') }}" alt="Message" class="mb-1 mr-3 img-fluid" width="15" /> Message--}}
{{--            </a>--}}
{{--        </li>--}}

        <li>
            <a href="{{ url('hr/community') }}">
                <img src="{{ asset('hr/img/blog.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community
            </a>
        </li>

        <li>
            <a href="{{ url('hr/webinar') }}">
                <img src="{{ asset('hr/img/webinar.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Webinar
            </a>
        </li>

        <li>
            <a href="development.html">
                <img src="{{ asset('hr/img/courses.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Course Development
            </a>
        </li>

        <p class="text-dull text-left ml-4 my-2 font-12">Account Management</p>

        <li>
            <a href="{{ url('hr/admin') }}">
                <img src="{{ asset('hr/img/admins.png') }}" alt="Admin" class="mb-1 mr-3 img-fluid" width="15" /> Admins
                </a>
            </li>

            <li>
                <a href="{{ url('hr/billing') }}">
                    <img src="{{ asset('hr/img/billing.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Billing & Subcription
            </a>
        </li>

        <li>
            <a href="{{ url('hr/setting') }}">
                <img src="{{ asset('hr/img/Settings.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Settings
            </a>
        </li>

        <li>
            <a href="{{ url('logout') }}">
                <img src="{{ asset('hr/img/logout.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Log Out
            </a>
        </li>

        <button type="button" class="btn btn-green px-4 position-relative support_button"><img src="{{ asset('hr/img/question.png') }}" class="img-fluid"> Support</button>

        <div class="support-links pt-4 none">

            <!-- <li class="font-weight-light">
                <a href="#">
                    Help Desk
                </a>
            </li> -->

            <!-- <li class="font-weight-light">
                <a href="#">
                    API Documentation
                </a>
            </li>

            <li class="font-weight-light">
                <a href="development.html">
                    Course Development
                </a>
            </li> -->
        </div>
    </ul>
</nav>
