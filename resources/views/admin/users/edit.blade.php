@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Users</h4>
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
				<a href="{{  @route('admin.users-index-page') }}">Users</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit User</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.update-users-page',['id'=>$user->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit User</div>
							<a href="{{  @route('admin.users-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Name <span class="required-label">*</span></label>
									<input type="text" name="name" class="form-control" id="name" value="{{ $user->name }}" placeholder="Name" required data-msg-required="Please enter the name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Email <span class="required-label">*</span></label>
									<input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}" placeholder="Email" required data-msg-required="Please enter the email">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Phone Number <span class="required-label">*</span></label>
									<input type="text" name="phone_number" class="form-control" id="phone_number" value="{{ $user->phone_number }}" placeholder="Phone Number" required data-msg-required="Please enter the phone number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Address <span class="required-label">*</span></label>
									<textarea name="address" class="form-control" id="address"  placeholder="Address" required data-msg-required="Please enter the address">{{ $user->address }}</textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									<select name="state" class="form-control selectbox" id="state" required data-msg-required="Please select the state">
										<option value="">Select State</option>
										@if(isset($states) && $states->count() > 0)
											@foreach($states as $state)
												<option value="{{$state->id}}" @if($user->state == $state->id) selected @endif>{{$state->state_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City <span class="required-label">*</span></label>
									<select name="city" class="form-control selectbox" id="city" required data-msg-required="Please select the city">
										<option value="">Select City</option>
										@if(isset($city_lists) && $city_lists->count() > 0)
											@foreach($city_lists as $city_list)
												<option value="{{$city_list->id}}" @if($user->city == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Profile Picture</label>
									<input type="file" name="profile_picture" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" class="form-control" id="profile_picture" placeholder="School Logo">
									@if(isset($user->profile_picture) && !is_null($user->profile_picture))
										<img src="{{URL::asset($user->profile_picture)}}" id="blah" class="mt-3" width="90" height="90" />	
									@else
										<img id="blah" class="mt-3 d-none" width="90" height="90" />
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Password</label>
									<input type="password" name="password" class="form-control" id="password" placeholder="Password">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Confirm Password</label>
									<input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password">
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
			url  : '{{@route("admin.users-get-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city').html(html);
			}
		});
	});
</script>
@endsection