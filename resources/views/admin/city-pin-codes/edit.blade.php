@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Pin Codes</h4>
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
				<a href="{{  @route('admin.city-pin-codes-index-page') }}">Pin Code</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit Pin Code</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.city-pin-codes-update',['pin_code_id' => $city_pin_code->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Pin Code</div>
							<a href="{{  @route('admin.city-pin-codes-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									<select name="state_id" class="form-control selectbox" id="state_id" required data-msg-required="Please select the state">
										<option value="">Select State</option>
										@if(isset($state_lists) && $state_lists->count() > 0)
											@foreach($state_lists as $state)
												<option value="{{$state->id}}" @if($city_pin_code->state_id == $state->id) selected @endif>{{$state->state_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>City <span class="required-label">*</span></label>
									<select name="city_id" class="form-control selectbox" id="city_id" required data-msg-required="Please select the city">
										<option value="">Select City</option>
										@if(isset($city_lists) && $city_lists->count() > 0)
											@foreach($city_lists as $city_list)
												<option value="{{$city_list->id}}" @if($city_pin_code->city_id == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Pin Code <span class="required-label">*</span></label>
									<input type="text" name="pin_code" class="form-control" id="pin_code" value="{{ $city_pin_code->pin_code }}" placeholder="Pin Code" data-msg-required="Please enter pin code" required>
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
        weight_from: {
            required: true,
        },
        weight_to: {
            required: true,
        }
      },
      messages: {
        weight_from: {
            required: 'Please enter the weight from',
        },
		weight_to : {
			required : 'Please enter the weight to'
		},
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
	$(document).on('change','#state_id',function(){
		$.ajax({
			url  : '{{@route("admin.get-city-pin-codes-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city_id').html(html);
			}
		});
	});
</script>
@endsection