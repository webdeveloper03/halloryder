@extends('layouts.franchise.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Dashboard</h4>
	</div>
	<div class="row justify-content-center">
		<div class="col-sm-6 col-md-4">
			<div class="card card-stats card-round">
				<div class="card-body">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-primary bubble-shadow-small">
								<i class="fas fa-taxi"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Total Rides</p>
								@if(isset($total_rides))
									<h4 class="card-title">{{$total_rides}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-4">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-success bubble-shadow-small">
								<i class="fas fa-taxi"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Completed Rides</p>
								@if(isset($completed_rides))
									<h4 class="card-title">{{$completed_rides}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-4">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-info bubble-shadow-small">
								<i class="fas fa-taxi"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Active Rides</p>
								@if(isset($active_rides))
									<h4 class="card-title">{{$active_rides}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row justify-content-center">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Franchise Fees</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable2 w-100">
							<thead>
								<tr>
									<th>No</th>
									<th>Paid Amount</th>
									<th>Payment Type</th>
									<th>Reference Id</th>
									<th>Payment Status</th>
									<th>Paid At</th>
								</tr>
							</thead>
							<tbody>
								@if(!isset(Auth::guard('franchise')->user()->franchise_payment))
									<tr>
										<td colspan="6" class="text-center">No data available in table</td>
									</tr>
								@endif
								@if(isset(Auth::guard('franchise')->user()->franchise_payment) && !empty(Auth::guard('franchise')->user()->franchise_payment))	
									<tr>
										<td>1</td>
										<td>{{Auth::guard('franchise')->user()->franchise_payment->total_amount}}</td>
										<td>{{Auth::guard('franchise')->user()->franchise_payment->payment_method}}</td>
										<td>{{Auth::guard('franchise')->user()->franchise_payment->reference_id}}</td>
										<td>
											@if(Auth::guard('franchise')->user()->franchise_payment->payment_status == 1)
												<span class="badge badge-success">Success</span>
											@elseif(Auth::guard('franchise')->user()->franchise_payment->payment_status == 2)
												<span class="badge badge-warning">Pending</span>
											@elseif(Auth::guard('franchise')->user()->franchise_payment->payment_status == 3)
												<span class="badge badge-danger">Cancelled</span>
											@elseif(Auth::guard('franchise')->user()->franchise_payment->payment_status == 4)
												<span class="badge badge-danger">Failed</span>
											@else
												<span class="badge badge-info">NA</span>
											@endif  
										</td>
										<td>
											{{Auth::guard('franchise')->user()->franchise_payment->created_at->format('d-m-Y')}}
										</td>
									</tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Today Active Rides</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					         <thead>
					            <tr>
					                <th>No</th>
					                <th>Driver</th>
					                <th>Booking Mode</th>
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
			url  : "{{ @route('franchise.get-latest-rides') }}",
			type : 'POST'
		},
        columns: [
           {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'driver_name', name: 'driver_name'},
            {data: 'booking_mode', name: 'booking_mode'},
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