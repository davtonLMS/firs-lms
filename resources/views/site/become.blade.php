@extends('layouts.Site')
@section('content')


    <section class="banner about text-center" style="background: linear-gradient(180deg, #017AC4 0%, #046BA9 100%);">
        <h1 class="fw-400 text-white">Teach and share with the world online</h1>
    </section><!--banner about-->

    <section id="team bg-light" class="py-5">
        <div class="container">
            <div class="row">
                <!-- Team member -->
                <div class="col-xs-12 w-100">
                    <img src="{{ asset('site/assets/img/train.png') }}" style="width: 40%;margin-left: auto;margin-right: auto;display: block;">
                </div>
                <!-- ./Team member -->
                <div class="text-center w-100 my-4">
                    <a href="#" data-toggle="modal" data-target="#contentModal" class="btn btn-primary my-3 font-18" style="border-radius: 50px;">Get Started Now</a>
                </div>
                <!-- Modal -->
                <div class="modal" id="contentModal" role="dialog" aria-labelledby="contentModal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-dark" id="exampleModalLabel">Become an Instructor</h5>
                                <button type="button" class="btn btn-clear font-20 p-0 font-weight-bold" id="close-modal">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="modal-body">
                                    <form>
                                        <div id="partner_form">
                                            <div class="form-group">
                                                <div class="input-group"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-person"></span></span>
                                                    </span>
                                                    <input class="form-control" id="partner_fullname" type="text" placeholder="Fullname" required="" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="input-group"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-at"></span></span>
                                                    </span>
                                                    <input class="form-control" id="partner_email" type="text" placeholder="Email" required="" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <input type="tel" id="partner_phone" name="phone_number" class="form-control phone w-100" style="background:#fff" placeholder="Contact No." required="">
                                                </div>
                                            </div>

                                            <div class="form-group pt-4">
                                                <button id="partner_register" class="btn btn-primary btn-block" type="submit" disabled="">Register</button>
                                            </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
