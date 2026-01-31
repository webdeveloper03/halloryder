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
				<a href="{{  @route('admin.vehicle-types-index-page') }}">Vehicle Types</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit Vehicle Type</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-vehicle-types-page',['id'=>$car_type->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Vehicle Type</div>
							<a href="{{  @route('admin.vehicle-types-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Type Name <span class="required-label">*</span></label>
									<input type="text" name="type_name" class="form-control" id="type_name" value="{{ $car_type->type_name }}" placeholder="Type Name" required data-msg-required="Please enter the type name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Type Image</label>
									<input type="file" name="type_image" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="type_image">
									@if(isset($car_type->type_image) && !is_null($car_type->type_image))
										<img src="{{URL::asset($car_type->type_image)}}" id="blah" class="mt-3" width="90" height="90" />
									@else
										<img id="blah" class="mt-3 d-none" width="90" height="90" />
									@endif
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>Vehicle Type Description <span class="required-label">*</span></label>
									<textarea name="type_description" class="form-control" id="type_description"  placeholder="Vehicle Type Description" required data-msg-required="Please enter the car type description">{{ $car_type->type_description }}</textarea>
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
