<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>{{ config('app.name', 'Larave;') }}{{ (isset($title) && !empty($title)) ? ' - '.$title : null }}</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" type="image/png" href="{{ URL::asset('website-assets/images/fav-icon.png') }}">
	<script src="{{ URL::asset('admin-assets/js/plugin/webfont/webfont.min.js') }}"></script>
	<script>
		WebFont.load({
			google: {"families":["Open+Sans:300,400,600,700"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"], urls: ['{{ URL::asset("admin-assets/css/fonts.css") }}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>
	<link rel="stylesheet" href="{{ URL::asset('admin-assets/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('admin-assets/css/azzara.min.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('admin-assets/css/demo.css') }}">
	@yield('css')
</head>
<body class="login">
	<div class="wrapper wrapper-login">
		@yield('content')
	</div>
	<script src="{{ URL::asset('admin-assets/js/core/jquery.3.2.1.min.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/core/popper.min.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/core/bootstrap.min.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/ready.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/utils.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/plugin/jquery.validate/jquery.validate.min.js') }}"></script>
	<script src="{{ URL::asset('admin-assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
	@yield('script')
	@if( Session::has( 'success' ))
        <script>
            swal({
              title: 'Success',
              text: "{{ Session::get( 'success' ) }}",
              icon: 'success',
              showCancelButton: true,
            });
        </script>
    @endif
    @if( Session::has( 'error' ))
        <script>
            swal({
              title: 'Sorry',
              text: "{{ Session::get( 'error' ) }}",
              icon: 'error',
              showCancelButton: true,
            });
        </script>
    @endif
</body>
</html>