@extends('layouts.CompanyAdmin')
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


                    <div class="row mx-md-2 my-5">
                        <div class="col-md-12">

                            <div class="d-flex">
                                <div class="col px-0">
                                    <p class="text-grey text-uppercase font-13">
                                        <a href="{{ url()->previous() }}">
                                            <img src="{{ asset('admin/img/back_button.png') }}" alt="go back to create course" /> Back</a></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                   <div class="row">

                                        <div class="col-lg-12 px-3 my-4">
                                            <span class="text-green text-uppercase">{{ $quiz->name }} Questions</span>
                                        </div>
                                    </div>
                                </div>

                            </div>


                                <div class="card--dashboard mt-4 p-3">
                                <table id="quiz" class="data_table table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

{{--                                    <button class="btn btn-primary float-right font-14 mb-3 export-table" >--}}
{{--                                        <i class="fa fa-file-code mr-1"></i> Export Table--}}
{{--                                    </button>--}}
                                    <thead class="border-top--0">
                                        <tr>
                                            <th class="text-dark text-center">#</th>
                                            <th class="text-dark">Question</th>
{{--                                            <th class="text-dark">No. of Questions</th>--}}
{{--                                            <th class="text-dark">Created On</th>--}}
                                            <th class="text-dark" style="min-width: 100px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questions as $item)
                                    <tr>
                                        <td class=" text-center">{{ $i }}</td>
                                        <td class="text-">{{ $item->question }}</td>
                                        <td class="text-" style="min-width: 100px">
                                            <a href="{{ url('question/edit/'.$item->id) }}" class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline">Edit </a>
                                            <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-caret-down"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item font-12" href="{{ url('delete/question/'.$item->id) }}">Delete</a>
                                            </div>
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
@endsection
