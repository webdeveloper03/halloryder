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
				<a href="#">Ride Prices Listing</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Ride Prices Listing</h4>
						<a href="{{  @route('admin.create-ride-prices-page') }}" class="btn btn-primary btn-sm">Add New</a>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Price Id</th>
					                <th>Car Type</th>
					                <th>Ride Type</th>
					                <th>Ride Duration</th>
					                <th>From City</th>
					                <th>To City</th>
					                <th>Strike Price</th>
					                <th>Sale Price</th>
					                <th>Created Date</th>
					                <th>Price Status</th>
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
			url  : "{{ @route('admin.get-ride-prices-page') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'id', name: 'id', className:'d-none'},
            {data: 'car_type', name: 'car_type'},
            {data: 'ride_type', name: 'ride_type'},
            {data: 'ride_duration', name: 'ride_duration'},
            {data: 'from_city', name: 'from_city'},
            {data: 'to_city', name: 'to_city'},
            {data: 'strike_price', name: 'strike_price'},
            {data: 'sale_price', name: 'sale_price'},
            {data: 'created_at', name: 'created_at'},
            {data: 'price_status', name: 'price_status'},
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