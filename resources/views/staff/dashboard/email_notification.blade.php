@extends('layouts.Staff')
@section('content')

    <div id="content">

        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 mt-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/setting') }}">
                                <img src="{{ asset('hr/img/back_button.svg') }}" alt="go back" class="img-fluid"/> Back
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-md-2 mb-5">
            <div class="col-md-12">
                <div class="card--dashboard">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex border-bottom">
                                <div class="col">
                                    <p class="text-grey mt-3 mb-1 font-13">Email Preferences</p>
                                </div>
                            </div>

                            <div class="px-3">
                                <p class="mt-3">Choose what we send to you and how.</p>

                                <form action="" method="post">
                                    @csrf

                                    @foreach($emails as $item)
                                            <div class="custom-control custom-checkbox mb-4">
                                                <input name="email_notification_ids[]" value="{{ $item->id }}" type="checkbox" @if(!in_array($item->id, $user_emails))  checked="checked" @endif class="custom-control-input" id="check{{ $item->id }}">
                                                <label class="custom-control-label" for="check{{ $item->id }}">{{ $item->name }}</label><br >
{{--                                            <label class="small text-muted" for="check1">Events, webinars, whitepaper emails as well as direct outreach from our digital marketing specialists. Sent 2-5 times per month.</label>--}}
                                            </div>
                                    @endforeach

                                    <div class="form-row my-3">
                                        <div class="col-md-7">
                                            <button type="submit" class="btn btn-green px-4 my-2 width-150 md-btn-block">Update</button>

                                            <button class="btn btn-outline--green ml-lg-4 width-150 px-5 my-2 md-btn-block">Cancel</button>

                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

@endsection
