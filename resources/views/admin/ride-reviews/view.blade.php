@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Reviews</h4>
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
				<a href="{{ @route('admin.ride-reviews-page') }}">Ride Reviews</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">View Ride</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<div class="card-title w-100">View Ride</div>
						<a href="{{ @route('admin.ride-reviews-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
					</div>
				</div>
				<div class="card-body">
					<div class="row justify-content-center">
						<?php 
						$ride_reviews = App\Models\RideReview::where('ride_id',$ride->id)->get();
						?>
						@if($ride_reviews->count() > 0)
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Review Details</h3>
								</div>
							</div>
							<div class="col-md-12">
								<div class="table-responsive">
									<table class="table table-striped">
										<thead>
											<tr>
												<th>S.No</th>
												<th>User</th>
												<th>Rating</th>
												<th>Review</th>
												<th>Review Date</th>
											</tr>
										</thead>
										<tbody>
											@foreach($ride_reviews as $ride_review)
												<tr>
													<td>{{$loop->iteration}}</td>
													<td>{{$ride_review->user_data->name}}</td>
													<td>
														@for($i=1;$i<=5;$i++)
															@if ($i <= $ride_review->rating)
																<span class="fa fa-star text-warning"></span>
															@else
																<span class="fa fa-star"></span>
															@endif
														@endfor
													</td>
													<td>{{$ride_review->review}}</td>
													<td>{{$ride_review->created_at->format('d-m-Y')}}</td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						@endif
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Pickup Location</h3>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
								@if(isset($ride->booking->pickup_location) && !is_null($ride->booking->pickup_location))
									<p>{{$ride->booking->pickup_location}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Time</label>
								@if(isset($ride->booking->pickup_time) && !is_null($ride->booking->pickup_time))
									<p>{{$ride->booking->pickup_time}}</p>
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
								<label class="fw-bold text-capitalize mt-2">Drop Location</label>
								@if(isset($ride->booking->drop_location) && !is_null($ride->booking->drop_location))
									<p>{{$ride->booking->drop_location}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Ride Details</h3>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride ID</label>
								@if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
									<p>{{$ride->ride_uid}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Date</label>
								@if(isset($ride->date) && !is_null($ride->date))
									<p>{{$ride->date}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Car Type</label>
								@if(isset($ride->ride_details->car_type_details->type_name) && !is_null($ride->ride_details->car_type_details->type_name))
									<p><?php 
									$car_type = 'NA';
									if(isset($ride->ride_details->car_type_details->type_name) && !is_null($ride->ride_details->car_type_details->type_name)){
										$car_type = $ride->ride_details->car_type_details->type_name;
									}
									echo $car_type;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Car Name</label>
								@if(isset($ride->ride_details->car_details->car_name) && !is_null($ride->ride_details->car_details->car_name))
									<p><?php 
									$car_type = 'NA';
									if(isset($ride->ride_details->car_details->car_name) && !is_null($ride->ride_details->car_details->car_name)){
										$car_type = $ride->ride_details->car_details->car_name;
									}
									echo $car_type;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Car No</label>
								@if(isset($ride->ride_details->car_details->car_reg_number) && !is_null($ride->ride_details->car_details->car_reg_number))
									<p><?php 
									$car_type = 'NA';
									if(isset($ride->ride_details->car_details->car_reg_number) && !is_null($ride->ride_details->car_details->car_reg_number)){
										$car_type = $ride->ride_details->car_details->car_reg_number;
									}
									echo $car_type;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Driver Details</h3>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Driver Profile</label>
								@if(isset($ride->ride_details->driver_details->profile_picture) && !is_null($ride->ride_details->driver_details->profile_picture))
									<img src="{{URL::asset($ride->ride_details->driver_details->profile_picture)}}" width="90" height="90" class="img-fluid" />
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Driver Name</label>
								@if(isset($ride->ride_details->driver_details->name) && !is_null($ride->ride_details->driver_details->name))
									<p><?php 
									$driver_name = 'NA';
									if(isset($ride->ride_details->driver_details->name) && !is_null($ride->ride_details->driver_details->name)){
										$driver_name = $ride->ride_details->driver_details->name;
									}
									echo $driver_name;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Driver Email</label>
								@if(isset($ride->ride_details->driver_details->email) && !is_null($ride->ride_details->driver_details->email))
									<p><?php 
									$driver_email = 'NA';
									if(isset($ride->ride_details->driver_details->email) && !is_null($ride->ride_details->driver_details->email)){
										$driver_email = $ride->ride_details->driver_details->email;
									}
									echo $driver_email;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Driver Phone Number</label>
								@if(isset($ride->ride_details->driver_details->phone_number) && !is_null($ride->ride_details->driver_details->phone_number))
									<p><?php 
									$driver_phone_number = 'NA';
									if(isset($ride->ride_details->driver_details->phone_number) && !is_null($ride->ride_details->driver_details->phone_number)){
										$driver_phone_number = $ride->ride_details->driver_details->phone_number;
									}
									echo $driver_phone_number;
									?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@section('script')
<script src="{{URL::asset('admin-assets/js/plugin/datepicker/bootstrap-datetimepicker.min.js')}}"></script>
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
<script>
	$('.timepicker').datetimepicker({
		format: 'h:mm A', 
	});
</script>
@endsection