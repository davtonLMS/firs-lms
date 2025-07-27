@extends('layouts.Hr')
@section('content')
    <!-- Page Content  -->
<div id="content">
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>


    <div class="row mx-md-2 my-5">
        <div class="col-md-12">
            <div class="d-flex">
                <div class="col px-0">
                    <p class="text-green text-uppercase">Courses</p>
                </div>
            </div>

            <div class="card--dashboard">
                <div class="d-flex border-bottom">
                    <div class="col">
                        <p class="my-2 text-uppercase text-green">Assign course to Learning Path Levels</p>
                    </div>
                </div>

                <div class="row mt-3 px-lg-4">
                    <div class="col-lg-12 mb-5">
                        <div class="">

                                <div class="form-row">
                                    <div class="col-lg-4 my-2 border-md-right">
                                        <div class="px-3 py-2">
                                            <form action="" method="post">
                                                @csrf
                                                <div class="form-row">
                                                    <div class="form-group col-lg-12 d-level">
                                                        <select class="custom-select select2" name="level_id">
                                                            <option value="">Select Path Level</option>
                                                            @foreach($learning_path_level as $level)
                                                                <option value="{{ $level->id }}">{{ $level->slug }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-row d-stage" >
                                                    <div class="form-group col-lg-12">
                                                        <select class="js-example-basic-multiple select2" name="course_ids[]" multiple="multiple" required>
                                                            @foreach($courses as $cou)
                                                            <option value="{{ $cou->course_id }}">{{ $cou->course->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <button type="submit" class="font-14 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</button>
                                            </form>
                                        </div>
                                    </div>

                                <div class="col-lg-8 my-2">

                                    <table id="learning_path" class="data_table leaders dataTables_wrapper table table-striped" style="width:100%">

                                        <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark group-filter">Level</th>
                                            <th class="text-dark">Course</th>
                                            <th class="text-dark" style="min-width: 100px">ACTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($learning_courses as $learn)
                                            <tr>
                                                <td class="">{{ $i }}</td>
                                                <td class="text-">{{ $learn->learningPathLevel->slug }}</td>
                                                <td class="text-">{{ $learn->course->name }}</td>
                                                <td class="text-" style="min-width: 100px">
                                                    <a href="{{ url('delete/learning_path_course/'.$learn->id) }}" class="btn btn-outline--green py-1 font-11 bg-transparent d-none d-lg-inline" onclick="return confirm('Are you sure')">Delete</a>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>
                    </div>


                </div>

{{--                <div class="form-row mt-1 text-center">--}}
{{--                    <div class="form-group col-lg-6 mx-auto">--}}
{{--                        <div class="px-3 py-2">--}}
{{--                            <a href="c_add_learning_content.html" class="font-14 w-100 text-white btn btn-green px-5 md-btn-block my-2">Save</a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
        </div>
    </div>
</div>

<!--Notification Modal-->
<div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-right" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-left text-green">Notifications</h6>
                <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
            </div>

            <div class="onboarding-content with-radient px-3 pt-3">

                <div class="row">
                    <div class="col-lg-2">
                        <img src="img/notify.png" alt="notify" />
                    </div>

                    <div class="col-lg-9">
                        <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                        <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                        <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                    </div>
                </div>
                <hr class="mb-3 mt-0" />
                <div class="row">
                    <div class="col-lg-2">
                        <img src="img/notify.png" alt="notify" />
                    </div>

                    <div class="col-lg-9">
                        <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                        <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                        <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
