@extends('layouts.admin.app')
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
				<a href="#">Blogs Listing</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Blogs Listing</h4>
						<a href="{{  @route('admin.blogs-create-page') }}" class="btn btn-primary btn-sm">Add New</a>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div class="card">
							<div class="card-header">
								<div class="d-flex">
									<h4 class="card-title w-100">Filter By</h4>
								</div>
							</div>
							<div class="card-body">
								<div class="row justify-content-center">
									<div class="col-md-6">
										<div class="form-group">
											<label>Blog Category</label>
											<select id="category" class="form-control selectbox">
												<option value="">Select</option>
												@if(isset($blog_categories) && $blog_categories->count() > 0)
													@foreach($blog_categories as $blog_category)
														<option value="{{ $blog_category->id }}">{{ $blog_category->category_name }}</option>
													@endforeach
												@endif
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Status</label>
											<select id="status_filter" class="form-control selectbox">
												<option value="">Show All</option>
												<option value="active">Active</option>
												<option value="inactive">Decline</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Blog Image</th>
					                <th>Blog Title</th>
					                <th>Blog Category</th>
					                <th>Created Date</th>
					                <th>Blog Status</th>
					                <th>Action</th>
					            </tr>
					        </thead>
					        <tbody>
					        </tbody>
					    </table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
  $(function () {
    var table = $('.yajra-datatable').DataTable({
    	dom: 'Bfrtip',
    	buttons: [
            'copyHtml5',
            'excelHtml5',
            'pdfHtml5',
            'csvHtml5',
        ],
        processing: true,
        serverSide: true,
		'ajax': {
			type  : 'GET',
			url   : "{{ @route('admin.blogs-index-page') }}",
			'data' : function(data){
				var category_id = $('#category').val();
				var blog_status = $('#status_filter').val();
				data.category_id = category_id;
				data.blog_status = blog_status;
			},
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'blog_featured_image', name: 'blog_featured_image'},
            {data: 'blog_title', name: 'blog_title'},
            {data: 'blog_category_name', name: 'blog_category_name'},
            {data: 'created_at', name: 'created_at'},
            {data: 'blog_status', name: 'blog_status'},
            {
                data: 'action', 
                name: 'action', 
                orderable: true, 
                searchable: true
            },
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
	$(document).on('change', '#status_filter,#category', function(){
		table.draw();
	});
  });
</script>
@endsection