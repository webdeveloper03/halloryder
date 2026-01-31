@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<h4 class="page-title">User Profile</h4>
	<div class="row">
		<div class="col-md-8">
			<div class="card card-with-nav">
				<div class="card-header">
					<div class="row row-nav-line">
						<ul class="nav nav-tabs nav-line nav-color-secondary" role="tablist">
							<li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#profile" role="tab" id="profile-tab"aria-selected="false">Profile</a> </li>
							<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#settings" role="tab" aria-selected="false">Update Password</a> </li>
						</ul>
					</div>
				</div>
				<div class="tab-content">
					<div class="tab-pane active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
						<div class="card-body">
						@if (count($errors) > 0)
						     <div class="alert alert-danger alert-dismissable">
						         <strong>Whoops!</strong> There were some problems with your input.<br><br>
						         <ul>
						         @foreach ($errors->all() as $error)
						             <li>{{ $error }}</li>
						         @endforeach
						         </ul>
						     </div>
						 @endif
							<form id="profile-frm" action="{{ @route('admin.update-profile') }}" method="post" enctype="multipart/form-data">
								@csrf
							<div class="row mt-3">
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Name <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="name" placeholder="Name" value="{{ old('name', Auth::guard('admin')->user()->name) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Email <span class="required-label">*</span></label>
										<input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email', Auth::guard('admin')->user()->email) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Profile Picture</label>
										<input type="file" name="profile_picture" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])" class="form-control" id="profile_picture" value="{{ old('profile_picture') }}" placeholder="School Logo">
										
										@if(isset(Auth::guard('admin')->user()->profile_picture) && !is_null(Auth::guard('admin')->user()->profile_picture))
											<img id="blah" src="{{ URL::asset(Auth::guard('admin')->user()->profile_picture) }}" class="mt-3" width="90" height="90" />
										@else
											<img id="blah" class="mt-3" width="90" height="90" />
										@endif
									</div>
								</div>
							</div>
							<div class="text-right mt-3 mb-3">
								<button class="btn btn-success" type="submit" id="profile-btn">Save</button>
								<!-- <button class="btn btn-danger">Reset</button> -->
							</div>
							</form>
						</div>
					</div>
					<div class="tab-pane" id="settings" role="tabpanel" aria-labelledby="settings-tab">
						<div class="card-body">
							<form action="{{ @route('admin.update-password') }}" method="post" id="password-frm">
								@csrf
								<div class="row mt-3">
									<div class="col-md-6">
										<div class="form-group form-group-default">
											<label>Current Password <span class="required-label">*</span></label>
											<input type="password" class="form-control" name="currentpassword" placeholder="Current Password">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group form-group-default">
											<label>New Password <span class="required-label">*</span></label>
											<input type="password" class="form-control" id="new_password" name="newpassword" placeholder="New Password">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group form-group-default">
											<label>Confirm Password <span class="required-label">*</span></label>
											<input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password">
										</div>
									</div>
								</div>
								<div class="text-right mt-3 mb-3">
									<button class="btn btn-success" id="update-password">Save</button>
									<!-- <button class="btn btn-danger">Reset</button> -->
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card card-profile card-secondary">
				<div class="card-header" style="background-image: url('<?php echo URL::asset("admin-assets/img/blogpost.jpg") ?>')">
					<div class="profile-picture">
						<div class="avatar avatar-xl">
							@if(isset(Auth::guard('admin')->user()->profile_picture) && !is_null(Auth::guard('admin')->user()->profile_picture))
        						<img src="{{ URL::asset(Auth::guard('admin')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
        					@else
        						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
        					@endif
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="user-profile text-center">
						<div class="name">{{ Auth::guard('admin')->user()->name }}</div>
						<div class="job">{{ Auth::guard('admin')->user()->email }}</div>
						<div class="social-media d-none">
							<a class="btn btn-info btn-twitter btn-sm btn-link" href="#"> 
								<span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
							</a>
							<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
								<span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span> 
							</a>
							<a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#"> 
								<span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span> 
							</a>
							<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#"> 
								<span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span> 
							</a>
						</div>
						<div class="view-profile d-none">
							<a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
						</div>
					</div>
				</div>
				<div class="card-footer d-none">
					<div class="row user-stats text-center">
						<div class="col">
							<div class="number">125</div>
							<div class="title">Post</div>
						</div>
						<div class="col">
							<div class="number">25K</div>
							<div class="title">Followers</div>
						</div>
						<div class="col">
							<div class="number">134</div>
							<div class="title">Following</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
   $('#profile-frm').validate({
      rules: {
         email: {
            required: true,
            email:true,
         },
         name:{
            required:true,
         }
      },
      messages: {
         email: {
            required: 'Please enter the email address',
            email: 'Please enter the valid email address',
         },
         name:{
            required: 'Please enter the name',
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
         _form_data('profile-frm', 'profile-btn');
         form.submit();
      }
   });
   
   $('#password-frm').validate({
      rules: {
         currentpassword: {
            required: true,
            remote: {
              url: "{{ @route('admin.check-old-password') }}",
              type: "post"
           }
         },
         newpassword:{
            required:true,
         },
         confirmpassword:{
            required:true,
            equalTo:"#new_password",
         }
      },
      messages: {
         currentpassword: {
            required: 'Please enter the current password',
            remote: "Please enter the correct password"
         },
         newpassword:{
            required:'Please enter the new password',
         },
         confirmpassword:{
            required:'Please enter the confirm password',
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
         _form_data('password-frm', 'update-password');
         form.submit();
      }
   });
</script>
@endsection