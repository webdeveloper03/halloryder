@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Booking Details</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('admin.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="{{ @route('admin.index-page') }}">Bookings</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">View Booking</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" method="post" action="{{@route('admin.assign-driver',['id'=>$booking->id])}}" style="width:100%">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">View Booking Ride</div>
							<a href="{{ @route('admin.unassigned-bookings-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>User Details</h3>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Profile</label>
									@if(isset($booking) && !is_null($booking->user_data->profile_picture))
										<img src="{{URL::asset($booking->user_data->profile_picture)}}" width="90" height="90" class="img-fluid" />
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Name</label>
									@if(isset($booking) && !is_null($booking->user_data))
										<p>{{$booking->user_data->name}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Phone Number</label>
									@if(isset($booking) && !is_null($booking->user_data))
										<p>{{$booking->user_data->phone_number}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Email</label>
									@if(isset($booking) && !is_null($booking->user_data))
										<p>{{$booking->user_data->email}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Pickup Location</h3>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
									@if(isset($booking->pickup_location) && !is_null($booking->pickup_location))
										<p>{{$booking->pickup_location}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Drop Location</h3>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
									@if(isset($booking->drop_location) && !is_null($booking->drop_location))
										<p>{{$booking->drop_location}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Assign Driver</h3>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Driver <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="driver_id" name="driver_id" required data-msg-required="Please select the driver">
										<option value="">Select Driver</option>
										@if(isset($drivers) && $drivers->count() > 0)
											@foreach($drivers as $driver)
												<option value="{{$driver->id}}">{{$driver->name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="card-action text-center">
						<button class="btn btn-success" type="submit" id="ecomm-btn">Submit</button>
						<!--<button class="btn btn-danger">Cancel</button>-->
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
   $('#ecomm-form').validate({
      errorElement: 'span',
      errorPlacement: function (error, element) {
         error.addClass('invalid-feedback');
         element.closest('.form-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
         $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
         $(element).removeClass('is-invalid');
      },
      submitHandler: function (form) {
         _form_data('ecomm-form', 'ecomm-btn');
         form.submit();
      }
   });
</script>
@endsection