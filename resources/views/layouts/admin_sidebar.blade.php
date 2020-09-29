<ul class="list-unstyled components">
    <p class="text-dark text-left ml-4 mb-2 font-35">Hi Adeyemi Inc. </p>
    <p class="text-dull text-left ml-4 my-2 font-14 font-weight-light">Hr247@asanta.com</p>

    <li class="active">
        <a href="{{ url('dashboard') }}">
            <img src="{{ asset('admin/img/dashboard.svg') }}" alt="Dashboard" class="mb-1 mr-3 img-fluid" width="15" /> Dashboard
        </a>

    </li>

    <li>
        <a href="transaction.html">
            <img src="{{ asset('admin/img/money-transfer.svg') }}" alt="quizes" class="mb-1 mr-3 img-fluid" width="15" /> Transaction
        </a>
    </li>

    <li>
        <a href="invoice.html">
            <img src="{{ asset('admin/img/invoices.svg') }}" alt="quizes" class="mb-1 mr-3 img-fluid" width="15" /> Invoice
        </a>
    </li>

    <p class="text-dull text-left ml-4 my-2 font-12">Company Management</p>

    <li>
        <a href="{{ url('company') }}">
            <img src="{{ asset('admin/img/company.svg') }}" alt="company" class="mb-1 mr-3 img-fluid" width="15" /> Company
        </a>
    </li>

    <li>
        <a href="{{ url('staffs') }}">
            <img src="{{ asset('admin/img/staff.svg') }}" alt="staff" class="mb-1 mr-3 img-fluid" width="15" /> Staff
        </a>
    </li>

{{--    <li>--}}
{{--        <a href="{{ url('department') }}">--}}
{{--            <img src="{{ asset('admin/img/department_sidebar.svg') }}" alt="department" class="mb-1 mr-3 img-fluid" width="15" /> Department--}}
{{--        </a>--}}
{{--    </li>--}}

    <li>
        <a href="{{ url('courses') }}">
            <img src="{{ asset('admin/img/courses.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Courses
        </a>
    </li>

    <li>
        <a href="{{ url('certificate') }}">
            <img src="{{ asset('admin/img/activity.svg') }}" alt="courses" class="mb-1 mr-3 img-fluid" width="15" /> Certificates
        </a>
    </li>

    <li>
        <a href="{{ url('reports') }}">
            <img src="{{ asset('admin/img/reports.svg') }}" alt="reports" class="mb-1 mr-3 img-fluid" width="15" /> Reports
        </a>
    </li>

{{--    <li>--}}
{{--        <a href="{{ url('quiz') }}">--}}
{{--            <img src="{{ asset('admin/img/department_sidebar.svg') }}" alt="quizes" class="mb-1 mr-3 img-fluid" width="15" /> Quizzes--}}
{{--        </a>--}}
{{--    </li>--}}




    <p class="text-dull text-left ml-4 my-2 font-12">Communications</p>

    <li>
        <a href="{{ url('message') }}">
            <img src="{{ asset('admin/img/communication.svg') }}" alt="Message" class="mb-1 mr-3 img-fluid" width="15" /> Message
        </a>
    </li>

    <li>
        <a href="{{ url('community') }}">
            <img src="{{ asset('admin/img/blog.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Community
        </a>
    </li>

    <li>
        <a href="{{ url('webinar') }}">
            <img src="{{ asset('admin/img/webinar.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Webinar
        </a>
    </li>

    <p class="text-dull text-left ml-4 my-2 font-12">Account Management</p>

    <li>
        <a href="{{ url('admins') }}">
            <img src="{{ asset('admin/img/admins.png') }}" alt="Admin" class="mb-1 mr-3 img-fluid" width="15" /> Admins
        </a>
    </li>

    <li>
        <a href="{{ url('audits') }}">
            <img src="{{ asset('admin/img/activity.svg') }}" alt="Admin" class="mb-1 mr-3 img-fluid" width="15" /> Audit Trails
        </a>
    </li>

    <!-- <li>
        <a href="billing.html">
            <img src="{{ asset('admin/img/billing.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Billing & Subcription
        </a>
    </li> -->

    <li>
        <a href="{{ url('settings') }}">
            <img src="{{ asset('admin/img/Settings.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Settings
        </a>
    </li>

    <li>
        <a href="{{ url('logout') }}">
            <img src="{{ asset('admin/img/logout.svg') }}" alt="logout" class="mb-1 mr-3 img-fluid" width="15" /> Log Out
        </a>
    </li>


    <p class="text-dull text-left ml-4 my-2 font-12">Content Management</p>

    <li>
        <a href="{{ url('clients') }}">
            <img src="{{ asset('admin/img/communication.svg') }}" class="mb-1 mr-3 img-fluid" width="15" /> Clients
        </a>
    </li>
    <li>
        <a href="{{ url('whydavton') }}">
            <img src="{{ asset('admin/img/communication.svg') }}" class="mb-1 mr-3 img-fluid" width="15" /> Why Davton
        </a>
    </li>
    <li>
        <a href="{{ url('testimony') }}">
            <img src="{{ asset('admin/img/communication.svg') }}" class="mb-1 mr-3 img-fluid" width="15" /> Testimony
        </a>
    </li>
    <li>
        <a href="{{ url('cmsteam') }}">
            <img src="{{ asset('admin/img/communication.svg') }}" class="mb-1 mr-3 img-fluid" width="15" /> Teams
        </a>
    </li>
    <li>
        <a href="{{ url('blog') }}">
            <img src="{{ asset('admin/img/blog.svg') }}" alt="Blog" class="mb-1 mr-3 img-fluid" width="15" /> Blog
        </a>
    </li>




    <button type="button" class="btn btn-green px-4 position-relative support_button"><img src="{{ asset('admin/img/question.png') }}" class="img-fluid"> Support</button>

    <div class="support-links pt-4 none">

        <li class="font-weight-light">
            <a href="#">
                Help Desk
            </a>
        </li>

        <li class="font-weight-light">
            <a href="#">
                API Documentation
            </a>
        </li>

        <li class="font-weight-light">
            <a href="development.html">
                Course Development
            </a>
        </li>
    </div>
</ul>
