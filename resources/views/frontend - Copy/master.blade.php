<!DOCTYPE html>
<html lang="en">
<head>
<title>OneTech</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="OneTech shop project">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="{{ asset('web/styles/bootstrap4/bootstrap.min.css') }}">
<link href="{{ asset('web/plugins/fontawesome-free-5.0.1/css/fontawesome-all.css') }}" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="{{ asset('web/plugins/OwlCarousel2-2.2.1/owl.carousel.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('web/plugins/OwlCarousel2-2.2.1/owl.theme.default.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('web/plugins/OwlCarousel2-2.2.1/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('web/plugins/slick-1.8.0/slick.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('web/styles/main_styles.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('web/styles/responsive.css') }}">

</head>

<body>

<div class="super_container">
	
	<!-- Header -->
	@include('frontend.layout.header')
    <!-- end Header -->


	<!-- content -->
    @yield('content')
    <!-- end content -->


	<!-- Newsletter -->
	<div class="newsletter">
		<div class="container">
			<div class="row">
				<div class="col">
					<div class="newsletter_container d-flex flex-lg-row flex-column align-items-lg-center align-items-center justify-content-lg-start justify-content-center">
						<div class="newsletter_title_container">
							<div class="newsletter_icon"><img src="{{ asset('web/images/send.png') }}" alt=""></div>
							<div class="newsletter_title">Sign up for Newsletter</div>
							<div class="newsletter_text"><p>...and receive %20 coupon for first shopping.</p></div>
						</div>
						<div class="newsletter_content clearfix">
							<form action="#" class="newsletter_form">
								<input type="email" class="newsletter_input" required="required" placeholder="Enter your email address">
								<button class="newsletter_button">Subscribe</button>
							</form>
							<div class="newsletter_unsubscribe_link"><a href="#">unsubscribe</a></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <!-- end Header -->

	<!-- Footer -->
	@include('frontend.layout.footer')
    <!-- end Footer -->

	<!-- Copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col">
					
					<div class="copyright_container d-flex flex-sm-row flex-column align-items-center justify-content-start">
						<div class="copyright_content">
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </div>
						<div class="logos ml-sm-auto">
							<ul class="logos_list">
								<li><a href="#"><img src="{{ asset('web/images/logos_1.png') }}" alt=""></a></li>
								<li><a href="#"><img src="{{ asset('web/images/logos_2.png') }}" alt=""></a></li>
								<li><a href="#"><img src="{{ asset('web/images/logos_3.png') }}" alt=""></a></li>
								<li><a href="#"><img src="{{ asset('web/images/logos_4.png') }}" alt=""></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <!-- end Copyright -->
</div>

<script src="{{ asset('web/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('web/styles/bootstrap4/popper.js') }}"></script>
<script src="{{ asset('web/styles/bootstrap4/bootstrap.min.js') }}"></script>
<script src="{{ asset('web/plugins/greensock/TweenMax.min.js') }}"></script>
<script src="{{ asset('web/plugins/greensock/TimelineMax.min.js') }}"></script>
<script src="{{ asset('web/plugins/scrollmagic/ScrollMagic.min.js') }}"></script>
<script src="{{ asset('web/plugins/greensock/animation.gsap.min.js') }}"></script>
<script src="{{ asset('web/plugins/greensock/ScrollToPlugin.min.js') }}"></script>
<script src="{{ asset('web/plugins/OwlCarousel2-2.2.1/owl.carousel.js') }}"></script>
<script src="{{ asset('web/plugins/slick-1.8.0/slick.js') }}"></script>
<script src="{{ asset('web/plugins/easing/easing.js') }}"></script>
<script src="{{ asset('web/js/custom.js') }}"></script>
</body>

</html>