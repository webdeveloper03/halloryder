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
				<a href="#">Edit Vehicle</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-vehicles-page',['id'=>$car->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Vehicle</div>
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
												<option value="{{$car_type->id}}" @if($car->car_type_id == $car_type->id) selected @endif>{{$car_type->type_name}}</option>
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
										<option value="1" @if($car->car_fuel_type == 1) selected @endif>Petrol</option>
										<option value="2" @if($car->car_fuel_type == 2) selected @endif>Diesel</option>
										<option value="3" @if($car->car_fuel_type == 3) selected @endif>CNG</option>
										<option value="4" @if($car->car_fuel_type == 4) selected @endif>Electric</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Name <span class="required-label">*</span></label>
									<input type="text" name="car_name" class="form-control" id="car_name" value="{{ $car->car_name }}" placeholder="Vehicle Name" required data-msg-required="Please enter the car name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Model <span class="required-label">*</span></label>
									<input type="text" name="car_model" class="form-control" id="car_model" value="{{ $car->car_model }}" placeholder="Vehicle Model" required data-msg-required="Please enter the car model">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Image <span class="required-label">*</span></label>
									<input type="file" name="car_thumbnail" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="car_thumbnail" @if(is_null($car->car_thumbnail)) required data-msg-required="Please select the car image" @endif>
									@if(isset($car->car_thumbnail) && !is_null($car->car_thumbnail))
										<img src="{{URL::asset($car->car_thumbnail)}}" id="blah" class="mt-3" width="90" height="90" />
									@else
										<img id="blah" class="mt-3 d-none" width="90" height="90" />
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Photos <span class="required-label">*</span></label>
									<input type="file" multiple name="car_photos[]" class="form-control" id="car_photos" @if(is_null($car->car_photos)) required data-msg-required="Please select the car photos" @endif>
									@if(isset($car->car_photos) && !is_null($car->car_photos))
										@foreach(json_decode($car->car_photos) as $car_photos)
											<img src="{{URL::asset($car_photos)}}" class="mt-3" width="90" height="90" />
										@endforeach
									@endif
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Capacity <span class="required-label">*</span></label>
									<input type="text" name="car_capacity" class="form-control" id="car_capacity" value="{{ $car->car_capacity }}" placeholder="Vehicle Capacity" required data-msg-required="Please enter the car capacity">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Reg Number <span class="required-label">*</span></label>
									<input type="text" name="car_reg_number" class="form-control" id="car_reg_number" value="{{ $car->car_reg_number }}" placeholder="Vehicle Reg Number" required data-msg-required="Please enter the car reg number">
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
