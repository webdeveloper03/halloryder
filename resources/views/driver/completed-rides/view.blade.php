@extends('layouts.driver.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Completed Rides</h4>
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
				<a href="{{ @route('driver.completed-rides-page') }}">Completed Rides</a>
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
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<div class="card-title w-100">View Ride</div>
						<a href="{{ @route('driver.completed-rides-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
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
						<div class="col-md-12">
							<div class="form-group form-group-default">
								<h3>Pickup Location</h3>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Location</label>
								@if(isset($ride_details[0]->booking_details->pickup_location) && !is_null($ride_details[0]->booking_details->pickup_location))
									<p class="mt-2">{{$ride_details[0]->booking_details->pickup_location}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Pickup Time</label>
								@if(isset($ride_details[0]->booking_details->pickup_time) && !is_null($ride_details[0]->booking_details->pickup_time))
									<p class="mt-2">{{$ride_details[0]->booking_details->pickup_time}}</p>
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
									<p class="mt-2">{{$ride_details[0]->booking_details->drop_location}}</p>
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
								<label class="fw-bold text-capitalize mt-2">Ride Actual Time</label>
								@if(isset($ride->start_time) && !is_null($ride->start_time))
									<p>{{date('h:i A',strtotime($ride->start_time))}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride Start Time</label>
								@if(isset($ride->start_time) && !is_null($ride->start_time))
									<p>{{date('h:i A',strtotime($ride->start_time))}}</p>
								@else
									<p>NA</p>
								@endif
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-default">
								<label class="fw-bold text-capitalize mt-2">Ride End Time</label>
								@if(isset($ride->end_time) && !is_null($ride->end_time))
									<p>{{date('h:i A',strtotime($ride->end_time))}}</p>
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
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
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
@endsection