@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Reports</h4>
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
				<a href="#">Reports</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Customer Report</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			@include('layouts.admin.includes.validation_errors')
			<form id="ecomm-form" method="GET">
				<div class="card">
					<div class="card-header">
						<h4 class="card-title w-100">Customer Report</h4>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Customer</label>
									<select class="form-control selectbox" id="user" name="user" required data-msg-required="Please select the user">
										<option value="">Select Customer</option>
										@if(isset($customers) && $customers->count() > 0)
											@foreach($customers as $customer)
												<option value="{{$customer->id}}" @if(Request::get('user') == $customer->id) selected @endif>{{$customer->name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Ride Date</label>
									<input type="text" id="booking_date" name="booking_date" class="form-control" placeholder="Ride Date" value="{{Request::get('booking_date')}}"/>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Ride Status</label>
									<select class="form-control selectbox" id="ride_status" name="ride_status">
										<option value="">Select Ride Status</option>
										<option value="1" @if(Request::get('ride_status') == 1) selected @endif>Ride Not Started</option>
										<option value="2" @if(Request::get('ride_status') == 2) selected @endif>Ride Started</option>
										<option value="3" @if(Request::get('ride_status') == 3) selected @endif>Ride Completed</option>
										<option value="4" @if(Request::get('ride_status') == 4) selected @endif>Ride Cancelled By User</option>
										<option value="5" @if(Request::get('ride_status') == 5) selected @endif>Ride Cancelled By Driver</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="card-action text-center">
						<button class="btn btn-success" type="submit" id="ecomm-btn">Submit</button>
					</div>
				</div>
			</form>
			<div class="card">
				<div class="card-header">
					<h4 class="card-title w-100">Customer Report By Filter</h4>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
									<th>No</th>
					                <th>Ride ID</th>
					                <th>Ride Date</th>
					                <th>Vehicle</th>
					                <th>Vehicle Type</th>
					                <th>Pick Location</th>
					                <th>Drop Location</th>
					                <th>Ride Status</th>
					            </tr>
					        </thead>
					        <tbody>
								@if(isset($rides) && $rides->count() > 0)
									@foreach($rides as $ride)
										<tr>
											<td>{{$loop->iteration}}</td>
											<td>
												@if(isset($ride->ride_details->ride_uid) && !is_null($ride->ride_details->ride_uid))
													{{$ride->ride_details->ride_uid}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->date) && !is_null($ride->date))
													{{$ride->date}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->car_details->car_name) && !is_null($ride->car_details->car_name))
													{{$ride->car_details->car_name}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->car_type_details->type_name) && !is_null($ride->car_type_details->type_name))
													{{$ride->car_type_details->type_name}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->booking_details->pickup_location) && !is_null($ride->booking_details->pickup_location))
													{{$ride->booking_details->pickup_location}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->booking_details->drop_location) && !is_null($ride->booking_details->drop_location))
													{{$ride->booking_details->drop_location}}
												@else
												NA
												@endif
											</td>
											<td>
												@if(isset($ride->ride_details->status) && !is_null($ride->ride_details->status))
													<?php 
													if($ride->ride_details->status == 1){
														$status = '<label class="badge badge-warning text-white">Ride Not Started</label>';
													}elseif($ride->ride_details->status == 2){
														$status = '<label class="badge badge-success text-white">Ride Started</label>';
													}elseif($ride->ride_details->status == 3){
														$status = '<label class="badge badge-success text-white">Ride Completed</label>';
													}elseif($ride->ride_details->status == 4){
														$status = '<label class="badge badge-danger text-white">Ride Cancelled</label>';
													}elseif($ride->ride_details->status == 5){
														$status = '<label class="badge badge-danger text-white">Ride Cancelled By Me</label>';
													}else{
														$status = '<label class="badge badge-danger text-white">NA</label>';
													}
													echo $status;
													?>
												@else
												NA
												@endif
											</td>
										</tr>
									@endforeach
								@endif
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
<script src="{{ URL::asset('admin-assets/js/plugin/datepicker/bootstrap-datetimepicker.min.js') }}"></script>
<script type="text/javascript">
$('#booking_date').datetimepicker({
	format: 'MM/DD/YYYY',
});
  $(function () {
    var table = $('.yajra-datatable').DataTable({
    	dom: 'Bfrtip',
    	buttons: [
            'copyHtml5',
            'excelHtml5',
            'pdfHtml5',
            'csvHtml5',
        ],
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection