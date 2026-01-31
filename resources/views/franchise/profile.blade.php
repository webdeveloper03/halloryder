@extends('layouts.franchise.app')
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
							<form id="profile-frm" action="{{ @route('franchise.update-profile') }}" method="post" enctype="multipart/form-data">
								@csrf
							<div class="row mt-3">
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Name <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="name" placeholder="Name" value="{{ old('name', Auth::guard('franchise')->user()->name) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Email <span class="required-label">*</span></label>
										<input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email', Auth::guard('franchise')->user()->email) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Profile Picture</label>
										<input type="file" name="profile_picture" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])" class="form-control" id="profile_picture" value="{{ old('profile_picture') }}" placeholder="School Logo">
										
										@if(isset(Auth::guard('franchise')->user()->profile_picture) && !is_null(Auth::guard('franchise')->user()->profile_picture))
											<img id="blah" src="{{ URL::asset(Auth::guard('franchise')->user()->profile_picture) }}" class="mt-3" width="90" height="90" />
										@else
											<img id="blah" class="mt-3" width="90" height="90" />
										@endif
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account Name <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_name" placeholder="Account Name" value="{{ old('account_name', Auth::guard('franchise')->user()->account_name) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account Number <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_number" placeholder="Account Number" value="{{ old('account_number', Auth::guard('franchise')->user()->account_number) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account IFSC <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_ifsc" placeholder="Account IFSC" value="{{ old('account_ifsc', Auth::guard('franchise')->user()->account_ifsc) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account Bank <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_bank" placeholder="Account Bank" value="{{ old('account_bank', Auth::guard('franchise')->user()->account_bank) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account Branch <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_branch" placeholder="Account Branch" value="{{ old('account_branch', Auth::guard('franchise')->user()->account_branch) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Account UPI <span class="required-label">*</span></label>
										<input type="text" class="form-control" name="account_upi" placeholder="Account UPI" value="{{ old('account_upi', Auth::guard('franchise')->user()->account_upi) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default mb-0 mb-1">
										<label>Aadhaar Card</label>
										<input type="text" class="form-control" name="aadhar_number" placeholder="Aadhaar Card" value="{{ old('aadhar_number', Auth::guard('franchise')->user()->aadhar_number) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default mb-0 mb-1">
										<label>Pan Card</label>
										<input type="text" class="form-control" name="pan_card" placeholder="Pan Card" value="{{ old('pan_card', Auth::guard('franchise')->user()->pan_card) }}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Aadhaar Document</label>
										<input type="file" name="aadhaar_document" class="form-control" id="aadhaar_document" @if(is_null(Auth::guard('franchise')->user()->aadhaar_document)) required data-msg-required="Please select the aadhaar document" @endif placeholder="School Logo">
										@if(isset(Auth::guard('franchise')->user()->aadhaar_document) && !is_null(Auth::guard('franchise')->user()->aadhaar_document))
											<a href="{{ URL::asset(Auth::guard('franchise')->user()->aadhaar_document) }}" class="btn-sm mt-2 mb-2 btn btn-info" target="_blank">Aadhaar Document</a>
										@endif
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Pan Document</label>
										<input type="file" name="pan_document" class="form-control" id="pan_document" @if(is_null(Auth::guard('franchise')->user()->pan_document)) required data-msg-required="Please select the pan document" @endif placeholder="School Logo">
										@if(isset(Auth::guard('franchise')->user()->pan_document) && !is_null(Auth::guard('franchise')->user()->pan_document))
											<a href="{{ URL::asset(Auth::guard('franchise')->user()->pan_document) }}" class="btn-sm mt-2 mb-2 btn btn-info" target="_blank">Pan Document</a>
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
							<form action="{{ @route('franchise.update-password') }}" method="post" id="password-frm">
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
							@if(isset(Auth::guard('franchise')->user()->profile_picture) && !is_null(Auth::guard('franchise')->user()->profile_picture))
        						<img src="{{ URL::asset(Auth::guard('franchise')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
        					@else
        						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
        					@endif
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="user-profile text-center">
						<div class="name">{{ Auth::guard('franchise')->user()->name }}</div>
						<div class="job">{{ Auth::guard('franchise')->user()->email }}</div>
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
              url: "{{ @route('franchise.check-old-password') }}",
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