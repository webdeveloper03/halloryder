@extends('layouts.driver.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">My Route & Car</h4>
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
				<a href="{{  @route('driver.my-route-and-cars-index-page') }}">My Route & Car</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Update My Route & Car</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<div class="card-title w-100">My Location & Vehicle</div>
					</div>
				</div>
				<div class="card-body">
					<table class="table table-bordered">
							<tbody>
								<tr>
									<th>Location</th>
									<th>Vehicle Details</th>
								</tr>
								<tr>
									<td>{{auth()->guard('driver')->user()->current_location ?? 'NA'}}</td>
									<td>{{auth()->guard('driver')->user()->car_type_data->type_name ?? 'NA'}} - {{auth()->guard('driver')->user()->car_data->car_name ?? 'NA'}}</td>
								</tr>
							</tbody>
						</table>
				</div>
			</div>
			@include('layouts.driver.includes.validation_errors')
			<form id="ecomm-form" action="{{@route('driver.my-route-and-cars-update-page')}}" method="post" enctype="multipart/form-data">
				@csrf
				<input type="hidden" name="latitude" id="latitude">
				<input type="hidden" name="longitude" id="longitude">
				<input type="hidden" name="current_location" id="current_location">
				<div class="card">
					<div class="card-header">
						<div class="d-flex">
							<div class="card-title w-100">Update My Route & Vehicle</div>
						</div>
					</div>
					<div class="card-body">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle Type <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="car_type_id" name="car_type_id" required data-msg-required="Please select the car type">
										<option value="">Select Car Type</option>
										@if(isset($car_types) && $car_types->count() > 0)
											@foreach($car_types as $car_type)
												<option value="{{$car_type->id}}" @if($car_type->id == auth()->guard('driver')->user()->car_type_id) selected @endif>{{$car_type->type_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Vehicle <span class="required-label">*</span></label>
									<select class="form-control selectbox" id="car_id" name="car_id" required data-msg-required="Please select the car type">
										<option value="">Select Car</option>
										@if(isset($cars) && $cars->count() > 0)
											@foreach($cars as $car)
												<option value="{{$car->id}}" @if($car->id == auth()->guard('driver')->user()->car_id) selected @endif>{{$car->car_name}}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<h3>Live Location Link</h3>
									<textarea class="form-control mb-2" id="live_location_link" name="live_location_link" required data-msg-required="Please enter the live location link" placeholder="Live Location Link">{{auth()->guard('driver')->user()->live_location_link}}</textarea>
								</div>
							</div>
							<div class="col-md-12 map">
								<div class="form-group">
									<h3>Current Location</h3>
									<textarea class="form-control mb-2" id="location_input" name="location_input" placeholder="Enter Location"></textarea>
									<a href="javascript:void(0);" id="get_location" class="btn btn-info mb-3">Get Location</a>
									<div id="map" style="height: 400px;"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-action text-center">
						<button class="btn btn-success" type="submit" id="ecomm-btn">Submit</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
@section('script')
<script>
    let map;
    let marker;
	let geocoder;
    
	function initMap(lat, lng) {
        const pos = { lat, lng };

        map = new google.maps.Map(document.getElementById("map"), {
            center: pos,
            zoom: 15,
        });

        marker = new google.maps.Marker({
            position: pos,
            map: map,
            draggable: true
        });

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
		
		geocoder = new google.maps.Geocoder();

		map.addListener("click", (e) => {
            const lat = e.latLng.lat();
            const lng = e.latLng.lng();

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) marker.setMap(null);

            marker = new google.maps.Marker({
                position: { lat, lng },
                map: map,
            });
			
        });
    }
	function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
				// console.log(position.coords);
				initMap(position.coords.latitude, position.coords.longitude);
            }, function() {
                alert("Geolocation failed. Allow location permission.");
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
	window.onload = getCurrentLocation;
</script>
<script async defer type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0')}}&callback=initMap"></script>
<script type="text/javascript">
   $('#ecomm-form').validate({
      errorElement: 'span',
      errorPlacement: function (error, element) {
         error.addClass('invalid-feedback');
         element.closest('.form-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
         $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
         $(element).removeClass('is-invalid');
      },
      submitHandler: function (form) {
         _form_data('ecomm-form', 'ecomm-btn');
         form.submit();
      }
   });
</script>
<script>
	$(document).on('change','#car_type_id',function(){
		$.ajax({
			url  : '{{@route("driver.ajax-my-route-get-cars")}}',
			type : 'POST',
			data : { car_type_id : $(this).val() },
			success : function(html){
				$('#car_id').html(html);
				selectRefresh();
			}
		});
	});
</script>
<script>
	$(document).on('click','#get_location',function(){
		geocodeLocation();
	});
	function geocodeLocation() {
		const address = document.getElementById("location_input").value;
		geocoder.geocode({ address: address }, function(results, status) {
			if (status === 'OK') {
				const location = results[0].geometry.location;

				if (marker) {
					marker.setMap(null);
				}

				marker = new google.maps.Marker({
					map: map,
					position: location
				});

				map.setCenter(location);
				map.setZoom(14);

				document.getElementById("latitude").value = location.lat();
				document.getElementById("longitude").value = location.lng();
			} 
		});
	}
</script>
@endsection
