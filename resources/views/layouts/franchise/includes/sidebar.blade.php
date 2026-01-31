<!-- Sidebar -->
<div class="sidebar">
	<div class="sidebar-background"></div>
	<div class="sidebar-wrapper scrollbar-inner">
		<div class="sidebar-content">
			<div class="user">
				<div class="avatar-sm float-left mr-2">
					@if(isset(Auth::guard('franchise')->user()->profile_picture) && !is_null(Auth::guard('franchise')->user()->profile_picture))
						<img src="{{ URL::asset(Auth::guard('franchise')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
					@else
						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
					@endif
				</div>
				<div class="info">
					<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
						<span>
							{{ Auth::guard('franchise')->user()->name }}
							<span class="user-level">
								Franchise	
							</span>
						</span>

					</a>
				</div>
			</div>
			<ul class="nav">
				<li class="nav-item @if(Request::route()->getName() == 'franchise.index-page' || Request::route()->getName() == 'franchise.dashboard-page') active @endif">
					<a href="{{ @route('franchise.dashboard-page') }}">
						<i class="fas fa-home"></i>
						<p>Dashboard</p>
					</a>
				</li>
				<?php 
					$drivers = [
						'franchise.drivers-index-page',
						'franchise.view-drivers-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $drivers)) active @endif">
					<a href="{{ @route('franchise.drivers-index-page') }}">
						<i class="fas fa-user-shield"></i>
						<p>Drivers</p>
					</a>
				</li>
				<?php 
				$driver_locations_routes = [
					'franchise.driver-locations-index-page',
				];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(),$driver_locations_routes)) active @endif">
					<a href="{{ @route('franchise.driver-locations-index-page') }}">
						<i class="fas fa-street-view"></i>
						<p>Drivers Location</p>
					</a>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(), ['franchise.bookings-index-page','franchise.view-bookings-page'])) active @endif">
					<a href="{{ @route('franchise.bookings-index-page') }}">
						<i class="fas fa-taxi"></i>
						<p>Bookings</p>
					</a>
				</li>
				<?php 
					$ride_prices = [
						'franchise.ride-prices-index-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $ride_prices)) active @endif">
					<a href="{{ @route('franchise.ride-prices-index-page') }}">
						<i class="fas fa-money-check-alt"></i>
						<p>Ride Prices</p>
					</a>
				</li>
				<?php 
					$payout_prices = [
						'franchise.payouts-index-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $payout_prices)) active @endif">
					<a href="{{ @route('franchise.payouts-index-page') }}">
						<i class="fas fa-money-check-alt"></i>
						<p>Payouts</p>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Sidebar -->