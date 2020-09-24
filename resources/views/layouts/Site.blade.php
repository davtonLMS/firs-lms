<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Davton LMS' }}</title>
    <link rel="shortcut icon" href="{{ asset('site/assets/img/favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
    <link rel="stylesheet" href="{{ asset('site/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/css/intlTelInput.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/css/iziToast.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/davton.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/css/custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/vendors/ionicons/dist/css/ionicons.min.css') }}" />

    @if(isset($blogpage) && $blogpage='yes')

        <link rel="stylesheet" href="{{ asset('site/css/modal-video.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('site/css/jquery-comments.css') }}">
        <link rel="stylesheet" href="{{ asset('site/css/socialfloating.css') }}" />
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <style type="">
            .con {
                position: relative;
                width: 100%;
            }

            .image {
                opacity: 1;
                display: block;
                width: 100%;
                height: auto;
                transition: .5s ease;
                backface-visibility: hidden;
            }

            .middle {
                transition: .5s ease;
                opacity: 0;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                -ms-transform: translate(-50%, -50%);
                text-align: center;
            }

            .con:hover .image {
                opacity: 0.7;
            }

            .con:hover .middle {
                opacity: 1;
            }

            .text {
                background-color: #016fb2;
                color: white;
                padding: 10px 26px 10px 31px;
                border-radius: 50%;
            }
        </style>
    @endif

</head>

<body>
    <header>
        @if(34==22)
        <div class="container-fluid advert">
            <div class="row" style="background: #2a3049">
                <div class="div1 d-none d-sm-flex col-sm-3"></div>
                <div class="div2 col-sm-6 text-center">
                    <div class="c-div1 d-sm-none" style="width: 20%;"></div>
                    <div class="c-div2" style="width: 20%;"></div>
                    <div class="c-div3">
                        <div style="display:table;">
                            <div class="text-white pt-1" style="display: table-cell">Use Code: <br>ACHIEVE2020</div>
                        </div>
                    </div>
                    <div class="c-div4" style="width:27%;">
                        <div class="m-0 pt-1" style="display:table;float:right;margin:10px 5px;">
                            <a id="copy-code" href="javascript:void(0);" data-copy-value="ACHIEVE2020" style="display: table-cell" class="cta btn btn-warning font-12 px-1" data-action-id="~c307e68">Copy Coupon</a>
                            <input class="d-none" type="text" value="ACHIEVE2020" id="game">
                        </div>
                    </div>
                </div>
                <div class="div3 d-none d-sm-flex col-sm-3"></div>
            </div>
        </div>
        @endif

        <div class="navbar-fixed-top">
            <div class="navbar navbar-expand-md navbar-light fixed-top d-block">
                <div class="menu-container mx-0 px-0 px-lg-5">
                    <div class="menu">
                        <a class="logo py-1 logo" href="{{ url('home') }}" style="width: 224px;">
                            <img src="{{ asset('site/assets/img/davtonn.png') }}" class="w-100" alt="Logo"></a>
                        <ul class="clearfix d-menu">
                            <li><a href="{{ url('partner') }}">Become a Partner</a></li>
                            <li class="menu-dropdown-icon"><a href="#">For Companies</a>
                                <ul style="display: none;">
                                    <li><a href="#" class="d-none">Content 1</a>
                                        <ul>
                                            <li>
                                                <a href="{{ url('companies') }}" class="d-flex border-bottom">
                                                    <div class="d-block mr-4">
                                                        <img src="{{ asset('site/assets/img/online-learning.svg') }}" width="50">
                                                    </div>
                                                    <div class="d-block">
                                                        <div class="font-14 text-pink">Davtonlms</div>
                                                        <div class="font-12 text-dark">Take your learning online</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('blog') }}" class="d-flex border-bottom">
                                                    <div class="d-block mr-4">
                                                        <img src="{{ asset('site/assets/img/chat.svg') }}" width="50">
                                                    </div>
                                                    <div class="d-block">
                                                        <div class="font-14 text-pink">Blog</div>
                                                        <div class="font-12 text-dark">Latest news from us</div>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="#" class="d-none">Content 2</a>
                                        <ul>
                                            <li>
                                                <a href="{{ url('content') }}" class="d-flex border-bottom">
                                                    <div class="d-block mr-4">
                                                        <img src="{{ asset('site/assets/img/gear.svg') }}" width="50">
                                                    </div>
                                                    <div class="d-block">
                                                        <div class="font-14 text-pink">Content Development</div>
                                                        <div class="font-12 text-dark">Digitize your courses</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('contact') }}" class="d-flex border-bottom">
                                                    <div class="d-block mr-4">
                                                        <img src="{{ asset('site/assets/img/support.svg') }}" width="50">
                                                    </div>
                                                    <div class="d-block">
                                                        <div class="font-14 text-pink">Contact Us</div>
                                                        <div class="font-12 text-dark">Speak with a support agent</div>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="#" class="d-none">Content 3</a>
                                        <ul class="px-4">
                                            <img src="{{ asset('site/assets/img/nav-image.jpg') }}">
                                            <div class="font-16 my-2">Davtonlms gives you more than you can imagine</div>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="{{ url('pricing') }}">Pricing</a></li>
                            <li><a href="{{ url('login') }}">Sign In</a></li>
                            <li class="align-self-center"><a href="{{ url('signup') }}" class="btn btn-primary text-white btn-block py-2">Sign Up</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <div class="section pt-4" id="get-started" style="background-image: url({{ asset('site/assets/img/footer.png') }}); background-size: cover;padding-bottom: 200px">
        <div class="container">
            <div class="section-title mb-4 font-weight-normal">Get started for free today</div>
            <div class="row">
                <div class="col-md-6 col-xl-5 mx-auto">
                    <p class="text-center mb-4">Launch online training in your company in just 30 mins! Try free for 14 days.</p>
                    <div class="form-group">
                        <form action="{{ url('signup') }}" method="get">
                        <div class="input-group active">
                            <input class="form-control" id="email" type="email" name="email" placeholder="Enter your email" required="required" /><span class="input-group-append">
                            <button class="btn btn-primary" type="submit">Sign Up</button></span>
                        </div>
                        </form>
                    </div>
                    <p class="text-center text-secondary"><small>Get started for free. No credit card required.</small></p>
                </div>
            </div>
        </div>
    </div>

    <footer class="main">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-2 col-md-4 col-sm-6 col-12 links mb-5 text-center text-sm-left follow">
                  <h5>Follow us!</h5>
                  <div class="container">
                      <div class="row">
                            <div class="w-100">
                                <ul>
                                    <li><a href="#" data-toggle="modal" data-target="#partnerModal" class="btn btn-outline-light py-1 px-2"><i class="mdi mdi-android"></i> <span>Refer and Earn</span> </a></li>
                                </ul>
                            </div>
                            <a href="" class="col-lg-4 col-md-5 col-3 pl-0"><i class="btn btn-dark ion-logo-facebook social facebook"></i></a>
                            <a href="" class="col-lg-8 col-md-7 col-3 pl-0"><i class="btn btn-dark ion-logo-twitter social twitter"></i></a>
                            <a href="" class="col-lg-4 col-md-5 col-3 pl-0"><i class="btn btn-dark ion-logo-youtube social youtube"></i></a>
                            <a href="" class="col-lg-8 col-md-7 col-3 pl-0"><i class="btn btn-dark ion-logo-linkedin social linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 links mb-5">
                  <h5>Company</h5>
                  <ul>
                    <li><a href="{{ url('about') }}">About us</a></li>
                    <li><a href="{{ url('team') }}">Our team</a></li>
                  </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 links mb-5">
                  <h5>Work with us</h5>
                  <ul>
                    <li><a href="{{ url('become') }}">Become an instructor</a></li>
                  </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 links mb-5">
                  <h5>For Businesses</h5>
                  <ul>
                    <li><a href="{{ url('corporate') }}">Corporate training</a></li>
                  </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 links mb-5">
                  <h5>Contact Us</h5>
                  <ul>
                    <li><a href="mailto:info@davtonlearn.com">info@davtonlearn.com</a></li>
                    <li class="mt-2" style="color: #ccc">2nd Floor, <br>RockHaven Office Suites, <br>4 Hughes Avenue, Yaba, <br>Lagos, Nigeria</li>
                  </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 links mb-5">
                  <h5>Our Partner</h5>
                  <img src="{{ asset('site/assets/img/aep-logo.jpg') }}" style="width: 120px">
                </div>
            </div>

            <div class="row pb-3 text-center">
                <div class="col-5 col-sm-3 col-lg-2 offset-sm-3 offset-lg-4 terms">
                  <a href="{{ url('terms') }}">Terms of Use</a>
                </div>
                <div class="seprator d-sm-inline"></div>
                <div class="col-5 col-sm-3 col-lg-2 px-0 terms last">
                  <a href="{{ url('terms') }}"> Privacy Policy </a>
                </div>
            </div>

        </div>
    </footer>

    <footer class="sub">
        <div class="container">
            <div class="row sub-links">
                <div class="col-4 col-md-4 col-lg-2 text-center offset-lg-2">
                    <div class="btn-group dropup">
                        <a href="" class="btn dropdown-toggle d-flex text-white" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="ion-ios-phone-portrait"></i><span class="d-none d-sm-inline">Request<span class="d-none d-md-inline"> a callback</span></span></a>
                        <div class="callback dropdown-menu">
                            <header class="request cursor-pointer">
                                <button type="button" class="close text-white mt-2 mr-2" data-dismiss="modal">×</button>
                                <h4 class="modal-title pr-4"> REQUEST A CALLBACK</h4>
                            </header>
                            <p class="px-4 pt-2 text-center">Leave your details and Our training consultant will get back to you</p>
                            <form class="px-4 py-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="name3" placeholder="Name">
                                  </div>
                                  <div class="form-group">
                                    <input type="email" class="form-control" id="email3" aria-describedby="emailHelp" placeholder="Email">
                                  </div>
                                <div class="form-group">
                                    <input id="phone3" type="tel" name = "phone_number" class="form-control phone w-100" style="background:#fff" >
                                  </div>
                                  <div class="form-group">
                                    <label for="reason">Reason for contact</label>
                                    <select class="form-control" id="reason">
                                        <option value="services">Services</option>
                                        <option value="in-house">In house training</option>
                                        <option value="lms-deployment">Lms deployment content digitization</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="payment">Payment options</option>
                                        <option value="certification">Certification</option>
                                        <option value="become_trainer">Become a Trainer</option>
                                    </select>
                                  </div>
                                  <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-4 col-md-4 col-lg-4 text-center">
                    <a href="tel:/+2348073914547" class="btn text-white"><i class="ion-md-call "></i><span class="d-none d-sm-inline">Call us<span class="d-none d-md-inline">: +2348073914547</span></span></a>
                </div>
                <div class="col-4 col-md-4 col-lg-2 text-center">
                    <a href="" class="btn chat"><i class="ion-md-chatboxes pt-1"></i><span class="d-none d-sm-inline">Live Chat</span></a>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal" id="partnerModal" role="dialog" aria-labelledby="partnerModal" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-dark" id="exampleModalLabel">Partner Sign Up</h5>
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
    </footer>

    <script src="{{ asset('site/vendors/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('site/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
{{--    <script src="{{ asset('site/vendors/owl.carousel/dist/owl.carousel.min.js') }}"></script>--}}
    <script src="{{ asset('site/js/davton.js') }}"></script>
    <script src="{{ asset('site/js/intlTelInput.js') }}"></script>
    <script src="{{ asset('site/js/iziToast.js') }}"></script>
    <script src="{{ asset('site/js/slick.js') }}"></script>
    <script src="{{ asset('site/js/nav.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>

{{--    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>--}}
    @if(39==909)
    <script>
        $('.pricing-select').niceSelect();
    </script>
    <script>
        $(document).ready(function() {
            cal_price();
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
            function cal_price(){
                size = $('#staff-size').val();
                plan = $('#payment-plan').val();
                cost = 0;
                if (plan == 1) {
                    term = 'quarterly'
                    rate = 0.25
                }
                if (plan == 2){
                    term = 'half-yearly'
                    rate = 0.5
                }
                if (plan == 3){
                    term = 'annually'
                    rate = 1
                }

                if(size > 0 && size <= 5000){
                    price = 5000;
                }
                else if(size > 5000 && size <= 10000){
                    price = 3000;
                }
                else if(size > 10000){
                    price = 2000;
                }
                else{
                    price = 0
                }
                cost = size * price * rate
                $('#total-cost').html('Your licence cost &#x20A6;'+ addCommas(cost) + ' ' + term)
            }
            $('#staff-size').on('input', function(){
                cal_price();

            })
            $('#payment-plan').on('change', function(){
                cal_price();

            })
        })
    </script>
    @endif

    @if(39==99)
    <script type="text/javascript">

        // List of sentences
        var _CONTENT = [ "converting your content to e-learning format", "digitizing your organization's policies & procedures"];

        // Current sentence being processed
        var _PART = 0;

        // Character number of the current sentence being processed
        var _PART_INDEX = 0;

        // Holds the handle returned from setInterval
        var _INTERVAL_VAL;

        // Element that holds the text
        var _ELEMENT = document.querySelector("#text");

        // Implements typing effect
        function Type() {
            var text =  _CONTENT[_PART].substring(0, _PART_INDEX + 1);
            _ELEMENT.innerHTML = "Start " + text;
            _PART_INDEX++;

            // If full sentence has been displayed then start to delete the sentence after some time
            if(text === _CONTENT[_PART]) {
                clearInterval(_INTERVAL_VAL);
                setTimeout(function() {
                    _INTERVAL_VAL = setInterval(Delete, 50);
                }, 1000);
            }
        }

        // Implements deleting effect
        function Delete() {
            var text =  _CONTENT[_PART].substring(0, _PART_INDEX - 1);
            _ELEMENT.innerHTML = "Start " + text;
            _PART_INDEX--;

            // If sentence has been deleted then start to display the next sentence
            if(text === '') {
                clearInterval(_INTERVAL_VAL);

                // If last sentence then display the first one, else move to the next
                if(_PART == (_CONTENT.length - 1))
                    _PART = 0;
                else
                    _PART++;
                _PART_INDEX = 0;

                // Start to display the next sentence after some time
                setTimeout(function() {
                    _INTERVAL_VAL = setInterval(Type, 100);
                }, 200);
            }
        }

        // Start the typing effect on load
        _INTERVAL_VAL = setInterval(Type, 100);

    </script>
    @endif

    @if(isset($pricingpage) && $pricingpage == 'yes')
        <script>
            $('.pricing-select').niceSelect();
        </script>
        <script>
            $(document).ready(function() {
                cal_price();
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
                function cal_price(){
                    size = $('#staff-size').val();
                    plan = $('#payment-plan').val();
                    currency = $('#currency').val();
                    cost = 0;
                    sign = '&#x20A6;';
                    ex = 1
                    if (plan == 1) {
                        term = 'quarterly'
                        rate = 0.25
                    }
                    if (plan == 2){
                        term = 'half-yearly'
                        rate = 0.5
                    }
                    if (plan == 3){
                        term = 'annually'
                        rate = 1
                    }

                    if (currency == 1) {
                        sign = '&#x24;'
                        ex = 0.0026
                    }
                    if (currency == 2){
                        sign = 'C&#x24;'
                        ex = 0.0034
                    }
                    if (currency == 3){
                        sign = '&#x20A6;'
                        ex = 1
                    }

                    if(size > 0 && size <= 5000){
                        price = 5000;
                    }
                    else if(size > 5000 && size <= 10000){
                        price = 3000;
                    }
                    else if(size > 10000){
                        price = 2000;
                    }
                    else{
                        price = 0
                    }
                    cost = size * price * rate * ex

                    $('#total-cost').html('Your licence cost '+ sign + addCommas(cost) + ' ' + term)
                }
                $('#staff-size').on('input', function(){
                    cal_price();

                })
                $('#payment-plan').on('change', function(){
                    cal_price();
                })
                $('#currency').on('change', function(){
                    cal_price();
                })
            })
        </script>
    @endif

    @if(isset($blogpage) && $blogpage=='yes')
        <script src="{{ asset('site/js/jquery-modal-video.js') }}"></script>
        <script src="{{ asset('site/js/jquery.socialfloating.js') }}"></script>
        <script type="text/javascript">
            const myButtons = [
                [
                    { icon: 'fa fa-facebook', enabled: true, link: 'https://www.facebook.com/jqueryscript/', color: '#3b5998' },
                    { icon: 'fa fa-twitter', enabled: true, link: 'https://www.twitter.com/jqueryscript', color: '#00aced' },
                    { icon: 'fa fa-linkedin', enabled: true, link: 'https://www.github.com/jqueryscript/', color: '#333333' },
                    { icon: 'fa fa-whatsapp', enabled: true, link: 'https://www.github.com/jqueryscript/', color: '#20bd26' }
                ]
            ];
            $.socialfloating({
                buttons: myButtons
            });
        </script>
        <script>
            $(".js-modal-btn").modalVideo();
            $(".js-video-button").modalVideo({
                youtube:{
                    controls:1,
                    nocookie: true,
                    loop: 1,
                    autoplay: 1,
                    rel : 0
                }
            });
        </script>
        <script type="text/javascript" src="{{ asset('site/js/jquery-comments.js') }}"></script>
{{--        <script type="text/javascript">--}}
{{--            $('#comments-container').comments({--}}
{{--                getComments: function(success, error) {--}}
{{--                    var commentsArray = [{--}}
{{--                        id: 1,--}}
{{--                        created: '2015-10-01',--}}
{{--                        content: 'Lorem ipsum dolort sit amet',--}}
{{--                        fullname: 'Simon Powell',--}}
{{--                        upvote_count: 2,--}}
{{--                        user_has_upvoted: false--}}
{{--                    }];--}}
{{--                    success(commentsArray);--}}
{{--                }--}}
{{--            });--}}
{{--        </script>--}}



        <script type="text/javascript">
            $(function() {
                @if(isset($blog_id))
                $('#comments-container').comments({
                    <?php
                        if(Auth::check()){

                            $user_id = Auth::id();

                            if(is_file(asset(Auth::user()->image)))
                            {
                                $chat_image =  asset(Auth::user()->image);
                            } else {
                                $chat_image =  asset('admin/img/avatar.png');
                            }
                        } else {
                            $user_id = 0;
                            $chat_image =  asset('admin/img/avatar.png');
                        }


                        ?>

                    profilePictureURL: "<?php echo $chat_image; ?>",
                    currentUserId: "<?php echo $user_id; ?>",
                    roundProfilePictures: true,
                    enablePinging: false,
                    enableAttachments: false,


                    getComments: function(success, error) {
                        var blog_id = "<?php echo $blog_id; ?>";
                        var post_url = "<?php echo url('fetchcomments'); ?>";
                        setTimeout(function() {

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.post( post_url, {'id': blog_id}, function(data){
                                console.log(data);
                                success(data);
                            }, "json");
                        }, 500);



                    },



                    postComment: function(data, success, error) {
                        @if(!Auth::check())
                        alert('Login required to post')
                        @else

                        console.log(data['created']);
                        // console.log(data['content']);
                        if(isNaN(data['id']) && isNaN(data['parent'])){
                            var url =  "<?php echo url('postcomment?jqcid=yes'); ?>";
                        }else{
                            var url =  "<?php echo url('postcomment'); ?>";

                        }

                        setTimeout(function() {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $.post( url, {
                                    'channel_id': "<?php echo $blog_id; ?>",
                                    'content':data['content'],
                                    // 'content_pings':ping_data,
                                    'parent':data['parent'],
                                    'jqcid': data['id'],
                                    'parent_jqcid': data['parent'],
                                    'raw_created': data['created']},

                                success(data)
                            );
                        }, 500);

                        @endif
                    },



                    upvoteComment: function(commentJSON, success, error) {
                        console.log(commentJSON);
                        if(isNaN(commentJSON.id)){
                            console.log('not a number');

                            var upvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + "?jqcid=yes&time=" + commentJSON.created + "&eid=<?php echo $blog_id?>";

                            var downvotesURL =  "<?php echo url('likecomment/'); ?>" + commentJSON.id + '?down=yes&jqcid=yes';

                        }else{

                            console.log('a number');
                            var upvotesURL =  "<?php echo url('forumlikecomment/'); ?>" + commentJSON.id;
                            var downvotesURL =  "<?php echo url('forumlikecomment/'); ?>" + commentJSON.id + '?down=yes';
                            console.log(downvotesURL);
                        }


                        console.log(commentJSON.user_has_upvoted);

                        if(commentJSON.user_has_upvoted) {
                            $.ajax({
                                type: 'post',
                                url: upvotesURL,
                                data: {
                                    comment: commentJSON.id
                                },

                                success: function() {
                                    success(commentJSON)
                                },

                                error: error
                            });

                        } else {

                            $.ajax({
                                type: 'post',
                                url: downvotesURL,
                                success: function() {
                                    success(commentJSON)
                                },

                                error: error
                            });
                        }
                    },

                });

                @endif
            });
        </script>
    @endif

    @if(isset($loginpage) && $loginpage =='yes')
        <script>
            $("body").delegate("#forgot-pwd", "click", function(e){
                e.preventDefault()
                $('#forgot-part').show();
                $('#login-part').hide();
            })

            $("body").delegate("#back-login", "click", function(e){
                e.preventDefault()
                $('#forgot-part').hide();
                $('#login-part').show();
            })

            // $("body").delegate("#submit", "click", function(e){
            //     e.preventDefault()
            //     Swal.showLoading({
            //         title: 'Processing'
            //     })
            //     $.ajax({
            //         url: 'https://reqres.in/api/users',
            //         dataType: 'json',
            //         type: 'post',
            //         contentType: 'application/json',
            //         data: JSON.stringify({'message':'-1'}),
            //         processData: false,
            //         success: function( data, textStatus, jQxhr ){
            //             Swal.fire({
            //                 title: 'Success!',
            //                 text: 'Your Request was successful. An email has been sent to you',
            //                 icon: 'success'
            //             })
            //             $('#forgot-part').hide();
            //             $('#login-part').show();
            //         },
            //         error: function( jqXhr, textStatus, errorThrown ){
            //             Swal.fire({
            //                 title: 'Error!',
            //                 text: 'An error occured while processing request! Please try again',
            //                 icon: 'error'
            //             })
            //             $('#applyModal').modal('hide');
            //         }
            //     });
            // })
        </script>
    @endif

    @if(isset($signuppage) && $signuppage =='yes')
        <script>
            $("body").delegate("#account-type", "change", function(e){
                e.preventDefault()
                $('#company_form').hide();
                $('#partner_form').hide();
                val = $(this).val()
                $('#'+val+'_form').show()
            })
        </script>
    @endif

</body>
@include('layouts.notify')
</html>
