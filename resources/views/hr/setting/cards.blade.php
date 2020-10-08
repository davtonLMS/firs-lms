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

        <!-- <div class="col-md-12 my-5">
            <p class="text-green text-uppercase font-15">Payment Method</p>
            <div class="w-100 text-right mb-3">
                <a href="add_payment.html" class="btn btn-green font-12">Add New Credit Card</a>
            </div>
            <table id="" class="table-responsive-sm leaders dataTables_wrapper table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Payment Card</th>
                        <th scope="col">Billing Address</th>
                        <th scope="col">Invoice Address</th>
                        <th scope="col">Status</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-bottom">
                        <td style="width: 20%">Visa **95</td>
                        <td style="width: 30%">Adeola Haruna 1A, Hughes Avenue, Alagomeji, Yaba, Lagos, 110001, NG</td>
                        <td style="width: 30%">Adewale Ayuba Plot 3A, Olumuyiwa Street, Off Babington Ashaye Cresent, Omole Phase 1, Lagos, Nigeria.</td>
                        <td style="width: 10%">Active</td>
                        <td style="width: 10%">
                            <a href="edit_payment.html"><i class="fa fa-edit mr-3 text-muted"></i></a>
                            <a href="#"><i class="fa fa-trash text-muted"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div> -->

        <div class="col-md-12 my-5">
            <p class="text-green text-uppercase font-15">Payment Cards</p>

            <div class="w-100 text-right mb-3">
                <a href="{{ url('hr/payment/addcard') }}" onclick="return confirm('Are you sure?')" class="btn btn-green font-12">Add New Card</a>
            </div>

            <div class="row mt-5">
                <div class="col-md-6">
                    @foreach($cards as $car)
                        <a href="{{ url('hr/payment/chargecard/'.$car->id) }}" class="chosse-card" onclick="return confirm('Do you want to use?')">
                            <div class="credit-card-wrap">
                                <div class="mk-icon-world-map"></div>
                                <div class="credit-card-inner">
                                    <div class="mk-icon-sim"></div>
                                    <div class="credit-font credit-card-number text-uppercase">xxxx xxxx xxxx {{ $car->number }}</div>
                                    <footer class="footer">
                                        <div class="clearfix">
                                            <div class="pull-left">
                                                <div class="credit-card-date">
                                                    <span class="title">Expires End</span>
                                                    <span class="credit-font">{{ $car->expiry_month.'/'.$car->expiry_year }}</span>
                                                </div>
                                                <div class="credit-font credit-author text-uppercase">{{ $car->bank }}</div>
                                            </div>
                                            <div class="pull-right"><div class="mk-icon-visa"></div></div>
                                        </div>
                                    </footer>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
