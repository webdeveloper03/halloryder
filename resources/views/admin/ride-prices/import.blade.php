@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Prices</h4>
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
				<a href="{{  @route('admin.ride-prices-index-page') }}">Ride Prices</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Import Ride Price</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.store-import-prices-page') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Import Ride Price</div>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-12">
								<div class="alert alert-warning">
									Please do not edit the Price Id field in the downloaded Excel file.
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Import Document <span class="required-label">*</span></label>
									<input type="file" name="document" class="form-control" id="document" required data-msg-required="Please select the document">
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
	$(document).on('change','#from_state_id',function(){
		$.ajax({
			url  : '{{@route("admin.ajax-get-ride-price-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#from_city_id').html(html);
				selectRefresh();
			}
		});
	});
</script>
<script>
	$(document).on('change','#to_state_id',function(){
		$.ajax({
			url  : '{{@route("admin.ajax-get-ride-price-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#to_city_id').html(html);
				selectRefresh();
			}
		});
	});
</script>
@endsection
