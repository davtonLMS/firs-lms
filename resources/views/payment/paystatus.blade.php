<!DOCTYPE html>
<html>

<head>
    <title>Payment Status</title>
    <meta charset="utf-8">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta content="" name="keywords">
    <meta content="" name="author">
    <meta content="" name="description">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="{{ asset('img/favicon.png') }}" rel="shortcut icon">
    <link href="{{ asset('apple-touch-icon.png') }}" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
    <link href="{{ asset('hr/css/payment.css?version=4.4.0') }}" rel="stylesheet">

    <style>
        body::before {
            content: "";
            position: absolute;
            z-index: -1;
            /*				background: -webkit-gradient(linear, left top, right bottom, from(#D7BBEA), to(#65A8F1));*/
            /*				background: linear-gradient(to bottom right, #D7BBEA, #65A8F1);*/
            background: rgba(4, 36, 113, 0.6);
            background-color: #f2f4f8;
            /*				background-image: url("../img/bg-pattern.png");*/
            background-repeat: no-repeat;
            background-position: 20px 50px;
            top: 0px;
            left: 0px;
            bottom: 0px;
            right: 0px;
        }

        .all-wrapper {
            -webkit-box-shadow: 0px 0px 0px rgba(0, 0, 0, 0.1);
            box-shadow: 0px 0px 0px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            max-width: 1600px;
            margin: 0px auto;
            position: relative;
            min-height: 100%;
        }
    </style>
</head>

<body class="menu-position-side menu-side-left full-screen with-content-panel">
<div class="all-wrapper with-side-panel solid-bg-all">

    <div class="layout-w">
        <div class="content-w">

            <div class="content-i">
                <div class="content-box pb-0">
                    <div class="row justify-content-center">
                        <div class="col-sm-6">

                            <div class="element-wrapper">
                                <div class="element-content">
                                    <div class="element-wrapper">
                                        <div class="element-box p-4">

                                            <div class="text-center my-4">
                                                <img src="{{ asset('img/checked.svg') }}" width="120px" />
                                            </div>
                                            <p class="text-center">{{ $status }}</p>
                                            <p class="text-center">{{ @$msg }}</p>
                                            <p class="text-center">Thanks!</p>
                                            <p class="text-center"><a href="{{ $url }}">Go Home</a></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="display-type"></div>
</div>
</body>

</html>
