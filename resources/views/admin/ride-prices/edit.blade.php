@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Prices</h4>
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
				<a href="{{  @route('admin.ride-prices-index-page') }}">Ride Prices</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit Ride Price</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-ride-prices-page',['id'=>$ride_price->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Ride Price</div>
							<a href="{{  @route('admin.ride-prices-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Type <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="car_type_id" name="car_type_id" required data-msg-required="Please select the car type">
										<option value="">Select Vehicle Type</option>
										@if(isset($car_types) && $car_types->count() > 0)
											@foreach($car_types as $car_type)
												<option value="{{$car_type->id}}" @if($ride_price->car_type_id ==$car_type->id) selected @endif>{{$car_type->type_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<?php 
							$time_slots = Helper::getTimeSlots();
							?>
							<div class="col-md-6">
								<div class="form-group">
									<label>Time Slot <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="time_slot" name="time_slot" required data-msg-required="Please select the time slot">
										<option value="">Select Time Slot</option>
										@if(isset($time_slots) && count($time_slots) > 0)
											@foreach($time_slots as $time_slot_id => $time_slot)
												<option value="{{$time_slot_id}}" @if($ride_price->time_slot == $time_slot_id) selected @endif>{{$time_slot}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Strike Price <span class="required-label">*</span></label>
									<input type="number" name="strike_price" class="form-control" id="strike_price" value="{{ $ride_price->strike_price }}" placeholder="Strike Price" required data-msg-required="Please enter the strike price">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Sale Price <span class="required-label">*</span></label>
									<input type="number" name="sale_price" class="form-control" id="sale_price" value="{{ $ride_price->sale_price }}" placeholder="Sale Price" required data-msg-required="Please enter the sale price">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Cost Per Minute <small class="text-warning">&nbsp;Cost for extra time per minute</small>  <span class="required-label">*</span></label>
									<input type="number" name="cost_per_minute" class="form-control" id="cost_per_minute" value="{{ $ride_price->cost_per_minute }}" placeholder="Cost Per Minute" required data-msg-required="Please enter enter the cost per minute">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Driver Commission <span class="required-label">*</span></label>
									<input type="number" name="driver_commission" class="form-control" id="driver_commission" value="{{ $ride_price->driver_commission }}" placeholder="Driver Commission" required data-msg-required="Please enter the driver commission">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Franchise Commission <span class="required-label">*</span></label>
									<input type="number" name="franchise_commission" class="form-control" id="franchise_commission" value="{{ $ride_price->franchise_commission }}" placeholder="Franchise Commission" required data-msg-required="Please enter the franchise commission">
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
