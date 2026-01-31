<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>{{ Helper::siteName() }} {{ (isset($title) && !empty($title)) ? ' Driver - '.$title : null }}</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<meta name="csrf-token" content="{{ csrf_token() }}" />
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
	<link href="{{ URL::asset('admin-assets/css/select2.css') }}" rel="stylesheet" />
	<style>
		.form_errors ul{
			margin: 0px;
			padding-left: 25px;
		}
		@media only screen and (max-width: 768px) {
			.route_btn h5{
				font-size: 10px;
				margin-right: 5px;
				margin-left: 5px;
			}
			.route_btn{
				margin-top: 10px;
			}
		}
	</style>
	@yield('css')
</head>
<body>
<div class="wrapper">
	@include('layouts.franchise.includes.header')
	@include('layouts.franchise.includes.sidebar')
	<div class="main-panel">
		<div class="content">
			@yield('content')
		</div>
	</div>
</div>
<script src="{{ URL::asset('admin-assets/js/core/jquery.3.2.1.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/core/popper.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/moment/moment.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/chart-circle/circles.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/datatables/datatables.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/ready.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/setting-demo.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/select2.full.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery.validate/jquery.validate.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery.validate/additional-methods.min.js') }}"></script>
<script src="{{ URL::asset('admin-assets/js/utils.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
@yield('script')
@if( Session::has( 'success' ))
        <script>
			$.notifyClose();
            var success_content = {};
			success_content.message = "{!! Session::get( 'success' ) !!}";
			success_content.title = 'Success'
			success_content.icon = 'fa fa-check';
            $.notify(success_content,{
				type: 'success',
				placement: {
					from: 'top',
					align: 'right'
				},
				time: 1000,
				delay: 0,
			});
        </script>
    @endif
    @if( Session::has( 'error' ))
        <script>
			$.notifyClose();
            var success_content = {};
			success_content.message = "{!! Session::get( 'error' ) !!}";
			success_content.title = 'Success'
			success_content.icon = 'fa fa-times';
            $.notify(success_content,{
				type: 'danger',
				placement: {
					from: 'top',
					align: 'right'
				},
				time: 1000,
				delay: 0,
			});
        </script>
    @endif
    <script type="text/javascript">
    	function confirm_logout(){
    		swal({
				title: 'Are you sure?',
				text: "You want to end this session!",
				icon: 'warning',
				buttons:{
					confirm: {
						text : 'Yes',
						className : 'btn btn-success'
					},
					cancel: {
						visible: true,
						className: 'btn btn-danger'
					}
				}
			}).then((Delete) => {
				if (Delete) {
					window.location.href = "{{ @route('franchise.logout') }}";
				} else {
					swal.close();
				}
			});
    	}
    </script>
    <script type="text/javascript">
    	$(document).on('click', '.confirm_delete',function(e){
          e.preventDefault();
          var urlToRedirect = e.currentTarget.getAttribute('href');
          swal({
              title: 'Are you sure?',
              text: "You won't be able to revert this!",
              icon: 'warning',
              buttons:{
					confirm: {
						text : 'Yes',
						className : 'btn btn-success'
					},
					cancel: {
						visible: true,
						className: 'btn btn-danger'
					}
				}
            }).then((result) => {
              if (result) {
               window.location.href = urlToRedirect;
              }
            });
      });
      $(document).on('click', '.confirm_status',function(e){
          e.preventDefault();
          var urlToRedirect = e.currentTarget.getAttribute('href');
          swal({
              title: 'Are you sure?',
              text: "You want to change this status?",
              icon: 'warning',
              buttons:{
					confirm: {
						text : 'Yes',
						className : 'btn btn-success'
					},
					cancel: {
						visible: true,
						className: 'btn btn-danger'
					}
				}
            }).then((result) => {
              if (result) {
               window.location.href = urlToRedirect;
              }
            });
      });
      $.ajaxSetup({
	        headers: {
	            'X-CSRF-TOKEN': "{{ csrf_token() }}"
	        }
	    });
    </script>
    <script type="text/javascript">
    	function selectRefresh() {
	    	$('.selectbox').select2({
						theme: "bootstrap",
						placeholder: "Select an Option",
						allowClear: true,
	    			width: '100%'
				});
			}
			$(document).ready(function() {
			  selectRefresh();
			});
    </script>
    <script type="text/javascript">
    	function success_alert_message(message){
    		$.notifyClose();
			var success_content = {};
			success_content.message = message;
			success_content.title = 'Success'
			success_content.icon = 'fa fa-check';
			$.notify(success_content,{
					type: 'success',
					placement: {
						from: 'top',
						align: 'right'
					},
					time: 1000,
					delay: 0,
			});
    	}
    	function error_alert_message(message){
			$.notifyClose();
			var success_content = {};
			success_content.message = message;
			success_content.title = 'Sorry'
			success_content.icon = 'fa fa-check';
			$.notify(success_content,{
					type: 'danger',
					placement: {
						from: 'top',
						align: 'right'
					},
					time: 1000,
					delay: 0,
			});
    	}
    </script>
</body>
</html>