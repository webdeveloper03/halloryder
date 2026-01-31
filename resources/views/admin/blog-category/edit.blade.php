@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Blog Categorys</h4>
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
				<a href="{{  @route('admin.blog-category-index-page') }}">Blog Category</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit Blog Category</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.blog-category-update',['category_id' => $blog_category->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Blog Category</div>
							<a href="{{  @route('admin.blog-category-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Category Name <span class="required-label">*</span></label>
									<input type="text" name="category_name" class="form-control" id="category_name" value="{{ $blog_category->category_name }}" placeholder="Category Name" required>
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
        category_name: {
            required: true,
        }
      },
      messages: {
        category_name: {
            required: 'Please enter the category name',
        },
		meta_title : {
			required : 'Please enter the meta title'
		},
		meta_description : {
			required : 'Please enter the meta description'
		},
		meta_keywords : {
			required : 'Please enter the meta keywords'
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