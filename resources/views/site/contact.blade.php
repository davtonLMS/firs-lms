@extends('layouts.Site')
@section('content')
    <section class="py-5 bg-grey">
        <div class="container px-5">
            <div class="row">
                <div class="col-sm-8 text-center mx-auto" style="margin: 100px 0 30px">
                    <h1 class="text-dark pt-3 mb-2 text-center font-45 font-weight-bold">Contact Us</h1>
                    <p class="font-20 text-center px-4">We'd love to talk about how we can help you.</p>
                </div>
            </div>

            <form action="" method="post">
                @csrf

                <div class="row">
                    <!-- Input -->
                    <div class="col-sm-6 mb-4">
                        <div class="js-form-message">
                            <label class="input-label">Your name</label>
                            <input type="text" class="form-control" name="name" placeholder="James Smart" aria-label="Jeff Bakare" required="" data-msg="Please enter your name.">
                        </div>
                    </div>
                    <!-- End Input -->

                    <!-- Input -->
                    <div class="col-sm-6 mb-4">
                        <div class="js-form-message">
                            <label class="input-label">Your email address</label>
                            <input type="email" class="form-control" name="email" placeholder="js@gmail.com" aria-label="jackwayley@gmail.com" required="" data-msg="Please enter a valid email address.">
                        </div>
                    </div>
                    <!-- End Input -->

                    <div class="w-100"></div>

                    <!-- Input -->
                    <div class="col-sm-6 mb-4">
                        <div class="js-form-message">
                            <label class="input-label">Subject</label>
                            <input type="text" class="form-control" name="subject" placeholder="Your message subject" aria-label="Web design" required="" data-msg="Please enter a subject.">
                        </div>
                    </div>
                    <!-- End Input -->

                    <!-- Input -->
                    <div class="col-sm-6 mb-4">
                        <div class="js-form-message">
                            <label class="input-label">Your phone number</label>
                            <input type="tel" class="form-control phone" name="phone" placeholder="+2348000000000" aria-label="+2348000000000" required="" data-msg="Please enter a valid phone number.">
                        </div>
                    </div>
                    <!-- End Input -->
                </div>
                <div class="js-form-message mb-6">
                    <label class="input-label">How can we help you?</label>
                    <div class="input-group">
                        <textarea class="form-control" rows="4" name="message" placeholder="Hi there, I would like to ..." aria-label="Hi there, I would like to ..." required="" data-msg="Please enter a reason."></textarea>
                    </div>

{{--                    <div class="form-group pt-4">--}}
{{--                        <button class="btn btn-primary btn-block" type="submit" >Send</button>--}}
{{--                    </div>--}}
                </div>

                {!! htmlFormSnippet() !!}
                <div class="form-group pt-4">
                    <button class="btn btn-primary btn-block" type="submit" >Send</button>
                </div>

            </form>




        </div>

    </section>
    <!--banner intro-->

    <section class="py-2 bg-grey">
        <div class="container px-5">
            <div class="row">
                <div class="col-sm-8 text-center mx-auto">
                    <h1 class="text-dark pt-3 mb-2 text-center font-45 font-weight-bold">Office Address</h1>
                    <p class="font-20 text-center px-4">2nd Floor, <br>RockHaven Office Suites, <br>4 Hughes Avenue, Yaba, <br>Lagos, Nigeria</p>
                </div>
            </div>

        </div>

    </section>
@endsection
