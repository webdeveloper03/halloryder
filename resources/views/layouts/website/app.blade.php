<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Prevent caching during development -->
        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
        <meta http-equiv="Pragma" content="no-cache" />
        <meta http-equiv="Expires" content="0" />
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <meta name="site_url" content="{{url('/')}}">
        <meta name="site_name" content="{{Helper::siteName()}}">
        <meta name="Description" content="Enter your description here" />
        <title>Explore Delhi with our fast Affordable, Convenient, and Eco-Friendly and Pick-up and Drop-off service</title>
        <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
        <link rel="stylesheet" href="{{asset('assets/css/fonts.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/css/helpers.css?v=1.1')}}" />
        <link rel="stylesheet" href="{{asset('assets/css/style.css?v=1.1')}}" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/css/tempus-dominus.min.css" crossorigin="anonymous">
        <style>
            /* Mobile-specific styles */
            @media (max-width: 600px) {
                .my-swal-popup {
                    font-size: 14px !important;
                    padding: 1rem !important;
                }
                .my-swal-title {
                    font-size: 18px !important;
                }
                .my-swal-button {
                    font-size: 14px !important;
                    padding: 0.5rem 1rem !important;
                }
            }
        </style>
        @yield('css')
    </head>
    <body>
        @include('layouts/website/includes/header')
        <main>
            @yield('content')
        </main>
        <footer></footer>
        <script src="{{asset('assets/js/jquery.min.js')}}"></script>
        <script src="{{asset('assets/js/popper.min.js')}}"></script>
        <script src="{{asset('assets/js//bootstrap.min.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/js/tempus-dominus.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/additional-methods.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{asset('assets/js/main.js')}}"></script>
		<script type="text/javascript">
			@if( Session::has( 'success' ))
				Swal.fire({
					text: "{!! Session::get( 'success' ) !!}",
					icon: "success",
				});
			@endif
			@if( Session::has( 'error' ))
				Swal.fire({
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
