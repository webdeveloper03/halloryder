@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Settings</h4>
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
				<a href="#">Update Settings</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-settings-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Update Settings</div>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Site Name <span class="required-label">*</span></label>
									<input type="text" name="site_name" class="form-control" id="site_name" @if(isset($setting) && !is_null($setting)) value="{{ $setting->site_name }}" @endif placeholder="Site Name" required data-msg-required="Please enter the site name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Site Info <span class="required-label">*</span></label>
									<textarea name="site_info" class="form-control" id="site_info" placeholder="Site Info" required data-msg-required="Please enter the site info">@if(isset($setting) && !is_null($setting)) {{ $setting->site_info }} @endif</textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Site Logo  @if(!isset($setting) || is_null($setting))<span class="required-label">*</span> @endif</label>
									<input type="file" name="site_logo" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="site_logo" @if(!isset($setting) || is_null($setting)) required data-msg-required="Please select the site logo" @endif>
									@if(isset($setting->site_logo) && !is_null($setting->site_logo))
                                    	<img id="blah" class="mt-3" src="{{URL::asset($setting->site_logo)}}" width="90" height="90" />
                                    @else
                                    	<img id="blah" class="mt-3 d-none" width="90" height="90" />
                                    @endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Email One<span class="required-label">*</span></label>
									<input type="email" name="email_one" class="form-control" id="email_one" @if(isset($setting) && !is_null($setting)) value="{{ $setting->email_one }}" @endif placeholder="Email One" required data-msg-required="Please enter the email">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Email Two</label>
									<input type="email" name="email_two" class="form-control" id="email_two" @if(isset($setting) && !is_null($setting)) value="{{ $setting->email_two }}" @endif placeholder="Email Two">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Phone Number <span class="required-label">*</span></label>
									<input type="text" name="phone_number" class="form-control" id="phone_number" @if(isset($setting) && !is_null($setting)) value="{{ $setting->phone_number }}" @endif  placeholder="Phone Number" required data-msg-required="Please enter the phone number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Phone Number Two</label>
									<input type="text" name="phone_number_two" class="form-control" id="phone_number_two" @if(isset($setting) && !is_null($setting)) value="{{ $setting->phone_number_two }}"  @endif placeholder="Phone Number Two">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Mobile <span class="required-label">*</span></label>
									<input type="text" name="mobile" class="form-control" id="mobile" @if(isset($setting) && !is_null($setting)) value="{{ $setting->mobile }}" @endif  placeholder="Mobile" required data-msg-required="Please enter the mobile number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Whatsapp Number <span class="required-label">*</span></label>
									<input type="text" name="whatsapp_number" class="form-control" id="whatsapp_number" @if(isset($setting) && !is_null($setting)) value="{{ $setting->whatsapp_number }}" @endif  placeholder="Whatsapp Number" required data-msg-required="Please enter the whatsapp number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Address <span class="required-label">*</span></label>
									<textarea name="address" class="form-control" id="address"  placeholder="Address" required data-msg-required="Please enter the address">@if(isset($setting) && !is_null($setting)) {{ $setting->address }} @endif</textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City <span class="required-label">*</span></label>
									<input type="text" name="city" class="form-control" id="city" @if(isset($setting) && !is_null($setting)) value="{{ $setting->city }}" @endif placeholder="City" required data-msg-required="Please enter the city">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									<input type="text" name="state" class="form-control" id="state" @if(isset($setting) && !is_null($setting)) value="{{ $setting->state }}" @endif placeholder="State" required data-msg-required="Please enter the state">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Pin Code <span class="required-label">*</span></label>
									<input type="text" name="pin_code" class="form-control" id="pin_code" @if(isset($setting) && !is_null($setting)) value="{{ $setting->pin_code }}" @endif placeholder="Pin Code" required data-msg-required="Please enter the pin code">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Facebook Link <span class="required-label">*</span></label>
									<input type="text" name="facebook_link" class="form-control" id="facebook_link" @if(isset($setting) && !is_null($setting)) value="{{ $setting->facebook_link }}" @endif placeholder="Facebook Link" required data-msg-required="Please enter the facebook link">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Twitter Link <span class="required-label">*</span></label>
									<input type="text" name="twitter_link" class="form-control" id="twitter_link" @if(isset($setting) && !is_null($setting)) value="{{ $setting->twitter_link }}" @endif placeholder="Twitter Link" required data-msg-required="Please enter the twitter link">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Instagram Link <span class="required-label">*</span></label>
									<input type="text" name="instagram_link" class="form-control" id="instagram_link" @if(isset($setting) && !is_null($setting)) value="{{ $setting->instagram_link }}" @endif placeholder="Instagram Link" required data-msg-required="Please enter the instagram link">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Youtube Link <span class="required-label">*</span></label>
									<input type="text" name="youtube_link" class="form-control" id="youtube_link" @if(isset($setting) && !is_null($setting)) value="{{ $setting->youtube_link }}" @endif placeholder="Youtube Link" required data-msg-required="Please enter the youtube link">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Linkedin Link <span class="required-label">*</span></label>
									<input type="text" name="linkedin_link" class="form-control" id="linkedin_link" @if(isset($setting) && !is_null($setting)) value="{{ $setting->linkedin_link }}" @endif placeholder="Linkedin Link" required data-msg-required="Please enter the linkedin link">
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
