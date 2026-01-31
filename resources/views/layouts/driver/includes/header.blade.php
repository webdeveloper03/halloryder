<div class="main-header" data-background-color="blue">
	<!-- Logo Header -->
	<div class="logo-header">
		
		<a href="{{ @route('driver.index-page') }}" class="logo">
			<span class="text-white font-weight-bold ml-3">Driver</span>
		</a>
		<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon">
				<i class="fa fa-bars"></i>
			</span>
		</button>
		<button class="topbar-toggler more"><i class="fa fa-ellipsis-v"></i></button>
		<div class="navbar-minimize">
			<button class="btn btn-minimize btn-rounded">
				<i class="fa fa-bars"></i>
			</button>
		</div>
	</div>
	<!-- End Logo Header -->
	<!-- Navbar Header -->
	<nav class="navbar navbar-header navbar-expand-lg">
		
		<div class="container-fluid">
			{{-- <div class="navbar-left mr-md-3 d-flex">
				<div>
					<img src="{{ Helper::siteLogoUrl() }}" height="40rem" width="100" class="rounded">
				</div>
				<div class="mx-4">
					<h3 class="mt-2 text-white">{{Helper::siteName()}}</h3>
				</div>
			</div> --}}
			<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
				<li class="nav-item dropdown hidden-caret">
					<?php 
					$car_data = auth()->guard('driver')->user()->car_data->car_name ?? 'NA';
					$car_type_data = auth()->guard('driver')->user()->car_type_data->type_name ?? 'NA';
					$current_location = auth()->guard('driver')->user()->current_location ?? 'NA';
					?>
					@if(auth()->guard('driver')->user()->online_status == 1)
						<a href="{{@route('driver.my-route-and-cars-online-status-page',['status'=>0])}}" class="nav-link btn route_btn confirm_status btn-danger font-weight-bold">
							<h5 class="pb-0 mb-0 font-weight-bold text-white">
								Go Offline
							</h5>
						</a>
					@elseif(auth()->guard('driver')->user()->online_status == 0)
						<a href="{{@route('driver.my-route-and-cars-online-status-page',['status'=>1])}}" class="nav-link route_btn btn confirm_status btn-success font-weight-bold">
							<h5 class="pb-0 mb-0 font-weight-bold text-white">
								Go Online
							</h5>
						</a>
					@endif
					<a href="{{@route('driver.my-route-and-cars-index-page')}}" class="nav-link route_btn btn btn-success font-weight-bold">
						<h5 class="pb-0 mb-0 font-weight-bold text-white">
							My Location & Vehicle Type
						</h5>
					</a>
				</li>
				<li class="nav-item dropdown hidden-caret">
					<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
						<div class="avatar-sm">
        					@if(isset(Auth::guard('driver')->user()->profile_picture) && !is_null(Auth::guard('driver')->user()->profile_picture))
        						<img src="{{ URL::asset(Auth::guard('driver')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
        					@else
        						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
        					@endif
						</div>
					</a>
					<ul class="dropdown-menu dropdown-user animated fadeIn">
						<li>
							<div class="user-box">
								<div class="avatar-lg">
									@if(isset(Auth::guard('driver')->user()->profile_picture) && !is_null(Auth::guard('driver')->user()->profile_picture))
                						<img src="{{ URL::asset(Auth::guard('driver')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
                					@else
                						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
                					@endif
								</div>
								<div class="u-text">
									<h4>{{ Auth::guard('driver')->user()->name }}</h4>
									<p class="text-muted">Admin</p>
									<!-- <a href="{{ @route('driver.profile-page') }}" class="btn btn-rounded btn-danger btn-sm">View Profile</a> -->
								</div>
							</div>
						</li>
						<li>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item" href="{{ @route('driver.profile-page') }}">My Profile</a>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item" href="#" onclick="confirm_logout();">Logout</a>
						</li>
					</ul>
				</li>
				
			</ul>
		</div>
	</nav>
	<!-- End Navbar -->
</div>