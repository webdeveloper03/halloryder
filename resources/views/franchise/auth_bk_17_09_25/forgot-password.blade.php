@extends('layouts.franchise.auth.app')
@section('content')
<div class="container container-login animated fadeIn">
	@if (count($errors) > 0)
     <div class="alert alert-danger alert-dismissable">
         <strong>Whoops!</strong> There were some problems with your input.
     </div>
   @endif
	<h3 class="text-center">Update Password</h3>	 
	<div class="login-form">
		<form id="login-frm" action="{{ @route('franchise.update-forgot-password') }}" method="post">
			@csrf
			<input type="hidden" name="email" value="{{ $user->email }}">
			<div class="form-group">
				<label for="password" class="placeholder"><b>New Password *</b></label>
				<div class="position-relative">
					<input id="new_password" name="new_password" type="password" placeholder="New Password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
					<div class="show-password">
						<i class="flaticon-interface"></i>
					</div>
				</div>
            @error('new_password')
               <span class="invalid-feedback" role="alert">
                     <strong>{{ $message }}</strong>
               </span>
            @enderror
			</div>
            <div class="form-group">
				<label for="username" class="placeholder"><b>Confirm Password *</b></label>
                <div class="position-relative">
				<input id="confirm_password" name="confirm_password" type="password" class="form-control @error('confirm_password') is-invalid @enderror" autocomplete="confirm-password" placeholder="Confirm Password" required>
                <div class="show-password">
                    <i class="flaticon-interface"></i>
                </div>
                </div>
            @error('confirm_password')
               <span class="invalid-feedback" role="alert">
                     <strong>{{ $message }}</strong>
               </span>
            @enderror
			</div>
			<div class="form-group form-action-d-flex mb-3">
				<div class="custom-control custom-checkbox">
					<!--<input type="checkbox" class="custom-control-input" id="rememberme">-->
					<!--<label class="custom-control-label m-0" for="rememberme">Remember Me</label>-->
				</div>
				<button type="submit" id="login-btn" class="btn btn-primary col-md-5 float-right mt-3 mt-sm-0 fw-bold">Submit</button>
			</div>
		</form>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
   $('#login-frm').validate({
      rules: {
        confirm_password: {
            required: true,
            equalTo:'#new_password',
         },
         new_password:{
            required:true,
         }
      },
      messages: {
        new_password: {
            required: 'Please enter the new password',
         },
         confirm_password:{
            required: 'Please enter the confirm password',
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
         _form_data('login-frm', 'login-btn');
         form.submit();
      }
   });
</script>
@endsection