@extends('layouts.driver.app')
@section('css')
<style>
	.attachment_info {
      margin-top: 20px;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #f9f9f9;
      text-align: left;
      word-wrap: break-word;
    }
    /* .error {
      background-color: #ffebe8;
      border-color: #ffb3a7;
      color: #d8000c;
    } */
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
		<h4 class="page-title">Active Rides</h4>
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
				<a href="{{ @route('driver.active-rides-page') }}">Active Rides</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Start Trip</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('driver.update-active-ride',['id'=>$ride->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<input type="hidden" id="pickup_lat" name="pickup_lat" value="{{$ride->pickup_lat}}" />
				<input type="hidden" id="pickup_lan" name="pickup_lan" value="{{$ride->pickup_lat}}" />
				<input type="hidden" name="capture_latitude" id="capture_latitude">
				<input type="hidden" name="capture_longitude" id="capture_longitude">
				<input type="hidden" name="capture_user_agent" id="capture_user_agent">
				<input type="hidden" name="capture_date_time" id="capture_date_time">
				<input type="hidden" id="ride_status" name="ride_status" value="2" />
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Start Trip</div>
							<a href="javascript:void(0);" class="btn btn-danger btn-sm mr-2" data-toggle="modal" data-target="#cancel_booking_modal">Cancel Ride </a>
							<a href="{{ @route('driver.active-rides-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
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
							@if(isset($ride_details[0]->vendor_details) && !is_null($ride_details[0]->vendor_details))
								<div class="col-md-12">
									<div class="form-group form-group-default">
										<h3>Vendor Details</h3>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group form-group-default">
										<label class="fw-bold text-capitalize mt-2">Vendor Profile</label>
										@if(isset($ride_details[0]->vendor_details->profile_picture) && !is_null($ride_details[0]->vendor_details->profile_picture))
											<img src="{{URL::asset($ride_details[0]->vendor_details->profile_picture)}}" width="90" height="90" class="img-fluid" />
										@else
											<p>NA</p>
										@endif
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group form-group-default">
										<label class="fw-bold text-capitalize mt-2">Vendor Name</label>
										@if(isset($ride_details[0]->vendor_details->name) && !is_null($ride_details[0]->vendor_details->name))
											<p>{{$ride_details[0]->vendor_details->name}}</p>
										@else
											<p>NA</p>
										@endif
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group form-group-default">
										<label class="fw-bold text-capitalize mt-2">Vendor Phone Number</label>
										@if(isset($ride_details[0]->vendor_details->phone_number) && !is_null($ride_details[0]->vendor_details->phone_number))
											<p>{{$ride_details[0]->vendor_details->phone_number}}</p>
										@else
											<p>NA</p>
										@endif
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group form-group-default">
										<label class="fw-bold text-capitalize mt-2">Vendor Email</label>
										@if(isset($ride_details[0]->vendor_details->email) && !is_null($ride_details[0]->vendor_details->email))
											<p>{{$ride_details[0]->vendor_details->email}}</p>
										@else
											<p>NA</p>
										@endif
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
							<div class="col-md-4">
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
							<div class="col-md-4">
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
							<div class="col-md-4">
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
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Ride Attachments </h3>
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
												<div class="col-md-6">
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
							{{-- <div class="col-md-12">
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
												<th>Action</th>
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
															<td>
																@if($ride_payments->payment_status != 1 && $ride_payments->payment_type !=3)
																	<a href="javascript:void(0);" data-payment_id="{{$ride_payments->id}}" class="btn btn-success edit_payment"><i class="fa fa-edit"></i></a>
																@else
																	@if($ride_payments->payment_type !=3)
																	<label class="badge badge-success text-white">Payment Collected</label>
																	@else
																		<label class="badge badge-success text-white">Wallet Payment</label>
																	@endif
																@endif
															</td>
														</tr>
													@endforeach
												@endif
											</tr>
										</tbody>
									</table>
								</div>
							</div> --}}
							<div class="col-md-12">
								<div class="form-group form-group-default">
									<h3>Update Ride Details</h3>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Ride Attachments</label>
									<input type="file" multiple class="form-control" id="booking_attachment" name="booking_attachment" accept="image/*" capture="user" required data-msg-required="Please select the booking attachments" />
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Ride Start OTP</label>
									<input type="text" class="form-control" id="ride_start_otp" name="ride_start_otp" value="{{old('ride_start_otp')}}" required data-msg-required="Please enter the ride start OTP" placeholder="Ride Start OTP" />
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Ride Start Time</label>
									<input type="text" class="form-control timepicker" id="ride_start_time" name="ride_start_time" value="{{old('ride_start_time')}}" required placeholder="Ride Start Time" />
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
<!-- The Modal -->
  <div class="modal fade" id="myModal">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Update Payment</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- Modal body -->
        <div class="modal-body payment-modal-body"> </div>
      </div>
    </div>
  </div>
<!-- The Modal -->
  <div class="modal fade" id="weight_slap_modal">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Update Weight Slap</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- Modal body -->
        <div class="modal-body slap_modal"> </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="cancel_booking_modal">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Cancel Ride</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- Modal body -->
        <div class="modal-body"> 
			<form action="{{@route('driver.cancel-bookings-page',['id'=>$ride->id])}}" id="cancel-form" method="POST">
			@csrf
			<div class="form-group">
				<label class="control-label">Cancel Status</label>
				<select class="form-control selectbox" id="cancel_ride_ride_status" required data-msg-required="Please select the status" name="ride_status">
					<option value="">Select</option>
					<option value="4">Cancelled By User</option>
					<option value="5">Cancel By Me</option>
				</select>
			</div>
			<div class="form-group">
				<label class="control-label">Cancel Reason</label>
				<textarea class="form-control" placeholder="Cancel Reason" id="ride_cancel_reason" required data-msg-required="Please enter the cancel reason" name="cancel_reason"></textarea>
			</div>
			<div class="form-group">
				<div class="text-center">
					<button class="btn btn-success" id="cancel-form-btn">Submit</button>
				</div>
			</div>
		</form>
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
<script type="text/javascript">
   $('#cancel-form').validate({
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
		_form_data('cancel-form', 'cancel-form-btn');
		form.submit();
		}
   });
</script>
<script>
	$('.timepicker').datetimepicker({
		format: 'h:mm A', 
	});
</script>
<script>
	$(document).on('change','#ride_status',function(){
		if($(this).val() == 2){
			$('#ride_start_otp').attr('required',true);
			$('#ride_start_time').attr('required',true);
			$('#ride_end_otp').attr('required',false);
			$('#ride_end_time').attr('required',false);
			getCurrentLocation('pickup');
		}else if($(this).val() == 3){
			$('#ride_start_otp').attr('required',false);
			$('#ride_end_otp').attr('required',true);
			$('#ride_start_time').attr('required',false);
			$('#ride_end_time').attr('required',true);
			getCurrentLocation('drop');
		}else{
			$('#ride_start_otp').attr('required',false);
			$('#ride_end_otp').attr('required',false);
			$('#ride_end_time').attr('required',false);
			$('#ride_start_time').attr('required',false);
		}
	});
</script>
<script>
	function getCurrentLocation(type) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
				if(type == 'pickup'){
					$('#pickup_lat').val(position.coords.latitude);
					$('#pickup_lan').val(position.coords.longitude);
				}
				if(type == 'drop'){
					$('#drop_lat').val(position.coords.latitude);
					$('#drop_lan').val(position.coords.longitude);
				}
				if(type == 'capture'){
					$('#capture_latitude').val(position.coords.latitude);
					$('#capture_longitude').val(position.coords.longitude);
				}
            }, function() {
                alert("Geolocation failed. Allow location permission.");
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
<script>
	$(document).on('change','#payment_status',function(){
		if($(this).val() == 1){
			$('.payment_mode').removeClass('d-none');
		}else{
			$('.payment_mode').addClass('d-none');
		}
	});
</script>
<script>
	$(document).on('change','#payment_mode',function(){
		if($(this).val() == 1){
			$('.online_payment_mode').removeClass('d-none');
			$('#reference_id').attr('required',true);
		}else{
			$('.online_payment_mode').addClass('d-none');
			$('#reference_id').attr('required',false);
		}
	});
</script>
<script>
	$(document).on('click','.edit_payment',function(){
		$.ajax({
			url  : '{{@route("driver.active-rides-get-payment-page")}}',
			type : 'POST',
			data : { payment_id : $(this).attr('data-payment_id') },
			success:function(payment_form){
				$('.payment-modal-body').html(payment_form);
				$('#myModal').modal({
					backdrop:'static',
					keyboard: false,
					show :true,
				});
			}
		});
	});
</script>
<script>
	function fetchLocationData(){
        const dateTime = new Date().toISOString();
		getCurrentLocation('pickup');
		getCurrentLocation('capture');
		$('#capture_user_agent').val(navigator.userAgent);
		$('#capture_date_time').val(dateTime);
	}
	fetchLocationData();
</script>
@endsection