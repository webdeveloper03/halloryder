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
				<a href="{{  @route('admin.states-index-page') }}">States</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit State</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-states-page',['id'=>$state->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit State</div>
							<a href="{{  @route('admin.states-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>State Name <span class="required-label">*</span></label>
									<input type="text" name="state_name" class="form-control" id="state_name" value="{{ $state->state_name }}" placeholder="State Name" required data-msg-required="Please enter the state name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State Latitude <span class="required-label">*</span></label>
									<input type="text" name="state_lat" class="form-control" id="state_lat" value="{{ $state->state_lat }}" placeholder="State Latitude" required data-msg-required="Please enter the google state lattitude">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State Longitude <span class="required-label">*</span></label>
									<input type="text" name="state_lang" class="form-control" id="state_lang" value="{{ $state->state_lang }}" placeholder="State Longitude" required data-msg-required="Please enter the google state longitude">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State Google Place ID <span class="required-label">*</span></label>
									<input type="text" name="state_place_id" class="form-control" id="state_place_id" value="{{ $state->state_place_id }}" placeholder="State Google Place ID" required data-msg-required="Please enter the google place id">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State Google ID</label>
									<input type="text" name="state_google_id" class="form-control" id="state_google_id" value="{{ $state->state_google_id }}" placeholder="State Google ID">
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
