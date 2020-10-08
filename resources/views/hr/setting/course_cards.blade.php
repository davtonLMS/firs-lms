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
            <p class="text-green text-uppercase font-15">Payment Cards</p>

            <div class="w-100 text-right mb-3">
                <a href="{{ url('hr/course/addcard/'.$course_id) }}" onclick="return confirm('Are you sure?')" class="btn btn-green font-12">Add New Card</a>
            </div>

            <div class="row mt-5">
                <div class="col-md-6">
                    @foreach($cards as $car)
                        <a href="{{ url('hr/course/buy/'.$car->id.'/'.$course_id) }}" class="chosse-card" onclick="return confirm('Do you want to use?')">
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
