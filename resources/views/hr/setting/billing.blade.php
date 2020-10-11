@extends('layouts.Hr')
@section('content')

    <div id="content">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 my-2">

            <div class="col-md-12 my-5">
                <p class="text-green text-uppercase font-15">Manage Subscription</p>


                <div class="row mx-md-2 mb-5">
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header bg-success py-4 text-center">
                                <h2 class="text-center text-white">Do the math</h2>
                                <span class="font-16 text-white">See how much it costs to use Davtonlms. Enter your no of staff into the calculator to see our charges.</span>
                            </div>
                            <div class="card-body">
                                <form action="{{ url('hr/billing/getplan') }}" method="post" >
                                    @csrf
                                    <div class="input-group pricing-calculator" style="height: 38px">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="icon ion-md-people"></span>
                                            </span>
                                        </span>

                                        <input id="staff-size" name="staff_count" class="form-control font-16 font-weight-500" type="text" placeholder="Staff Size" value="" title="Enter no. of staff" data-toggle="tooltip" data-placement="top" onkeypress='validate(event)' required/>
                                        <input name="plan_cost" id="plan_cost" type="hidden" value="">
                                        <select name="frequency" class="form-control pricing-select border-left font-16 font-weight-500" id="payment-plan">
                                            <option value="quarter">Quarterly</option>
                                            <option value="biannual">Biannually</option>
                                            <option selected value="annual">Annually</option>
                                        </select>
                                        <select name="currency" class="form-control pricing-select curr border-left font-16 font-weight-500 pt-0" id="currency">
{{--                                            <option value="usd">USD</option>--}}
{{--                                            <option value="cad">CAD</option>--}}
                                            <option selected value="ngn">NGN</option>
                                        </select>
                                        <input type="hidden" id="plan_id" name="plan_id" value="">
                                    </div>
                                    <h4 class="mt-4 font-25" id="total-cost"></h4>
                                    <div class="mt-5 w-100 text-center">
                                        <button type="submit" class="btn btn-green font-16" style="display: non;">Choose Plan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

{{--                        <div class="card--dashboard my-4">--}}
{{--                            <div class="d-flex">--}}
{{--                                <div class="col">--}}
{{--                                    <p class="text-grey mt-3 mb-1 font-13">Recent Transaction: <span class="text-green font-weight-bold">Subcription, Courses & Payments</span></p>--}}
{{--                                    <img src="img/medium_line.png" alt="short_line" class="img-fluid" />--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row justify-content-center px-4 mb-4">--}}
{{--                                <div class="col-md-12 my-2">--}}
{{--                                    <div class="d-flex rounded-5 mt-3 height-100p">--}}
{{--                                        <div class="col-8">--}}
{{--                                            <p class="font-12 px-1 mb-4">Suspendisse posuere diam risus euismod vitae nas</p>--}}
{{--                                        </div>--}}

{{--                                        <div class="col-3 offset-1 text-md-right">--}}
{{--                                            <p class="font-12 px-1 mb-4">20/07/19</p>--}}
{{--                                        </div>--}}
{{--                                        <img src="img/transaction_bar.png" class="position-absolute" style="left: 0" />--}}
{{--                                    </div>--}}

{{--                                    <div class="d-flex rounded-5 height-100p">--}}
{{--                                        <div class="col-8 ">--}}
{{--                                            <p class="font-12 px-1 mb-4">Suspendisse posuere diam risus</p>--}}
{{--                                        </div>--}}

{{--                                        <div class="col-3 offset-1 text-md-right">--}}
{{--                                            <p class="font-12 px-1 mb-4">20/07/19</p>--}}
{{--                                        </div>--}}
{{--                                        <img src="img/transaction_bar.png" class="position-absolute" style="left: 0" />--}}
{{--                                    </div>--}}

{{--                                    <div class="d-flex rounded-5 height-100p">--}}
{{--                                        <div class="col-8">--}}
{{--                                            <p class="font-12 px-1 mb-4">Susp</p>--}}
{{--                                        </div>--}}

{{--                                        <div class="col-3 offset-1 text-md-right">--}}
{{--                                            <p class="font-12 px-1 mb-4">20/07/19</p>--}}
{{--                                        </div>--}}
{{--                                        <img src="img/transaction_bar.png" class="position-absolute" style="left: 0" />--}}
{{--                                    </div>--}}
{{--                                </div>--}}


{{--                            </div>--}}
{{--                        </div>--}}
                    </div>


                    <div class="col-md-4">
                        <div class="card--dashboard">
                            <div class="d-flex">
                                <div class="col">
                                    <p class="text-grey mt-3 mb-1 font-13">Current Plan:
                                        <span class="text-green font-weight-bold">
                                            @if(is_object($subscription_plan))
                                                {{ $subscription_plan->min_staff . ' - ' . $subscription_plan->max_staff.' Staff / '.money_price($subscription->cost) . ' ' . ucfirst($subscription->frequency.'ly')}}
                                            @endif
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="row px-4">
                                <img src="img/short_line.png" alt="short_line" class="img-fluid" />
{{--                                <p class="text-green font-13 text-uppercase mt-2">Benefits:</p>--}}
                            </div>
                        </div>


                        <div class="card--dashboard">
                            <div class="d-flex">
                                <div class="col">
                                    <p class="text-grey mt-3 mb-1 font-13">Epxires on:
                                        <span class="text-green font-weight-bold">
                                            {{ date('Y-m-d', strtotime($enddate)) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="row px-4">
                                <img src="img/short_line.png" alt="short_line" class="img-fluid" />
                            </div>
                        </div>


{{--                        <div class="card--dashboard mt-3 text-center">--}}
{{--                            <p class="text-grey mt-3 mb-0 font-13 text-center">Epxires on: {{ date('Y-m-d', strtotime($enddate)) }} </p>--}}

{{--                            <div class="px-4 text-center">--}}
{{--                                <img src="img/short_line.png" alt="short_line" class="img-fluid" />--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
