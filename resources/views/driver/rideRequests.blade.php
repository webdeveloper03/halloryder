@extends('layouts.driver.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Requests</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('driver.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Ride Requests</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Ride Requests</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>#</th>
									<th>Booked Date</th>
					                <th>Pickup Location</th>
					                <th>Drop Location</th>
					                <th>Ride Time</th>
					                <th>Status</th>
					                <th>Action</th>
					            </tr>
					        </thead>
					        <tbody>
								@if(isset($rides) && $rides->count() > 0)
									@foreach($rides as $ride)
										<tr>
											<td>{{$loop->iteration}}</td>
											@if(isset($ride->ride_data->date) && !is_null($ride->ride_data->date))
												<td>{{$ride->ride_data->date ?? 'NA'}}</td>
											@else
												<td>NA</td>
											@endif
											@if(isset($ride->ride_data->booking) && !is_null($ride->ride_data->booking))
												<td>{{$ride->ride_data->booking->pickup_location ?? 'NA'}}</td>
											@else
												<td>NA</td>
											@endif
											@if(isset($ride->ride_data->booking) && !is_null($ride->ride_data->booking))
												<td>{{$ride->ride_data->booking->drop_location ?? 'NA'}}</td>
											@else
												<td>NA</td>
											@endif
											<td>{{$ride->ride_data->booking->pickup_time ?? 'NA'}}</td>
											<td>
												@if(isset($ride->ride_data->ride_details) && !is_null($ride->ride_data->ride_details))
													@if(!is_null($ride->ride_data->ride_details->driver_id))
														@if($ride->ride_data->ride_details->driver_id == auth()->guard('driver')->user()->id)
															<span class="badge badge-success">Assigned</span>
														@else
															<span class="badge badge-warning">Assigned To Another Driver</span>
														@endif
													@else
														<span class="badge badge-warning">Not Assigned</span>
													@endif
												@else
													<span class="badge badge-warning">Not Assigned</span>
												@endif
											</td>
											<td>
												@if(
													isset($ride->ride_data->ride_details->driver_id) &&
													!is_null($ride->ride_data->ride_details->driver_id)
												)
													@if($ride->ride_data->ride_details->driver_id == auth()->guard('driver')->user()->id)
														@if($ride->ride_data->ride_details->status == 1)
															<a href="{{@route('driver.view-active-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@elseif($ride->ride_data->ride_details->status == 2)
															<a href="{{@route('driver.view-active-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@elseif($ride->ride_data->ride_details->status == 3)
															<a href="{{@route('driver.view-completed-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@elseif($ride->ride_data->ride_details->status == 4)
															<a href="{{@route('driver.view-cancelled-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@elseif($ride->ride_data->ride_details->status == 5)
															<a href="{{@route('driver.view-cancelled-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@else
															<a href="{{@route('driver.active-completed-rides-page',['id'=>$ride->ride_id])}}" class="btn btn-primary btn-border">View Ride</a>
														@endif
													@else
														<span class="badge badge-warning">Assigned To Another Driver</span>
													@endif
												@else
													<a href="{{@route('driver.accept-rides-page',['ride_id'=>$ride->ride_id])}}" class="btn btn-success confirm_status">Accept Ride</a>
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
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection