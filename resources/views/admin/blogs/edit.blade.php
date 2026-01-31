@extends('layouts.admin.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('admin-assets/js/plugin/jquery-taginput/tagsinput.css') }}" />
@endsection
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Blogs</h4>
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
				<a href="{{  @route('admin.blogs-index-page') }}">Blogs</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Edit Blogs</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" action="{{ @route('admin.blogs-update',['blog_id' => $blog->id]) }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Edit Blogs</div>
							<a href="{{  @route('admin.blogs-index-page') }}" class="btn btn-primary btn-sm">Back <i class="fas fa-arrow-left ml-1"></i></a>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Blog Category <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="category_id" name="category_id">
										<option value="">Select</option>
										@if(isset($blog_categories) && $blog_categories->count() > 0)
											@foreach($blog_categories as $category_id)
												<option value="{{ $category_id->id }}" @if(isset($blog) && $blog->category_id == $category_id->id) selected @endif>{{ $category_id->category_name }}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Blog Title <span class="required-label">*</span></label>
									<input type="text" name="blog_title" class="form-control" id="blog_title" value="{{ old('blog_title',$blog->blog_title) }}" placeholder="Blog Title" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Featured Image <span class="required-label">*</span></label>
									<input type="file" id="blog_featured_image"  onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0]);$('#blah').removeClass('d-none');" name="blog_featured_image" class="form-control" value="{{ old('blog_featured_image') }}" @if(is_null($blog->blog_featured_image) || empty($blog->blog_featured_image)) required @endif>
									<label class="text-danger mt-3">Image Size - Width : 950px, Height : 425px</label>
									<div class="clearfix"></div>
                                    @if(isset($blog->blog_featured_image) && !is_null($blog->blog_featured_image))
                                        <img id="blah" class="mt-3" src="{{ $blog->blog_featured_image }}"  width="90" height="90" />
                                    @else
                                        <img id="blah" class="mt-3 d-none" width="90" height="90" />
                                    @endif
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>Blog Description <span class="required-label">*</span></label>
									<textarea placeholder="Blog Description" class="summernote" required id="blog_description" name="blog_description">{!! $blog->blog_description !!}</textarea>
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
<script src="{{URL::asset('admin-assets/js/plugin/summernote/summernote-bs4.min.js')}}"></script>
<script src="{{ URL::asset('admin-assets/js/plugin/jquery-taginput/tagsinput.js') }}"></script>
<script>
	  $(document).ready(function(){
		$('.summernote').summernote({
			toolbar: [
				
				['style', ['style']],
				['font', ['bold', 'underline', 'clear']],
				['fontname', ['fontname']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'video']],
				['view', ['fullscreen', 'codeview', 'help']],
				['popovers', ['lfm']],
			],
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300,
		});
  	});
</script>>
<script type="text/javascript">
	$('form').each(function () {
	    if ($(this).data('validator'))
	        $(this).data('validator').settings.ignore = ".note-editor *";
	});
	jQuery.validator.setDefaults({
	  ignore: ":hidden, [contenteditable='true']:not([name])"
	});
   $('#ecomm-form').validate({
   	ignore: [],  // ignore NOTHING
      rules: {
        category_id: {
            required: true,
        },
        blog_title: {
            required: true,
        },
        blog_description: {
            required: true,
        },
      },
      messages: {
        category_id: {
            required: 'Please select the category',
        },
        blog_title: {
            required: 'Please enter the blog tilte',
        },
        blog_featured_image: {
            required: 'Please select the blog featured image',
        },
        blog_description: {
            required: 'Please enter the blog description',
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
<script type="text/javascript">
	$(document).on('change', '#blog_tags', function(event) {

	   var $element = $(event.target);
	   var $container = $element.closest('.example');

	   if (!$element.data('tagsinput'))
		 return;

	   var val = $element.val();
	   if (val === null)
		 val = "null";
	   var items = $element.tagsinput('items');
	   console.log(items[items.length - 1]);

	   $('code', $('pre.val', $container)).html(($.isArray(val) ? JSON.stringify(val) : "\"" + val.replace('"', '\\"') + "\""));
	   $('code', $('pre.items', $container)).html(JSON.stringify($element.tagsinput('items')));
		}).trigger('change');
</script>
@endsection