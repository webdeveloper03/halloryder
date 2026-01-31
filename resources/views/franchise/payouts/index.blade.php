@extends('layouts.franchise.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Payouts</h4>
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
				<a href="#">Payouts</a>
			</li>
		</ul>
	</div>
	<div class="row justify-content-center">
		<div class="col-sm-6 col-md-3">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-success bubble-shadow-small">
								<i class="fas fa-money-check"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Total Payouts</p>
								@if(isset($total_payouts))
									<h4 class="card-title">{{array_sum($total_payouts)}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-3">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-warning bubble-shadow-small">
								<i class="fas fa-money-check"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Pending Payouts</p>
								@if(isset($pending_payouts))
									<h4 class="card-title">{{$pending_payouts}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-md-3">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-success bubble-shadow-small">
								<i class="fas fa-money-check"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Paid Payouts</p>
								@if(isset($paid_payouts))
									<h4 class="card-title">{{$paid_payouts}}</h4>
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
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Payouts</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>Booking ID</th>
					                <th>Booking Date</th>
					                <th>Payout Amount</th>
					                <th>Payout Status</th>
					                <th>Created At</th>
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
			url  : "{{ @route('franchise.get-franchise-payouts-page') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'booking_id', name: 'booking_id'},
            {data: 'ride_date', name: 'ride_date'},
            {data: 'payout_amount', name: 'payout_amount'},
            {data: 'payout_status', name: 'payout_status'},
            {data: 'created_at', name: 'created_at'},
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection