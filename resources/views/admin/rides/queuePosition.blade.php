@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Ride Queue Positon</h4>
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
				<a href="#">Ride Queue Positon</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Ride Queue Positon</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>Postion</th>
					                <th>Driver</th>
					                <th>Route</th>
					                <th>Car Type & Car</th>
					            </tr>
					        </thead>
					        <tbody>
								@if(isset($drivers) && count($drivers) > 0)
									@foreach($drivers as $driver)
									<tr>
										<td>
											{{$loop->iteration}}
										</td>
										<td>
											<label class="badge badge-success text-white">{{$driver->driver_details->name}}</label>
										</td>
										<td>
											<label class="badge badge-success text-white">
												@if(isset($driver->pickup_state_data->state_name) && !is_null($driver->pickup_state_data->state_name))
													{{$driver->pickup_state_data->state_name}} /
												@else
													NA /
												@endif
												@if(isset($driver->pickup_city_data->city_name) && !is_null($driver->pickup_city_data->city_name))
													{{$driver->pickup_city_data->city_name}}
												@else
													NA
												@endif
												@if(isset($driver->drop_state_data->state_name) && !is_null($driver->drop_state_data->state_name))
													- {{$driver->drop_state_data->state_name}} /
												@else
													- NA /
												@endif
												@if(isset($driver->drop_city_data->city_name) && !is_null($driver->drop_city_data->city_name))
													{{$driver->drop_city_data->city_name}}
												@else
													NA
												@endif
											</label>
										</td>
										<td>
											<label class="badge badge-warning text-white">
												@if(isset($driver->car_details->car_name) && !is_null($driver->car_details->car_name))
													{{$driver->car_details->car_name}} /
												@else
													NA
												@endif
												@if(isset($driver->car_type_details->type_name) && !is_null($driver->car_type_details->type_name))
													{{$driver->car_type_details->type_name}}
												@else
													NA
												@endif
											</label>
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