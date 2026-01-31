@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Franchise Prices</h4>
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
				<a href="{{  @route('admin.franchise-prices-index-page') }}">Franchise Prices</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Create Franchise Price</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.store-franchise-prices-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Create Franchise Price</div>
							<a href="{{  @route('admin.franchise-prices-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>State <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="state_id" name="state_id" required data-msg-required="Please select the state">
										<option value="">Select Vehicle Type</option>
										@if(isset($state_lists) && $state_lists->count() > 0)
											@foreach($state_lists as $state_list)
												<option value="{{$state_list->id}}" @if(old('state_id') == $state_list->id) selected @endif>{{$state_list->state_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							@php
								$city_lists = DB::table('cities')->where('state_id', old('state_id'))->get();
								$city_pin_codes = DB::table('city_pin_codes')->where('city_id', old('city_id'))->where('state_id', old('state_id'))->get();
							@endphp
							<div class="col-md-6">
								<div class="form-group">
									<label>City <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="city_id" name="city_id" required data-msg-required="Please select the city">
										<option value="">Select City</option>
										@if(isset($city_lists) && $city_lists->count() > 0)
											@foreach($city_lists as $city_list)
												<option value="{{$city_list->id}}" @if(old('city_id') == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Pin Code <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="pin_code_id" name="pin_code_id" required data-msg-required="Please select the pin code">
										<option value="">Select Pin Code</option>
										@if(isset($city_pin_codes) && $city_pin_codes->count() > 0)
											@foreach($city_pin_codes as $city_pin_code)
												<option value="{{$city_pin_code->id}}" @if(old('pin_code_id') == $city_pin_code->id) selected @endif>{{$city_pin_code->pin_code}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Franchise Cost <span class="required-label">*</span></label>
									<input type="number" name="franchise_cost" class="form-control" id="franchise_cost" value="{{ old('franchise_cost') }}" placeholder="Franchise Cost" required data-msg-required="Please enter the franchise cost">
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
<script>
	$(document).on('change','#state_id',function(){
		$.ajax({
			url  : '{{@route("admin.get-franchise-city-lists")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city_id').html(html);
			}
		});
	});
</script>
<script>
	$(document).on('change','#city_id',function(){
		$.ajax({
			url  : '{{@route("admin.get-franchise-city-pin-codes")}}',
			type : 'POST',
			data : { state_id : $('#state_id').val(), city_id : $('#city_id').val() },
			success : function(html){
				$('#pin_code_id').html(html);
			}
		});
	});
</script>
@endsection
