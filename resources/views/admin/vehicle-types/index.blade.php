@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Vehicles</h4>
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
				<a href="{{  @route('admin.vehicle-types-index-page') }}">Vehicle Types</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Vehicle Types Listing</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Vehicle Types Listing</h4>
						<a href="{{  @route('admin.create-vehicle-types-page') }}" class="btn btn-primary btn-sm">Add New</a>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Vehicle Type Name</th>
					                <th>Vehicle Type Image</th>
					                <th>Vehicle Type Description</th>
					                <th>Created Date</th>
					                <th>Vehicle Type Status</th>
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
        ajax: {
			url  : "{{ @route('admin.get-vehicle-types-page') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'type_name', name: 'type_name'},
            {data: 'type_image', name: 'type_image'},
            {data: 'type_description', name: 'type_description'},
            {data: 'created_at', name: 'created_at'},
            {data: 'type_status', name: 'type_status'},
            {
                data: 'action', 
                name: 'action', 
                orderable: true, 
                searchable: true
            },
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection