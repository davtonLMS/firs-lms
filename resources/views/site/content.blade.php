@extends('layouts.Site')
@section('content')

    <section class="pt-lg-5 mt-lg-4">
        <div class="px-0 mx-0">
            @if(383==3)
            <div class="row">
                <div class="col-md-6 px-5 py-5">
                    <!-- <h4 class="font-45 font-weight-bold">Start creating courses</h4> -->
                    <div class="font-45 font-weight-bold d-flex text-primary" id="text"></div>
                    <p class="font-25 mt-4">Davton LMS is an expert content creator.
                        We develop courses ranging from scrum format to videos with illustrative graphics and voiceovers, explainer training videos as well as instructor-led videos.

                        <br>
                        Contact us today for your content digitization.
                    </p>
                    <a href="#" data-toggle="modal" data-target="#contentModal" class="btn btn-primary mt-4 p-3 px-5 font-20" style="border-radius: 50px;">Get Started Now</a>
                    <!-- Modal -->
                    <div class="modal" id="contentModal" role="dialog" aria-labelledby="contentModal" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-dark" id="exampleModalLabel">Content Development Request</h5>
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
                                                <div class="form-group">
                                                    <div class="input-group"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-person"></span></span>
                                                        </span>
                                                        <input class="form-control" id="partner_company" type="text" placeholder="Company Name" required="" />
                                                    </div>
                                                </div>

                                                <select class="custom-select" id="account-type" name="">
                                                  <option value="">Select nature of content</option>
                                                  <option value="">SCORM</option>
                                                  <option value="">Video course with illustrative graphics & voice over</option>
                                                  <option value="">Explainer Video</option>
                                                </select>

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
                <div class="col-md-6 px-0">
                    <img class="w-100" src="{{ asset('site/assets/img/content.jpg') }}">
                </div>
            </div>
            @endif

        <div class="row">
            <div class="col-md-6 px-5 py-5">
                <!-- <h4 class="font-45 font-weight-bold">Start creating courses</h4> -->
                <div class="font-45 font-weight-bold d-flex text-primary" id="text"></div>
                <p class="font-25 mt-4">Companies who use Easygenerator create courses 12x faster. We simplify and accelerate your learning development.</p>
                <a href="#" data-toggle="modal" data-target="#contentModal" class="btn btn-primary mt-4 p-3 px-5 font-20" style="border-radius: 50px;">Get Started Now</a>
                <!-- Modal -->
                <div class="modal" id="contentModal" role="dialog" aria-labelledby="contentModal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-dark" id="exampleModalLabel">Content Development Request</h5>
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
                                            <div class="form-group">
                                                <div class="input-group"><span class="input-group-prepend"><span class="input-group-text"><span class="icon ion-md-person"></span></span>
                                                        </span>
                                                    <input class="form-control" id="partner_company" type="text" placeholder="Company Name" required="" />
                                                </div>
                                            </div>

                                            <select class="custom-select" id="account-type" name="">
                                                <option value="">Select nature of content</option>
                                                <option value="">SCORM</option>
                                                <option value="">Video course with illustrative graphics & voice over</option>
                                                <option value="">Explainer Video</option>
                                            </select>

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
        <div class="col-md-6 px-0">
            <img class="w-100" src="{{ asset('site/assets/img/content.jpg') }}">
        </div>
        </div>



        </div>
    </section><!--banner intro-->

@endsection
