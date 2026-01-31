@extends('layouts.franchise.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Driver Locations</h4>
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
				<a href="#">Driver Locations</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Driver Locations</h4>
					</div>
				</div>
				<div class="card-body">
                    <div id="map" style="height: 1020px;"></div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
<script src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0')}}"></script>
@section('script')
<script>
let map;
let markers = {};

function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: 20.5937, lng: 78.9629 }, // India center
        zoom: 6,
    });
    fetchDrivers();
    setInterval(fetchDrivers, 5000); // refresh every 5s
}

function fetchDrivers() {
    fetch('/franchise/driver-locations/get-driver-locations')
        .then(res => res.json())
        .then(drivers => {
            drivers.forEach(driver => {
                const position = { lat: parseFloat(driver.latitude), lng: parseFloat(driver.longitude) };
                if (markers[driver.id]) {
                    markers[driver.id].setPosition(position);
                } else {
                    markers[driver.id] = new google.maps.Marker({
                        position,
                        map,
                        title: driver.name +' - '+ driver.phone_number,
                        icon: "http://maps.google.com/mapfiles/ms/icons/green-dot.png"
                    });
                }
            });
        });
}

window.onload = initMap;
</script>
@endsection