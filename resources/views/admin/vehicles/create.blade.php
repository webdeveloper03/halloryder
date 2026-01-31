@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Vehicles</h4>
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
				<a href="{{  @route('admin.vehicles-index-page') }}">Vehicles</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Create Vehicle</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.store-vehicles-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Create Vehicle</div>
							<a href="{{  @route('admin.vehicles-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Type <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="car_type_id" name="car_type_id" required data-msg-required="Please select the car type">
										<option value="">Select State</option>
										@if(isset($car_types) && $car_types->count() > 0)
											@foreach($car_types as $car_type)
												<option value="{{$car_type->id}}">{{$car_type->type_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Fuel Type <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="car_fuel_type" name="car_fuel_type" required data-msg-required="Please select the car fuel type">
										<option value="">Select State</option>
										<option value="1">Petrol</option>
										<option value="2">Diesel</option>
										<option value="3">CNG</option>
										<option value="4">Electric</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Name <span class="required-label">*</span></label>
									<input type="text" name="car_name" class="form-control" id="car_name" value="{{ old('car_name') }}" placeholder="Vehicle Name" required data-msg-required="Please enter the car name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Model <span class="required-label">*</span></label>
									<input type="text" name="car_model" class="form-control" id="car_model" value="{{ old('car_model') }}" placeholder="Vehicle Model" required data-msg-required="Please enter the car model">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Image <span class="required-label">*</span></label>
									<input type="file" name="car_thumbnail" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="car_thumbnail" required data-msg-required="Please select the car image">
									<img id="blah" class="mt-3 d-none" width="90" height="90" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Photos <span class="required-label">*</span></label>
									<input type="file" multiple name="car_photos[]" class="form-control" id="car_photos" required data-msg-required="Please select the car photos">
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Capacity <span class="required-label">*</span></label>
									<input type="text" name="car_capacity" class="form-control" id="car_capacity" value="{{ old('car_capacity') }}" placeholder="Vehicle Capacity" required data-msg-required="Please enter the car capacity">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Reg Number <span class="required-label">*</span></label>
									<input type="text" name="car_reg_number" class="form-control" id="car_reg_number" value="{{ old('car_reg_number') }}" placeholder="Vehicle Reg Number" required data-msg-required="Please enter the car reg number">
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
