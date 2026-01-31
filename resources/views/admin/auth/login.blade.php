@extends('layouts.admin.auth.app')
@section('content')
<div class="container container-login animated fadeIn">
	@if (count($errors) > 0)
     <div class="alert alert-danger alert-dismissable">
         <strong>Whoops!</strong> There were some problems with your input.
     </div>
   @endif
	<h3 class="text-center">Admin Login</h3>	 
	<div class="login-form">
		<form id="login-frm" action="{{ @route('admin.authenticate-login') }}" method="post">
			@csrf
			<div class="form-group">
				<label for="username" class="placeholder"><b>Email *</b></label>
				<input id="username" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" required>
            @error('email')
               <span class="invalid-feedback" role="alert">
                     <strong>{{ $message }}</strong>
               </span>
            @enderror
			</div>
			<div class="form-group">
				<label for="password" class="placeholder"><b>Password *</b></label>
				<a href="{{ @route('admin.forgot-password-email-page') }}" class="link float-right">Forget Password ?</a>
				<div class="position-relative">
					<input id="password" name="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
					<div class="show-password">
						<i class="flaticon-interface"></i>
					</div>
				</div>
            @error('password')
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
         email: {
            required: true,
            email:true,
         },
         password:{
            required:true,
         }
      },
      messages: {
         email: {
            required: 'Please enter the email address',
            email: 'Please enter the valid email address',
         },
         password:{
            required: 'Please enter the password',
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