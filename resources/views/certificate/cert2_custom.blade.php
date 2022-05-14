<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=8">
		<title>Certificate</title>
		<meta name="generator" content="">
		<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@700&family=Roboto&family=Sansita+Swashed&display=swap" rel="stylesheet">
        <style>
            body, html {
                height: 100%;
                margin: 0;
            }

            .bg {
                /* The image used */
                background-image: url("{{ asset('certs/cert2.png') }}");

                /* Full height */
                height: 100%;

                /* Center and scale the image nicely */
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
            }
        </style>

		<style type="text/css">
			/*html, body {margin: 0 0 0 0;}*/
			#page_1 {
                position:relative;
                overflow: hidden;
                margin: 0px 0px 0px 0px;
                padding: 0px;
                border: none;
                /*width: 1068px;*/
                height: 986px;
                /*height: 825px;*/
                margin: 0 auto;
                text-align: center;}
			#page_1 #p1dimg1 {position:absolute;top:0px;left:0px;z-index:-1;}
			#page_1 #p1dimg1 #p1img1 {width:100%;height:100%;}
			.dclr {clear:both;float:none;height:1px;margin:0px;padding:0px;overflow:hidden;}
			.w0{
				font-style: normal;
				font-family: 'Open Sans', sans-serif;
			    font-weight: bold;
			    font-size: 60px;
			    color: #1E1A32;
			    margin-top: 110px;
			    margin-bottom: 10px;
			    letter-spacing: 3px;
			}
			.w1 {
				line-height: 0.5;
				 text-align: center;
			}
			.w1 span {
			  	display: inline-block;
			  	position: relative;
			  	color: #1E1A32;
				font-family: 'Roboto', sans-serif;
				font-size: 20px
			}
			.w1 span:before,
			.w1 span:after {
			  content: "";
			  position: absolute;
			  height: 5px;
			  border-bottom: 3px solid #000;
			  top: 0;
			  width: 180px;
			}
			.w1 span:before {
			  right: 100%;
			  margin-right: 15px;
			}
			.w1 span:after {
			  left: 100%;
			  margin-left: 15px;
			}
			.w2 {
			  	color: #1E1A32;
				font-family: 'Roboto', sans-serif;
				font-size: 18px;
				margin-top: 30px;
				letter-spacing: 1px;
			}
			.w3 {
			  	color: #1E1A32;
				font-family: 'Roboto', sans-serif;
				font-size: 50px;
				margin-top: 50px;
				letter-spacing: 1px;
			}
			.w4 {
			  	color: #746F8B;
				font-family: 'Roboto', sans-serif;
				font-size: 18px;
				margin-top: 20px;
				letter-spacing: 1px;
				width: 700px;
				text-align: center;
				margin: 0 auto;
			}
			.sep{
				border-top: 1px solid #000;
				width: 200px;
				margin: 0 auto
			}
			.w5{
				font-family: 'Sansita Swashed', cursive;
				font-size: 20px;
				margin-bottom: 10px;
			}
			.w6{
				font-family: 'Sansita Swashed', cursive;
				font-size: 20px;
				margin: 10px;
			}
			.d{
			    margin-top: 20px;
			    align-items: center;
			}
			.d img{
				max-height: 60px;
				max-width: 200px;
			}

			@media print {
				@page {size: landscape; margin: 0 0 0 0;}
		    }
		</style>
	</head>

	<body style="background-color: #eee">
		<div class="bg" id="page_1">
{{--			<div id="p1dimg1">--}}
{{--				<img src="{{ asset('certs/cert2.png') }}" id="p1img1">--}}
{{--			</div>--}}

			<div class="dclr"></div>
			<p class="w0">CERTIFICATE</p>
			<p class="w1"><span>OF ACHIEVEMENT</span></p>
			<p class="w2">THE CERTIFICATE IS PROUDLY PRESENTED TO</p>
			<p class="w3">{{ $user->firstname.' '.$user->lastname }}</p>
			<p class="w4">This is to Certify that the above name has completed the {{ $course->name }} training/course</p>
			<div class="d">
				<div>
					<p class="w5">{{ $completed_date }}</p>
					<p class="sep"></p>
				</div>
				<div>
					<p class="w5">{{ $company->name }}</p>
					<p class="sep"></p>
				</div>
			</div>
			<p class="w6"><br></p>
			<div class="d" style="gap:40px">
{{--                <img src="{{ asset('certs/dav.png') }}" class="logo1">--}}
                <img src="{{ asset($company->logo) }}" class="logo2">
			</div>
		</div>
	</body>
</html>
