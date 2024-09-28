@extends('layouts.Admin')
@section('content')

<!-- Page Content  -->
<div id="content">
    <div class="position-relative">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 my-4">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-12 px-0 my-4">
                        <span class="text-green text-uppercase">Survey</span>
                    </div>
                    <div class="">
                        <ul>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 1: On a scale of 1 to 10, how would you rate the clarity of the course instructions?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 2: Did the course meet your expectation?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 3: How likely are you to apply the knowledge gained from this course to your work?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 4: Were the assesment and assignment relevant to the course contentment?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 5: Did you encounter any technical details while accessing the course materials?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 6: How would you rate the responsiveness of our customer support for any issues you faced during the course?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 7: Did you find the course duration suitable for the content covered?</li>
                            <li class="font-12 text-dim mb-0 font-weight-light">Question 8: Please share any challenges or commendations on the course and any suggestions for improvement.</li>
                        </ul>
                     
                    </div>
                </div>



                <div class="card--dashboard mt-4 p-3">
                    <table id="leaders_" class="table-responsive-lg leaders data_table dataTables_wrapper table table-striped" style="width:100%">


                        <thead class="border-top--0">
                            <tr>
                                <th class="text-dark text-center">#</th>
                                <th class="text-dark">User Details</th>
                                <th class="text-dark select-filter">Course</th>
                                <th class="text-dark">Question 1</th>
                                <th class="text-dark select-filter">Question 2</th>
                                <th class="text-dark select-filter">Question 3</th>
                                <th class="text-dark">Question 4</th>
                                <th class="text-dark">Question 5</th>
                                <th class="text-dark">Question 6</th>
                                <th class="text-dark">Question 7</th>
                                <th class="text-dark">Question 8</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($survey as $com)

                            <tr>

                                <td> {{ $i }}</td>
                                <td>{{ $com->user->firstname }} {{ $com->user->lastname }} <br>
                                    {{ $com->user->staffid }}

                                </td>
                                <td>
                                    @foreach($com->course_user as $courseUser)
                                    {{ $courseUser->course->name }}
                                    @endforeach

                                </td>

                                <td>
                                    {{ $com->question_1 }}
                                </td>
                                <td>
                                    {{ $com->question_2 }}
                                </td>
                                <td>
                                    {{ $com->question_3 }}
                                </td>
                                <td>
                                    {{ $com->question_4 }}
                                </td>
                                <td>
                                    {{ $com->question_5 }}
                                </td>
                                <td>
                                    {{ $com->question_6 }}
                                </td>
                                <td>
                                    {{ $com->question_7 }}
                                </td>
                                <td>
                                    {{ $com->question_8 }}
                                </td>

                            </tr>
                            <?php $i++; ?>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $survey->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection