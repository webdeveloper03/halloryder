@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Admins</h4>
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
			<form id="ecomm-form" action="{{ @route('admin.store-admins-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Add Driver</div>
							<a href="{{  @route('admin.admins-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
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
@endsection