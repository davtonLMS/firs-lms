@extends('layouts.Admin')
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
            <div class="d-flex flex-column flex-lg-row mb-5">
                <div class="col-lg-2 px-0">
                    <p class="text-green text-uppercase mb-0 mt-2">
                        REPORTS</p>
                </div>

                <div class="col-lg-3s px-0 my-">
                    <input type="text" class="typeahead form-control form-border-default bg-trans" placeholder="Search Course, department, learning group and staff name" />
                </div>

                <div class="col px-0 text-right">
                    <select class="col-lg-3 mr-2 custom-select my-2 font-12" style="border: 1px solid #4F4F4F; background-color: #fff0;">
                        <option disabled selected>All Courses</option>
                        <option value="Filter">Filter</option>
                        <option value="WY">Wyoming</option>

                        <optgroup label="Pacific Time Zone">
                            <option value="CA">California</option>
                            <option value="NV">Nevada</option>
                            <option value="OR">Oregon</option>
                            <option value="WA">Washington</option>
                        </optgroup>
                    </select>

                    <button class="btn btn-green px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Excel</button>
                    <button class="btn btn-red px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">PDF</button>
                    <button class="btn btn-blue px-lg-4 mx-lg-2 md-btn-block my-2 my-lg-0">Print</button>
                </div>
            </div>
            <!-- <div class="d-flex flex-column flex-lg-row mb-5">
                <div class="col-lg-2 px-0">
                    <p class="text-green text-uppercase mb-0 mt-2">
                        REPORTS</p>
                </div>


            </div> -->

            <div class="card--dashboard container-fluid">
                <div class="row border-bottom px-2">
                    <hr>
                    <div class="col-lg-3">
                        <h6 class="text-green my-3 weight-semi-bold text-uppercase">Davtonlearn Report</h6>
                    </div>

                    <div class="col-lg-9 mt-2">
                        <span class="mr-1 mt-1 align-self-baseline d-none">Sort: </span>
                        <form id="filters-area" class="row justify-content-end">
                            <div class="col-md-4 col-sm-6 mb-3">
                                <input name="min" class="w-100 form-control font-13 form-border-default" id="min" type="text" placeholder="From Date:">
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3">
                                <input name="max" class="w-100 form-control font-13 form-border-default" id="max" type="text" placeholder="To Date:">
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <button class="btn btn-green font-13 w-100" style="min-width: 110px;height: 34px"><i class="fa fa-search mr-1"></i> Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row p-3">

                    <div class="col-lg-9">
                        <div class="row h-100">
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Courses</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $course_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Staff</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $staff_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Total Companies</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $companies_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Active Staff</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">184</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Active Companies</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">{{ $active_companies_count }}</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Course Revenue Generated</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">&#8358;20000</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 my-2">
                                <div class="report-card py-3 h-100">
                                    <h6 class="mb-2 font-18">Subscription Revenue Generated</h6>
                                    <h1 class="font-weight-900 font-60 text_primary">&#8358;20000</h1>
                                    <p class="font-12 text-dim mb-0 font-weight-light">
                                        This place would contain explaination of the what this card shows.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3 my-3">
                        <div class="px-3 report-card h-100">
                            <h6 id="caption" class="mt-3 mb-4 text-center font-18">Device Distribution</h6>

                            <div class="row position-relative">
                                <div class="col-lg-5 position-absolute text-center" style="bottom: -30px;">
                                    <h6 class="font-weight-600 text_primary" >40%</h6>
                                </div>

                                <div class="col-lg-5 offset-lg-2 text-center position-absolute" style="bottom: -25px; right: 0">
                                    <img src="{{ asset('admin/img/phone.png') }}" width="15" alt="Phone" class="img-fluid"/>
                                </div>
                            </div>

                            <div class="mx-auto device" style="
                                                        border: 1px solid rgba(51, 204, 153, 0.1);
                                                        border-radius: 11px;
                                                        width: 30%;
                                                        height: 295px;">

                            </div>



                            <div class="row mb-2">
                                <div class="col-lg-5 offset-lg- text-center"><h6 class="font-weight-600 text_primary">60%</h6></div>
                                <div class="col-lg-5 offset-lg-2 text-center">
                                    <img src="{{ asset('admin/img/pc.png') }}" width="25" alt="Computer" class="img-fluid"/>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

        </div>


        <!-- jQuery CDN - Slim version (=without AJAX) -->
        <script src="js/jquery.min.js"></script>
        <!-- Popper.JS -->
        <script src="js/libs/popper.js/1.14.0/umd/popper.min.js" ></script>
        <!-- Bootstrap JS -->
        <script src="js/bootstrap.min.js"></script>

        <script src="js/chart.js/dist/Chart.min.js"></script>
        <script src="js/select2.min.js"></script>
        <script src="js/typeahead.js"></script>
        <script type="text/javascript" src="js/bootstrap-datepicker.js"></script>
        <script src="js/utility.js"></script>

        <script>

            var MONTHS = ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'];

            var barChartData = {
                labels: ['Apr 22', 'Apr 23', 'Apr 24', 'Apr 25', 'Apr 26'],
                datasets: [{
                    label: 'Course Completion',
                    backgroundColor: "#20A354",
                    borderColor: "#20A354",
                    borderWidth: 1,
                    data: [20, 19, 13, 50, 95]
                }, {
                    label: 'Uncompleted Course ',
                    backgroundColor: "#E5E5E5",
                    borderColor: "#E5E5E5",
                    borderWidth: 1,
                    data: [
                        57, 79, 20, 47, 60,
                    ]
                }]

            };

            var ctx = document.getElementById('overall_data');

            new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontSize: '11',
                                fontColor: '#969da5'
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: 'rgba(0,0,0,0.05)'
                            },
                            barThickness: 5,
                            categoryPercentage: 0.2
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            },
                            gridLines: {
                                color: 'rgba(0,0,0,0.05)',
                                zeroLineColor: '#6896f9'
                            }
                        }]
                    },
                    legend: {
                        display: false
                    },
                    animation: {
                        animateScale: true
                    }
                }
            });


        </script>
         <script>
            $(document).ready( function () {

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
