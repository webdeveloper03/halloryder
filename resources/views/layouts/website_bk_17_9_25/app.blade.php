<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta name="title" content="Explore Delhi with our fast Affordable, Convenient, and Eco-Friendly and Pick-up and Drop-off service">
        <meta name="description" content="Book with ease, track your ride in real time, and enjoy cashless payments with {{Helper::siteName()}}. Perfect for solo and group travelers seeking affordable, eco-friendly transport in Delhi.">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="site_url" content="{{url('/')}}">
        <meta name="site_name" content="{{Helper::siteName()}}">
        <!--<title>{{Helper::siteName()}} @if(isset($title) && !is_null($title)) - {{$title}} @endif</title>-->
        <title>Explore Delhi with our fast Affordable, Convenient, and Eco-Friendly and Pick-up and Drop-off service</title>
		<link href="{{URL::asset('assets/css/bootstrap.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/style.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/fontawesome-all.min.css')}}" rel="stylesheet">
		<link id="switcher" href="{{URL::asset('assets/css/color.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/color-switcher.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/owl.carousel.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/responsive.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/icomoon.css')}}" rel="stylesheet">
		<link href="{{URL::asset('assets/css/animate.css')}}" rel="stylesheet">
		<!--[if lt IE 9]>
	      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	    <![endif]-->
		@yield('css')
		<style>
			.mt-100{
				margin-top: 120px;
			}
		</style>
    </head>
	<body>
        <div class="tj-wrapper">
            <div class="loader-outer">
				<div class="tj-loader">
					<img src="{{URL::asset('assets/images/pre-loader.gif')}}" alt="">
					<h2>Loading...</h2>
				</div>
			</div>
            @include('layouts/website/includes/header')
            @yield('content')
            <section class="tj-footer">
				<div class="container">
					<div class="row">
						<div class="col-md-4">
							<div class="about-widget widget">
								<h3>About {{Helper::siteName()}}</h3>
								<p>{{Helper::siteName()}} offers convenient, affordable shared taxi services for oneway and round trips, promoting eco-friendly travel with reliable, safe, and efficient transportation solutions.</p>
								<ul class="fsocial-links">
									<li><a href="{{Helper::siteFacebookLink()}}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="{{Helper::siteTwitterLink()}}" target="_blank"><i class="fab fa-twitter"></i></a></li>
									<li><a href="{{Helper::siteLinkedInLink()}}" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
									<li><a href="{{Helper::siteYoutubeLink()}}" target="_blank"><i class="fab fa-youtube"></i></a></li>
									<li><a href="{{Helper::siteInstagramLink()}}" target="_blank"><i class="fab fa-instagram"></i></a></li>
								</ul>
							</div>
						</div>
						<div class="col-md-4">
							<div class="links-widget widget">
								<h3>Explore Links</h3>
								<ul class="flinks-list">
									<li><i class="far fa-folder"></i><a href="{{@route('website.terms-conditions-page')}}">Terms and Conditions</a></li>
									<li><i class="far fa-folder"></i><a href="{{@route('website.refund-policy-page')}}">Refund Policy</a></li>
									<li><i class="far fa-folder"></i><a href="{{@route('website.privacy-policy-page')}}">Privacy Policy</a></li>
									<li><i class="far fa-folder"></i><a href="{{@route('website.contact-us-page')}}">Contact Us</a></li>
								</ul>
							</div>
						</div>
						<div class="col-md-4">
							<div class="contact-info widget">
								<h3>Contact Info</h3>
								<ul class="contact-box">
									<li>
										<i class="fas fa-home" aria-hidden="true"></i>{{Helper::siteAddress()}}
									</li>
									<li>
										<i class="far fa-envelope-open"></i>
										<a href="mailto:{{Helper::siteEmail()}}">
										{{Helper::siteEmail()}}</a>
									</li>
									<li>
										<i class="fas fa-phone-square"></i>
										{{Helper::sitePhoneNumber()}}
									</li>
									<li>
										<i class="fas fa-globe-asia"></i>
										<a href="{{url('/')}}">{{url('/')}}</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="tj-copyright">
				<div class="container">
					<div class="row">
						<div class="col-md-12 col-sm-12" style="text-align: center">
							<p style="float:none">&copy; Copyrights {{date('Y')}} <a href="{{@route('website.index-page')}}">{{Helper::siteName()}}</a>. All Rights Reserved.</p>
								{{-- <p style="float:none">
								Powered by 
								<a href="https://thirdvisionlogistics.in/" target="_blank">
									<span class="highlight">Third Vision Logistics</span>
								</a>
								</p>
								<p style="float:none">
								Developed by 
								<a href="https://webymom.com/" target="_blank">
									<span class="highlight">WEBYMOM</span>
								</a> --}}
							</p>						
						</div>
					</div>
				</div>
			</section>
        </div>
		<script src="{{URL::asset('assets/js/jquery-1.12.5.min.js')}}"></script>
		<script src="{{URL::asset('assets/js/bootstrap.min.js')}}"></script> 
		<script src="{{URL::asset('assets/js/migrate.js')}}"></script>  
		<script src="{{URL::asset('assets/js/owl.carousel.min.js')}}"></script>
		<script src="{{URL::asset('assets/js/color-switcher.js')}}"></script>	
		<script src="{{URL::asset('assets/js/jquery.isotope.min.js')}}"></script>
		<script src="{{URL::asset('assets/js/imagesloaded.pkgd.min.js')}}"></script>
		<script src="{{URL::asset('assets/js/jquery.counterup.min.js')}}"></script>	
		<script src="{{URL::asset('assets/js/waypoints.min.js')}}"></script>
		<script src="{{URL::asset('assets/js/custom.js')}}"></script>
		<script src="{{URL::asset('assets/js/map.js')}}"></script>
        <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&libraries=places"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/additional-methods.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script type="text/javascript">
			@if( Session::has( 'success' ))
				Swal.fire({
					title: "Good job!",
					text: "{!! Session::get( 'success' ) !!}",
					icon: "success"
				});
			@endif
			@if( Session::has( 'error' ))
				Swal.fire({
					title: "Good job!",
					text: "{!! Session::get( 'error' ) !!}",
					icon: "error"
				});
			@endif
		</script>
		<script>
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': "{{ csrf_token() }}"
				}
			});
    	</script>
		@yield('script')
    </body>
</html>