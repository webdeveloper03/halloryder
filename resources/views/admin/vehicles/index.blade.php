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
				<a href="{{  @route('admin.vehicles-index-page') }}">Vehicles</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Vehicles Listing</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Vehicles Listing</h4>
						<a href="{{  @route('admin.create-vehicles-page') }}" class="btn btn-primary btn-sm">Add New</a>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Vehicle Name</th>
					                <th>Vehicle Image</th>
					                <th>Vehicle Type</th>
					                <th>Vehicle Fuel Type</th>
					                <th>Vehicle Model</th>
					                <th>Vehicle Capacity</th>
					                <th>Vehicle Reg Number</th>
					                <th>Created Date</th>
					                <th>Vehicle Status</th>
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
			url  : "{{ @route('admin.get-vehicles-page') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'car_name', name: 'car_name'},
            {data: 'car_thumbnail', name: 'car_thumbnail'},
            {data: 'car_type', name: 'car_type'},
            {data: 'car_fuel_type', name: 'car_fuel_type'},
            {data: 'car_model', name: 'car_model'},
            {data: 'car_capacity', name: 'car_capacity'},
            {data: 'car_reg_number', name: 'car_reg_number'},
            {data: 'created_at', name: 'created_at'},
            {data: 'car_status', name: 'car_status'},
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