<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--       <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />-->
        <meta name="description" content="DavtonLearn">
        <meta name="author" content="">
        <title>Welcome to DavtonLearn</title>
        <link rel="shortcut icon" href="{{ asset('hr/img/favicon.png') }}">

        <!-- Bootstrap CSS CDN -->
        <link rel="stylesheet" href="{{ asset('hr/css/bootstrap.min.css') }}">
        <!-- Our Custom CSS -->
        <link rel="stylesheet" href="{{ asset('hr/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('hr/css/jquery.minicolors.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />


        <!-- Font Awesome JS -->
        <script defer src="{{ asset('hr/js/solid.js') }}"></script>
        <script defer src="{{ asset('hr/js/fontawesome.js') }}"></script>
        <style>
            .form-control {
                font-size: 1rem;
                color: #B7B7B7;
            }
            .custom-select {
                color: #4F4F4F;
            }
        </style>
        <style type="text/css">
            .pick-a-color-markup .color-menu.color-menu--inline{
                left: 0;
            }
            .btn-color{
                border: 1px solid #ccc;
                padding: 6px 12px 5px 5px!important;
            }
            button.dropdown-toggle::after{
                right: 3px!important;
            }
            .pick-a-color-markup {
                margin:20px 0px;
            }
            .tooltip-inner {
                background-color: #eee !important;
                color: #333;
            }

            .bs-tooltip-top .arrow::before {
                border-top-color: #eee!important;
            }

            .bs-tooltip-right .arrow::before {
                border-right-color: #eee!important;
            }

            .bs-tooltip-bottom .arrow::before {
                border-bottom-color: #eee!important;
            }

            .bs-tooltip-left .arrow::before {
                border-left-color: #eee!important;
            }

            .curr{
                padding-top: 4px;
            }

            li[data-value="1"]::before, .curr .current.USD::before {
                content: "";
                background-image:url(asset('img/United-States-Flag-icon.png'));
                background-size: 100% 100%;
                display: inline-block;
                height: 25px;
                width:25px;
                position:relative;
                top:5px;
                margin-right: 5px
            }

            li[data-value="2"]::before, .curr .current.CAD::before {
                content: "";
                background-image:url(asset('img/Canada-Flag-icon.png'));
                background-size: 100% 100%;
                display: inline-block;
                height: 25px;
                width:25px;
                position:relative;
                top:5px;
                margin-right: 5px
            }

            li[data-value="3"]::before, .curr .current.NGN::before, .curr .current::before {
                content: "";
                background-image:url(asset('img/Nigeria-Flag-icon.png'));
                background-size: 100% 100%;
                display: inline-block;
                height: 25px;
                width:25px;
                position:relative;
                top:5px;
                margin-right: 5px
            }

            input.font-16::-webkit-input-placeholder {
                font-size: 16px!important;
                font-weight: 500;
                line-height: 3;
            }

            .input-group>.custom-file, .input-group>.custom-select, .input-group>.form-control, .input-group>.form-control-plaintext{
                line-height: 27px;
                border: 1px solid #ccc;
            }

        </style>
    </head>

    <body class="dashboard-body">


        <div class="row justify-content-center">

            <div class="col-md-4">
                <div class="px-4 pt-5 pb-2 position-relative text-center">
                    <img src="{{ asset('site/assets/img/davtonn.png') }}" class="img-fluid" alt="davton learn" style="width: 200px;" />
                </div>
            </div>

        </div>

        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form action="{{ url('onboarding/save') }}" method="post" enctype="multipart/form-data" id="myForm">
                        @csrf

                    <div class="init_setup_card">
                        <div class="alert alert-danger error" role="alert" style="display: none;">
                            Please ensure all fields are completed before you continue.
                        </div>

                        <div class="" id="card_one">

                            <div class="px-3 pt-3 border-bottom" style="background: rgba(20, 90, 155, 0.05);">
                                <div class="row position-relative">
                                    <div class="col-7">
                                        <h3 class="mb-3">Welcome to Davtonlms!</h3>
                                        <p class="font-weight-light mb-4">We take the work out of developing people for business growth.</p>
                                    </div>
                                    <img src="{{ asset('hr/img/Welcome_Illustration.png') }}" class="img-fluid position-absolute welcome_illustration" />
                                </div>

                            </div>

                            <div class="form-row">
                                <div class="col-lg-5 my-2">
                                    <div class="px-3 py-2 text-center">
                                        <p class="font-14 mb-2 font-weight-bold text-left">Select company color</p>
                                        <div class="form-group">
                                          <input type="text" id="hue-demo" class="form-control demo font-13" name="company_color" data-control="hue" value="#ff6161">
                                        </div>

                                    </div>
                                </div>


                                <div class="col-lg-6 my-2">
                                    <div class="px-3 py-2 text-center">
                                        <div class="row">
                                            <div class="col-5 pl-0">
                                                <img src="{{ asset('hr/img/placeholder-logo.png') }}" id="logo_placeholder" alt="Logo Placeholder" class="img-fluid" style="width: auto;height: auto;border-radius: 4px;border: 1px solid #ccc;padding: 2px;" />
                                            </div>

                                            <div class="col-7">
                                                <p class="font-13 mb-0 weight-semi-bold text-left">Upload company logo</p>
                                                <p class="font-11 mb-2 text-dim text-left">Maximum size of 250px x 40px pixel</p>
                                            </div>
                                        </div>

                                        <div class="upload-btn-wrapper">
                                            <button class="btn btn-green font-11 py-1 px-3 mb-2">Upload Logo</button>
                                            <input name="logo" id="logo_image" type="file" accept="images/*"  />
                                        </div>



                                        <p class="font-14 mb-2 font-weight-bold text-left mt-3">Customise Domain Url</p>

                                        <div class="form-group row">
                                            <div class="col-sm-9">
                                                <input type="text" name="domain" disabled value="{{ $company->domain }}" class="form-control" >
                                                <input type="hidden" name="company_id" value="{{ $company_id }}"  >
                                                <input type="hidden" name="user_id" value="{{ $user->id }}"  >
                                            </div>
                                            <label for="domain_url" class="col-sm-2 col-form-label">.davtonlms.com</label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!--second card starts here-->
                        <div class="none" id="card_two">

                            <div class="p-3 border-bottom" style="background: rgba(20, 90, 155, 0.05);">
                                <div class="row position-relative">
                                    <div class="col-lg-7">
                                        <h5 class="mb-3 font-weight-light">Start developing your employees.</h5>
                                        <p class="font-weight-light mb-4">We take the work out of developing people for business growth.</p>
                                    </div>
                                    <img src="{{ asset('hr/img/Welcome_Illustration_2.png') }}" class="img-fluid position-absolute welcome_illustration" />
                                </div>
                            </div>

                            <div class="px-3 mt-3">
                                <p class="font-14 mb-2 weight-semi-bold text-left">Select Home Page Design</p>
                            </div>

                            <div class="form-row mt-3">

                                <div class="form-group col-lg-12">
                                    <div class="d-flex">
                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="home_default" name="page_design" checked value="default" class="custom-control-input">
                                                <label class="custom-control-label small" for="home_default">Default</label>
                                            </div>
                                            <img src="{{ asset('hr/img/login1.png') }}" class="img-fluid mt-2" width="180" alt="Default" />
                                        </div>

                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="home_style_a" name="page_design" value="style_a" class="custom-control-input">
                                                <label class="custom-control-label small" for="home_style_a">Style A</label>
                                            </div>
                                            <img src="{{ asset('hr/img/login2.png') }}" class="img-fluid mt-2" width="180" alt="Style A" />
                                        </div>

                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="home_style_b" name="page_design" value="style_b" class="custom-control-input">
                                                <label class="custom-control-label small" for="home_style_b">Style B</label>
                                            </div>
                                            <img src="{{ asset('hr/img/login3.png') }}" class="img-fluid mt-2" width="180" alt="Style B" />
                                        </div>

                                    </div>
                                </div>
                            </div>

                            {{--CUSTOMIZE LOGIN--}}
                            <div class="px-3 mt-3">
                                <p class="font-14 mb-2 weight-semi-bold text-left">Customize Login</p>

                                <div class="form-row mt-3">
                                    <div class="form-group col-lg-8">
                                        <label for="headline" class="small">HeadLine</label>
                                        <input type="text" name="headline" maxlength="50" class="form-control font-13" id="headline" placeholder="Enter HeadLine" value="Learn. Onboard. Promote" title="Maximum number of characters allowed is 20" data-toggle="tooltip" data-placement="right" />
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-lg-8">
                                        <label for="body_text" class="small">Body Text</label>
                                        <textarea name="body" type="text" rows="4" maxlength="200" class="form-control  font-13" id="body_text" placeholder="Enter Body Text"  title="Maximum number of characters allowed is 200" data-toggle="tooltip" data-placement="right" >Launch your digital training portal in just a few minutes with davtonlms.  Onboard, promote employee growth, and orchestrate learning across all departments.</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="px-3 mt-3">
                                <p class="font-14 mb-2 weight-semi-bold text-left">Choose a certificate for your company</p>
                            </div>

{{--                            CERTIFICATE--}}
                            <div class="form-row mt-3">

                                <div class="form-group col-lg-12">
                                    <div class="d-flex">
                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="default" value="default" checked name="certificate_type" class="custom-control-input">
                                                <label class="custom-control-label small" for="default">Default</label>
                                            </div>
                                            <img src="{{ asset('hr/img/cert1.png') }}" class="img-fluid mt-2" width="180" alt="Default" />
                                        </div>

                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="style_a" value="style_a" name="certificate_type" class="custom-control-input">
                                                <label class="custom-control-label small" for="style_a">Style A</label>
                                            </div>
                                            <img src="{{ asset('hr/img/cert2.png') }}" class="img-fluid mt-2" width="180" alt="Style A" />
                                        </div>

                                        <div class="col">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="style_b" value="style_b" name="certificate_type" class="custom-control-input">
                                                <label class="custom-control-label small" for="style_b">Style B</label>
                                            </div>
                                            <img src="{{ asset('hr/img/cert3.png') }}" class="img-fluid mt-2" width="180" alt="Style B" />
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <!--third card starts here-->
                        <div id="card_three" class="none">

                            <div class="p-3 border-bottom" style="background: rgba(20, 90, 155, 0.05);">
                                <div class="row position-relative">
                                    <div class="col-lg-7">
                                        <h5 class="mb-3 font-weight-light">Start developing your employees.</h5>
                                        <p class="font-weight-light mb-4">We take the work out of developing people for business growth.</p>
                                    </div>
                                    <img src="{{ asset('hr/img/Welcome_Illustration_2.png') }}" class="img-fluid position-absolute welcome_illustration" />
                                </div>
                            </div>


                            @if(38383==3)
                            <div class="row p-4">
                                <div class="col-lg-7">
{{--                                    <p class="font-14 mb-2 weight-semi-bold text-left">Customize Login</p>--}}

                                    <div class="form-row mt-3">
                                        <div class="form-group col-lg-8">
                                            <label class="small">How many employees would you love to manage?</label>
                                            <input value="1" type="number" name="employee_count" class="form-control form-control-sm input-staff" name="">
                                        </div>
                                    </div>

                                    <p class="font-13">Download this xlsx document to upload your employees. <a href="#" class="text-primary">Download</a></p>

                                    <div class="form-row">
                                        <div class="form-group col-lg-8">
                                            <label for="upload_employees" class="small">Upload your xlsx file here to onboard multiple employees</label>
                                            <input type="file" class="form-control form-control-sm font-14" id="upload_employees" placeholder="Start your free 14-day trial and access all davtonlms.." style="padding-bottom: 32px;" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="card bg-success">
                                      <div class="card-body">
                                        <p class="font-14 text-white">Based on your staff size of
                                            <span class="staff-val">1</span>,
                                            your minimum subscription will be &#8358;
                                            <span class="sub-val">0</span>/Annum.</p>

                                        <p class="font-13 text-white">However, you will receive 14-day trial period.</p>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="row p-4">
                                <div class="col-lg-10 mx-auto">

                                    <div class="card">
                                        <div class="card-header bg-success py-4 text-center">
                                            <h2 class="text-center text-white">Do the math</h2>
                                            <span class="font-16 text-white">See how much it costs to use Davtonlms. Enter your no of staff into the calculator to see our charges.</span>
                                        </div>
                                        <div class="card-body">
                                            <div class="input-group pricing-calculator" style="height: 38px">
                                                <span class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <span class="fa fa-user-friends"></span>
                                                    </span>
                                                </span>
                                                <input id="staff-size" name="staff_count" class="form-control font-16 font-weight-500" type="text" placeholder="Staff Size" value="" title="Enter no. of staff" data-toggle="tooltip" data-placement="top" onkeypress='validate(event)' style="height: 42px" required/>
                                                <select name="frequency" class="form-control pricing-select border-left font-16 font-weight-500" id="payment-plan" style="line-height: 27px">
                                                    <option value="quarter">Quarterly</option>
                                                    <option value="biannual">Biannually</option>
                                                    <option selected value="annual">Annually</option>
                                                </select>
                                                <select name="currency" class="form-control pricing-select curr border-left font-16 font-weight-500 pt-0" id="currency">
                                                    <option value="usd">USD</option>
{{--                                                    <option value="2">CAD</option>--}}
                                                    <option selected value="ngn">NGN</option>
                                                </select>
                                                <input type="hidden" class="paying" name="paying" value="">
                                                <input type="hidden" id="plan_id" name="plan_id" value="">
                                                <input name="plan_cost" id="plan_cost" type="hidden" value="">
                                            </div>
                                            <h4 class="mt-4 font-25" id="total-cost"></h4>
                                        </div>
                                    </div>

{{--                                    <p class="font-13 mt-3">Download this xlsx document to upload your employees. <a href="{{ asset('template/davton_staff_onboard_template.xlsx') }}" download="" class="text-primary">Download</a></p>--}}

                                </div>
                            </div>

                        </div>
                    </div>

                        <div class="px-3">
                            <div class="row my-4">
                                <div class="ml-auto px-3">
                                    <a href="#" id="skip" class="">Skip</a>

                                    <button class="btn btn-green font-13 ml-5" type="button" id="previous" style="display: none;">Back</button>
                                    <button class="btn btn-green font-13 ml-5" type="button" id="choose_template">Continue</button>
                                    <button class="btn btn-green font-13 ml-5" type="submit" id="finish" style="display: none;">Finish</button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="confirmation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="my-2 w-100 text-center">
                                            <h6 class="pb-4 font-weight-400" style="line-height: 24px">The payment provider will attempt to charge your card for validation. This card will be automatically debited after your 14 days trial period. <br><br>Please proceed to make payment.</h6>
                                            <button type="submit" class="btn btn-green font-16" style="display: non;" id="submitBtn">Proceed</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </form>

                </div>
            </div>
        </div>




        <!-- jQuery CDN - Slim version (=without AJAX) -->
        <script src="{{ asset('hr/js/jquery.min.js') }}"></script>
        <!-- Popper.JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" ></script>
        <!-- Bootstrap JS -->
        <script src="{{ asset('hr/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('hr/js/material-picker.min.js') }}"></script>
        <script src="{{ asset('hr/js/utility.js') }}"></script>
        <script src="{{ asset('hr/js/pick-a-color-1.2.3.min.js') }}"></script>
        <script src="{{ asset('hr/js/tinycolor-0.9.15.min.js') }}"></script>
        <script src="{{ asset('hr/js/jquery.minicolors.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>


        <script>
            // $(document).ready(function () {
            //     var next_btn = '<button class="btn btn-green font-13 ml-5" type="button">Next</button>';
            //     var finish_btn = '<button class="btn btn-green font-13 ml-5" type="submit">Finish</button>';
            //     $('#choose_template').html(next_btn);
            //
            //     $('#choose_template').click(function () {
            //         console.log('clea')
            //
            //         if ($('#card_one').is(":visible")) {
            //             console.log($('#card_one').is(":visible"))
            //             $('#card_one').hide('slow');
            //             $('#card_two').show('slow');
            //             $('#choose_template').html(next_btn);
            //         }
            //
            //
            //         else if ($('#card_two').is(":visible")) {
            //             $('#card_two').hide('slow');
            //             $('#card_three').show('slow');
            //             $('#choose_template').html(finish_btn);
            //         }
            //         else if ($('#card_three').is(":visible")) {
            //             $("#myForm").submit();
            //             // window.location.href = `/dashboard/index.html`;
            //         }
            //     })
            // });
            function addCommas(nStr) {
                nStr += '';
                var x = nStr.split('.');
                var x1 = x[0];
                var x2 = x.length > 1 ? '.' + x[1] : '';
                var rgx = /(\d+)(\d{3})/;
                while (rgx.test(x1)) {
                    x1 = x1.replace(rgx, '$1' + ',' + '$2');
                }
                return x1 + x2;
            }
        </script>

        <script>
            $(document).ready( function() {

                $("#submitBtn").click(function(){
                    $("#myForm").submit(); // Submit the form
                });


              $('.demo').each( function() {
                $(this).minicolors({
                  control: $(this).attr('data-control') || 'hue',
                  defaultValue: $(this).attr('data-defaultValue') || '',
                  format: $(this).attr('data-format') || 'hex',
                  keywords: $(this).attr('data-keywords') || '',
                  inline: $(this).attr('data-inline') === 'true',
                  letterCase: $(this).attr('data-letterCase') || 'lowercase',
                  opacity: $(this).attr('data-opacity'),
                  position: $(this).attr('data-position') || 'bottom',
                  swatches: $(this).attr('data-swatches') ? $(this).attr('data-swatches').split('|') : [],
                  change: function(value, opacity) {
                    if( !value ) return;
                    if( opacity ) value += ', ' + opacity;
                    if( typeof console === 'object' ) {
                      // console.log(value);
                    }
                  },
                  theme: 'bootstrap'
                });

              });

            });
        </script>

        @include('auth.init_setup_js')



    </body>

</html>
