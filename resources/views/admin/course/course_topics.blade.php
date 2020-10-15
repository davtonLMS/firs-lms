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


            <div class="row mx-md-2 my-5">
                <div class="col-md-12">

                    <div class="d-flex">
                        <div class="col px-0">
                            <p class="text-grey text-uppercase font-13">
                                <a href="{{ url('hr/course/modules/'.$module_id ?? '') }}">
                                    <img src="{{ asset('hr/img/back_button.png') }}" alt="go back to create course" /> Back
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                           <div class="row">

                                <div class="col-lg-12 px-3 my-4">
                                    <span class="text-green text-uppercase">Topics</span>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <input type="text" id="searchbox" placeholder="Search Quiz" class="form-control form-control-sm font-13 form-border-default bg-trans" />
                                </div>

                                <div class="col-lg-12">
                                    <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                                    <form id="filters-area" class="row justify-content-end">
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                            <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                                        </div>
                                    </form>
                                </div>

                            </div>

                            <div class="text-right my-3">
                                <a href="#" data-toggle="modal" data-target="#add_topic" class="btn font-13 btn-green py-1 text-white">Add New Topic</a>
                            </div>
                        </div>

                    </div>


                    @if(isset($topics) && $topics->count() == 0)
                    <div class="card--dashboard">
                        <div class="px-4 py-5 mt-5 text-center d-nones">
                            <img src="{{ asset('hr/img/sad.png') }}" class="img-fluid mt-5" />
                            <p class="mb-0 mt-3 font-weight-light font-13">You currently have no Topic at the moment.</p>
                            <p class="mb-0 font-weight-light font-13">Click “Add New Topic” to create a new topic.</p>

                            <a href="#" data-toggle="modal" data-target="#add_topic" class="btn font-13 btn-green py-1 text-white">Add New Topic</a>
                        </div>
                    </div>
                    @else

                    <div class="card--dashboard mt-4 p-3">
                        <table id="quiz" class="table-responsive-lg leaders dataTables_wrapper table table-striped" style="width:100%">

                            <button class="btn btn-primary float-right font-14 mb-3 export-table" ><i class="fa fa-file-code mr-1"></i> Export Table</button>
                            <thead class="border-top--0">
                                <tr>
                                    <th class="text-dark text-center">#</th>
                                    <th class="text-dark select-filter">Topic Name</th>
                                    <th class="text-dark select-filter">SCORM Resource</th>
                                    <th class="text-dark select-filter">Document Resource</th>
                                    <th class="text-dark select-filter">Video Resource</th>
                                    <th class="text-dark">Created On</th>
                                    <th class="text-dark" style="min-width: 100px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($topics as $top)
                            <tr>
                                <td class="text-dark text-center">{{ $i }}</td>
                                <td class="text-dark select-filter">{{ $top->name }}</td>
                                <td class="text-dark select-filter">
                                    @if(is_object($top->scormResources))
                                        {{ $top->scormResources->count() }}
                                    @endif
                                </td>
                                <td class="text-dark select-filter">
                                    @if(is_object($top->docResources))
                                        {{ $top->docResources->count() }}
                                    @endif
                                </td>
                                <td class="text-dark select-filter">
                                    @if(is_object($top->videoResources))
                                        {{ $top->videoResources->count() }}
                                    @endif
                                </td>
                                <td class="text-dark">{{ date('Y-m-d', strtotime($top->created_at)) }}</td>
                                <td class="text-dark" style="min-width: 100px">
                                    <a href="#" data-toggle="modal" data-target="#edit_topic" class="btn btn-outline--green py-1 font-11 bg-trans d-none d-lg-inline edit_id">Edit Detail</a>
                                    <a href="#" class="dropdown-togge btn btn-outline--green py-1 font-11 py-1 px-2 bg-transparent" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-caret-down"></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item font-12" href="{{ url('topic/resources/'.$top->id) }}">View Resources</a>
                                        <a class="dropdown-item font-12 d-lg-none edit_id" href="#" data-toggle="modal" data-target="#edit_topic">Edit</a>
                                        <a class="dropdown-item font-12" href="#" onclick="return confirm('Are you sure')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                                <?php $i++; ?>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Add New Topic -->
    <div class="modal fade" id="add_topic" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Add New Topic</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" name="name" type="text" placeholder="Enter a Topic Name" class="form-control">
                            </div>
                            <div class="form-group col-lg-12">
                                <input name="position" type="number" min="1" class="form-control" placeholder="Enter a number">
                            </div>
                        </div>
{{--                        <div class="form-row">--}}
{{--                            <div class="form-group col-lg-12">--}}
{{--                                <input name="no_topics" type="hidden" value="0" class="form-control">--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="submit" class="btn btn-success btn-block mt-5">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Add New Topic End -->

    <!-- Edit Topic -->
    <div class="modal fade" id="edit_topic" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-center mx-auto">Edit Topic</h6>
                    <button type="button" class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="{{ asset('admin/img/modal_cancel.svg') }}" alt="close modal" /></span> </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input id="departmentModalInput" type="text" placeholder="Edit a Topic Name" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <input name="no_topics" type="hidden" value="0" class="form-control">
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-lg-3 ml-auto mx-0">
                                <button type="button" class="btn btn-success btn-block mt-5">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Topic End -->
@endsection

        </div>




        <!-- jQuery CDN - Slim version (=without AJAX) -->
        <script src="js/jquery.min.js"></script>
        <!-- Popper.JS -->
        <script src="js/libs/popper.js/1.14.0/umd/popper.min.js" ></script>
        <!-- Bootstrap JS -->
        <script src="js/bootstrap.min.js"></script>
        <script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="js/dataTables.select.min.js"></script>
        <script type="text/javascript" src="js/dataTables.bootstrap4.min.js"></script>
        <script type="text/javascript" src="js/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
        <script src="js/select2.min.js"></script>
        <script src="js/utility.js"></script>

        <script>
            $(document).ready( function () {
                var table = $('#quiz').DataTable({
                    initComplete: function () {
                        this.api().columns('.select-filter').every( function () {
                            var column = this;
                            var colTitle = this.header().innerHTML
                            var select = $('<div class="col-lg-2 col-md-4 col-sm-6 mb-3"><input type="text" class="form-control  font-13 form-border-default w-100" name="'+colTitle+'" placeholder="'+colTitle+'"/></div>')
                                .prependTo( $('#filters-area') )
                                .on( 'change', function () {
                                    var val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                    );

                                    column
                                        .search( val ? '^'+val+'$' : '', true, false )
                                        .draw();
                                } );

                            column.data().unique().sort().each( function ( d, j ) {
                                // select.append( '<option>'+d+'</option>' )
                            } );
                        } );
                    },
                    // processing: true,
                    // serverSide: true,
                    ajax: 'https://reqres.in/api/users',
                    columns: [
                        { data: 'id' },
                        { data: 'first_name' },
                        { data: 'id', render: function (dataField) { return '1'+dataField; } },
                        { data: 'id', render: function (dataField) { return '2'+dataField; } },
                        { data: 'id', render: function (dataField) { return '4'+dataField; } },
                        { data: 'id', render: function (dataField) { return '2020/04/0'+dataField; } },
                        {
                          "data": null,
                          "defaultContent": `

                                            `
                        }
                    ]
                });
                $('#searchbox').on( 'keyup', function () {
                   table.search( this.value ).draw();
                } );


                $("#min").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });
                $("#max").datepicker({format: 'dd/mm/yyyy', autoclose:true, onSelect: function () { table.draw(); }, changeMonth: true, changeYear: true });

                // Event listener to the two range filtering inputs to redraw on input
                $('#min, #max').change(function () {
                    table.draw();
                });



            });
        </script>

    </body>

</html>
