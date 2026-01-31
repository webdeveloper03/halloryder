@extends('layouts.vendor.app')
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
		<h4 class="page-title">Bookings</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('vendor.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="{{ @route('vendor.bookings-index-page') }}">Bookings</a>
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
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<div class="card-title w-100">View Booking</div>
						<a href="{{ @route('vendor.bookings-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
					</div>
				</div>
				<div class="card-body">
					<div class="row justify-content-center">
						@if(isset($ride_details[0]->user_details) && !is_null($ride_details[0]->user_details))
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>User Details</h3>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Profile</label>
									@if(isset($ride_details[0]->user_details->profile_picture) && !is_null($ride_details[0]->user_details->profile_picture))
										<img src="{{URL::asset($ride_details[0]->user_details->profile_picture)}}" width="90" height="90" class="img-fluid" />
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Name</label>
									@if(isset($ride_details[0]->user_details->name) && !is_null($ride_details[0]->user_details->name))
										<p>{{$ride_details[0]->user_details->name}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Phone Number</label>
									@if(isset($ride_details[0]->user_details->phone_number) && !is_null($ride_details[0]->user_details->phone_number))
										<p>{{$ride_details[0]->user_details->phone_number}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group form-group-default">
									<label class="fw-bold text-capitalize mt-2">User Email</label>
									@if(isset($ride_details[0]->user_details->email) && !is_null($ride_details[0]->user_details->email))
										<p>{{$ride_details[0]->user_details->email}}</p>
									@else
										<p>NA</p>
									@endif
								</div>
							</div>
						@endif
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Sender Details</h3>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Sender Name</label>
								@if(isset($ride->sender_name) && !is_null($ride->sender_name))
									<p>{{$ride->sender_name}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Sender Phone Number</label>
								@if(isset($ride->sender_phone) && !is_null($ride->sender_phone))
									<p>{{$ride->sender_phone}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Sender Email</label>
								@if(isset($ride->sender_email) && !is_null($ride->sender_email))
									<p>{{$ride->sender_email}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Receiver Details</h3>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Receiver Name</label>
								@if(isset($ride->receiver_name) && !is_null($ride->receiver_name))
									<p>{{$ride->receiver_name}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Receiver Phone Number</label>
								@if(isset($ride->receiver_phone) && !is_null($ride->receiver_phone))
									<p>{{$ride->receiver_phone}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Receiver Email</label>
								@if(isset($ride->receiver_email) && !is_null($ride->receiver_email))
									<p>{{$ride->receiver_email}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Package Details</h3>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking Mode</label>
								@if(isset($ride->booking_mode) && !is_null($ride->booking_mode))
									@if($ride->booking_mode == 1)
										<p>Standard</p>
									@elseif($ride->booking_mode == 2)
										<p>Dedicated</p>
									@endif
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Weight Slap</label>
								@if(isset($ride->weight_slap_details) && !is_null($ride->weight_slap_details))
									<p>{{$ride->weight_slap_details->weight_from}} - {{$ride->weight_slap_details->weight_to}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Parcel Description</label>
								@if(isset($ride->parcel_description) && !is_null($ride->parcel_description))
									<p>{{$ride->parcel_description}}</p>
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
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
								@if(isset($ride_details[0]->booking_details->pickup_location) && !is_null($ride_details[0]->booking_details->pickup_location))
									<p>{{$ride_details[0]->booking_details->pickup_location}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Time</label>
								@if(isset($ride_details[0]->booking_details->pickup_time) && !is_null($ride_details[0]->booking_details->pickup_time))
									<p>{{$ride_details[0]->booking_details->pickup_time}}</p>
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
								@if(isset($ride_details[0]->booking_details->drop_location) && !is_null($ride_details[0]->booking_details->drop_location))
									<p>{{$ride_details[0]->booking_details->drop_location}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Booking Details</h3>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking ID</label>
								@if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
									<p>{{$ride->ride_uid}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking Date</label>
								@if(isset($ride->date) && !is_null($ride->date))
									<p>{{$ride->date}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking Vehicle Type</label>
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
								<label class="fw-bold text-capitalize mt-2">Booking Vehicle Name</label>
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
								<label class="fw-bold text-capitalize mt-2">Booking Vehicle No</label>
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
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking Status</label>
								@if(isset($ride->status) && !is_null($ride->status))
									<p><?php
									if($ride->status == 1){
										$status = '<label class="badge badge-warning text-white">Booking Not Started</label>';
									}elseif($ride->status == 2){
										$status = '<label class="badge badge-success text-white">Booking Started</label>';
									}elseif($ride->status == 3){
										$status = '<label class="badge badge-success text-white">Booking Completed</label>';
									}elseif($ride->status == 4){
										$status = '<label class="badge badge-danger text-white">Booking Cancelled</label>';
									}elseif($ride->status == 5){
										$status = '<label class="badge badge-danger text-white">Booking Cancelled By Me</label>';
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
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Cancel Reason</label>
								@if(isset($ride->cancel_reason) && !is_null($ride->cancel_reason))
									<p>{{$ride->cancel_reason}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<div class="row">
									<?php 
									$whr_att['ride_id'] = $ride->id;
									$booking_attachments = DB::table('driver_booking_attachments')->where($whr_att)->get();
									?>
									@if($booking_attachments->count() > 0)
										@foreach($booking_attachments as $car_photo)
											<div class="col-md-4">
												@php
												$meta_data = json_decode($car_photo->meta_data,TRUE);
												@endphp
												@if(isset($meta_data) && count($meta_data))
													@php
														$capture_latitude = $meta_data['capture_latitude'] ?? NULL;
														$capture_longitude = $meta_data['capture_longitude'] ?? NULL;
														$map_link = "https://www.google.com/maps/search/?api=1&query=$capture_latitude,$capture_longitude";
													@endphp
													<div class="attachment_info">
														<p><b>📅 Time&nbsp;:</b>&nbsp;{{Carbon\Carbon::parse($meta_data['capture_date_time'])->format('F d Y h:i A')}}</p>
														<p><b>📍 Location&nbsp;:</b>&nbsp;{{$meta_data['capture_latitude']}}, {{$meta_data['capture_longitude']}}</p>
														<a id="navigateBtn" href="{{$map_link}}" target="_blank" rel="noopener noreferrer">🌍 View on Google Maps</a>
													</div>
												@endif
												<img id="capturedImage" src="{{asset($car_photo->attachment)}}" alt="Captured photo">
											</div>
										@endforeach
									@else
										<div class="col-md-12">
											No Attachments Found
										</div>
									@endif
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking Start OTP</label>
								@if(isset($ride->ride_start_otp) && !is_null($ride->ride_start_otp))
									<p><?php echo $ride->ride_start_otp;?></p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Booking End OTP</label>
								@if(isset($ride->ride_end_otp) && !is_null($ride->ride_end_otp))
									<p><?php echo $ride->ride_end_otp;?></p>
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
								<label class="fw-bold text-capitalize mt-2">Driver Phone</label>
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
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Payment Details </h3>
							</div>
						</div>
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>S.No</th>
											<th>Payment Type</th>
											<th>Payment Method</th>
											<th>Payment Status</th>
											<th>Payment Reference</th>
											<th>Payment Amount</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											@if(isset($ride->ride_payments) && $ride->ride_payments->count() > 0)
												@foreach($ride->ride_payments as $ride_payments)
													<tr>
														<td>{{$loop->iteration}}</td>
														<td>
															@if($ride_payments->transaction_type == 1)
																Initial Payment
															@else
																Updated Weight Slap Payment
															@endif
														</td>
														<td>
															<label class="badge badge-success text-white">{{$ride_payments->payment_method}}</label>
														</td>
														<td>
															@if($ride_payments->payment_status == 1)
																<label class="badge badge-success text-white">Payment Success</label>
															@elseif($ride_payments->payment_status == 2)
																<label class="badge badge-warning text-white">Payment Pending</label>
															@elseif($ride_payments->payment_status == 3)
																<label class="badge badge-danger text-white">Payment Cancelled</label>
															@elseif($ride_payments->payment_status == 4)
																<label class="badge badge-danger text-white">Payment Failed</label>
															@else
																<p>NA</p>
															@endif
														</td>
														<td>
															<label class="badge badge-success text-white">{{$ride_payments->reference_id ?? 'NA'}}</label>
														</td>
														<td>
															{{$ride_payments->total_amount ?? 'NA'}}
														</td>
													</tr>
												@endforeach
											@endif
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection