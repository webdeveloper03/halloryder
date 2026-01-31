@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Masters</h4>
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
				<a href="{{  @route('admin.cities-index-page') }}">City</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit City</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-cities-page',['id'=>$city->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit City</div>
							<a href="{{  @route('admin.cities-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="state_id" name="state_id" required data-msg-required="Please select the state">
										<option value="">Select State</option>
										@if(isset($states) && $states->count() > 0)
											@foreach($states as $state)
												<option value="{{$state->id}}" @if($city->state_id == $state->id) selected @endif>{{$state->state_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City Name <span class="required-label">*</span></label>
									<input type="text" name="city_name" class="form-control" id="city_name" value="{{ $city->city_name }}" placeholder="City Name" required data-msg-required="Please enter the state name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City Latitude <span class="required-label">*</span></label>
									<input type="text" name="city_lat" class="form-control" id="city_lat" value="{{ $city->city_lat }}" placeholder="City Latitude" required data-msg-required="Please enter the google state lattitude">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City Longitude <span class="required-label">*</span></label>
									<input type="text" name="city_lang" class="form-control" id="city_lang" value="{{ $city->city_lang }}" placeholder="City Longitude" required data-msg-required="Please enter the google state longitude">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City Google Place ID <span class="required-label">*</span></label>
									<input type="text" name="city_place_id" class="form-control" id="city_place_id" value="{{ $city->city_place_id }}" placeholder="City Google Place ID" required data-msg-required="Please enter the google place id">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City Google ID</label>
									<input type="text" name="city_google_id" class="form-control" id="city_google_id" value="{{ $city->city_google_id }}" placeholder="City Google ID">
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
