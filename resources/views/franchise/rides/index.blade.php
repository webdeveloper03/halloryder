@extends('layouts.franchise.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Bookings</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('franchise.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				Bookings
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Bookings</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Bookings List</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Driver</th>
					                <th>Booking ID</th>
					                <th>Booking Date</th>
					                <th>Vehicle</th>
					                <th>Vehicle Type</th>
					                <th>Pick Location</th>
					                <th>Drop Location</th>
					                <th>Booking Status</th>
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
			url  : "{{ @route('franchise.get-active-bookings') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'driver_name', name: 'driver_name'},
            {data: 'ride_uid', name: 'ride_uid'},
            {data: 'ride_date', name: 'ride_date'},
            {data: 'car_name', name: 'car_name'},
            {data: 'car_type', name: 'car_type'},
            {data: 'pickup_location', name: 'pickup_location'},
            {data: 'drop_location', name: 'drop_location'},
            {data: 'ride_status', name: 'ride_status'},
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