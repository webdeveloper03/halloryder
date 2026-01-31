@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Driver Payouts</h4>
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
				<a href="{{  @route('admin.driver-payouts-index-page') }}">Driver Payouts</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Driver Paid Payouts</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Driver Paid Payouts</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Driver</th>
					                <th>Payout Amount</th>
					                <th>Booking ID</th>
					                <th>Payment Method</th>
					                <th>Payment Reference</th>
					                <th>Paid Date</th>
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
        ajax: "{{ @route('admin.get-driver-paid-payouts-page') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'driver_name', name: 'driver_name'},
            {data: 'payout_amount', name: 'payout_amount'},
            {data: 'ride_id', name: 'ride_id'},
            {data: 'payment_method', name: 'payment_method'},
            {data: 'payment_reference', name: 'payment_reference'},
            {data: 'payment_date', name: 'payment_date'},
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection