@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Drivers</h4>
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
				<a href="{{  @route('admin.drivers-index-page') }}">Drivers</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Add Driver</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.store-drivers-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Add Driver</div>
							<a href="{{  @route('admin.drivers-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Name <span class="required-label">*</span></label>
									<input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" placeholder="Name" required data-msg-required="Please enter the name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Email <span class="required-label">*</span></label>
									<input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" placeholder="Email" required data-msg-required="Please enter the email">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Phone Number <span class="required-label">*</span></label>
									<input type="text" name="phone_number" class="form-control" id="phone_number" value="{{ old('phone_number') }}" placeholder="Phone Number" required data-msg-required="Please enter the phone number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Address <span class="required-label">*</span></label>
									<textarea name="address" class="form-control" id="address"  placeholder="Address" required data-msg-required="Please enter the address">{{ old('address') }}</textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									{{-- <input type="text" name="state" class="form-control" id="state" value="{{ old('state') }}" placeholder="State" required data-msg-required="Please enter the state"> --}}
									<select name="state" id="state" class="form-control selectbox" required data-msg-required="Please select the state">
										<option value="">Select State</option>
										@foreach($state_lists as $state)
											<option value="{{ $state->id }}" @if(old('state')==$state->id) selected @endif>{{ $state->state_name }}</option>
										@endforeach
									</select>
								</div>
							</div>
							@php
								$city_lists = \App\Models\CityMaster::where('state_id',old('state'))->get();
								$city_pin_lists = \App\Models\CityPinCode::where('city_id',old('city'))->get();
							@endphp
							<div class="col-md-6">
								<div class="form-group">
									<label>City <span class="required-label">*</span></label>
									{{-- <input type="text" name="city" class="form-control" id="city" value="{{ old('city') }}" placeholder="City" required data-msg-required="Please enter the city"> --}}
									<select name="city" id="city" class="form-control selectbox" required data-msg-required="Please select the city">
										<option value="">Select City</option>
										@foreach($city_lists as $city)
											<option value="{{ $city->id }}" @if(old('city')==$city->id) selected @endif>{{ $city->city_name }}</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Postal <span class="required-label">*</span></label>
									<input type="text" name="postal" class="form-control" id="postal" value="{{ old('postal') }}" placeholder="Postal" required data-msg-required="Please enter the postal">
									{{-- <select name="city_pin_id" id="city_pin_id" class="form-control selectbox" required data-msg-required="Please select the pin code">
										<option value="">Select Postal</option>
										@foreach($city_pin_lists as $pin)
											<option value="{{ $pin->id }}" @if(old('city_pin_id')==$pin->id) selected @endif>{{ $pin->pin_code }}</option>	
										@endforeach
									</select> --}}
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Profile Picture</label>
									<input type="file" name="profile_picture" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="profile_picture" placeholder="School Logo">
									<img id="blah" class="mt-3 d-none" width="90" height="90" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Password <span class="required-label">*</span></label>
									<input type="password" name="password" class="form-control" id="password" placeholder="Password" required data-msg-required="Please enter the password">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Confirm Password <span class="required-label">*</span></label>
									<input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password" required data-msg-required="Please enter the confirm password">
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
		rules: {
			password_confirmation:{
				equalTo:'#password',
			}
		},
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
	$(document).on('change','#state',function(){
		$.ajax({
			url  : '{{@route("driver.get-sign-up-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city').html(html);
			}
		});
	});
</script>
{{-- <script>
	$(document).on('change','#city',function(){
		$.ajax({
			url  : '{{@route("driver.get-sign-up-pin-code")}}',
			type : 'POST',
			data : { city_id : $(this).val() },
			success : function(html){
				$('#city_pin_id').html(html);
			}
		});
	});
</script> --}}
@endsection