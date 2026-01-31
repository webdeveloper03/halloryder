@extends('layouts.driver.app')
@section('css')
<style>
	.attachment_info, .error {
      margin-top: 20px;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #f9f9f9;
      text-align: left;
      word-wrap: break-word;
    }
    .error {
      background-color: #ffebe8;
      border-color: #ffb3a7;
      color: #d8000c;
    }
    .attachment_info p { margin: 8px 0; }
    #navigateBtn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 15px;
      background: #25d366;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    #capturedImage {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-top: 15px;
    }
</style>
@endsection
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Reviews</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('driver.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="{{ @route('driver.ride-reviews-page') }}">Ride Reviews</a>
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
						<a href="{{ @route('driver.ride-reviews-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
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
								<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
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
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride ID</label>
								@if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
									<p>{{$ride->ride_uid}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Date</label>
								@if(isset($ride->date) && !is_null($ride->date))
									<p>{{$ride->date}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Actual Time</label>
								@if(isset($ride->start_time) && !is_null($ride->start_time))
									<p>{{date('h:i A',strtotime($ride->start_time))}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Start Time</label>
								@if(isset($ride->start_time) && !is_null($ride->start_time))
									<p>{{date('h:i A',strtotime($ride->start_time))}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride End Time</label>
								@if(isset($ride->end_time) && !is_null($ride->end_time))
									<p>{{date('h:i A',strtotime($ride->end_time))}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Vehicle Type</label>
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
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Vehicle Name</label>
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
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Vehicle No</label>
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
						<div class="col-md-3">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Status</label>
								@if(isset($ride->status) && !is_null($ride->status))
									<p><?php
									if($ride->status == 1){
										$status = '<label class="badge badge-warning text-white">Ride Not Started</label>';
									}elseif($ride->status == 2){
										$status = '<label class="badge badge-success text-white">Ride Started</label>';
									}elseif($ride->status == 3){
										$status = '<label class="badge badge-success text-white">Ride Completed</label>';
									}elseif($ride->status == 4){
										$status = '<label class="badge badge-danger text-white">Ride Cancelled</label>';
									}elseif($ride->status == 5){
										$status = '<label class="badge badge-danger text-white">Ride Cancelled By Me</label>';
									}else{
										$status = '<label class="badge badge-danger text-white">NA</label>';
									}
									echo $status;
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