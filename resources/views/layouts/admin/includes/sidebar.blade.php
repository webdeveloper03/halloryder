<!-- Sidebar -->
<div class="sidebar">
	<div class="sidebar-background"></div>
	<div class="sidebar-wrapper scrollbar-inner">
		<div class="sidebar-content">
			<div class="user">
				<div class="avatar-sm float-left mr-2">
					@if(isset(Auth::guard('admin')->user()->profile_picture) && !is_null(Auth::guard('admin')->user()->profile_picture))
						<img src="{{ URL::asset(Auth::guard('admin')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
					@else
						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
					@endif
				</div>
				<div class="info">
					<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
						<span>
							{{ Auth::guard('admin')->user()->name }}
							<span class="user-level">
								Admin	
							</span>
						</span>

					</a>
				</div>
			</div>
			<ul class="nav">
				<li class="nav-item @if(Request::route()->getName() == 'admin.index-page' || Request::route()->getName() == 'admin.dashboard-page') active @endif">
					<a href="{{ @route('admin.dashboard-page') }}">
						<i class="fas fa-home"></i>
						<p>Dashboard</p>
					</a>
				</li>
				<?php 
					$usersRoutes = [
						'admin.users-index-page',
						'admin.edit-users-page',
						'admin.create-users-page',
						'admin.view-users-page'
					];
					$userRoutes = [
						'admin.users-index-page',
						'admin.edit-users-page',
						'admin.view-users-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $usersRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#users_menu">
						<i class="fas fa-users"></i>
						<p>Users</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $usersRoutes)) show @endif" id="users_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $userRoutes)) active @endif">
								<a href="{{ @route('admin.users-index-page') }}">
									<span class="sub-item">User List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-users-page'])) active @endif">
								<a href="{{ @route('admin.create-users-page') }}">
									<span class="sub-item">Add User</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$driversRoutes = [
						'admin.drivers-index-page',
						'admin.edit-drivers-page',
						'admin.create-drivers-page',
						'admin.view-drivers-page'
					];
					$driverRoutes = [
						'admin.drivers-index-page',
						'admin.edit-drivers-page',
						'admin.view-drivers-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $driversRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#drivers_menu">
						<i class="fas fa-user-shield"></i>
						<p>Drivers</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $driversRoutes)) show @endif" id="drivers_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $driverRoutes)) active @endif">
								<a href="{{ @route('admin.drivers-index-page') }}">
									<span class="sub-item">Driver List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-drivers-page'])) active @endif">
								<a href="{{ @route('admin.create-drivers-page') }}">
									<span class="sub-item">Add Driver</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$franchisesRoutes = [
						'admin.franchises-index-page',
						'admin.edit-franchises-page',
						'admin.create-franchises-page',
						'admin.view-franchises-page'
					];
					$franchiseRoutes = [
						'admin.franchises-index-page',
						'admin.edit-franchises-page',
						'admin.view-franchises-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $franchisesRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#franchises_menu">
						<i class="fas fa-users"></i>
						<p>Franchises</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $franchisesRoutes)) show @endif" id="franchises_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $franchiseRoutes)) active @endif">
								<a href="{{ @route('admin.franchises-index-page') }}">
									<span class="sub-item">Franchise List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-franchises-page'])) active @endif">
								<a href="{{ @route('admin.create-franchises-page') }}">
									<span class="sub-item">Add Franchise</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$vendorsRoutes = [
						'admin.vendors-index-page',
						'admin.edit-vendors-page',
						'admin.create-vendors-page',
						'admin.view-vendors-page'
					];
					$vendorRoutes = [
						'admin.vendors-index-page',
						'admin.edit-vendors-page',
						'admin.view-vendors-page',
					];
				?>
				{{-- <li class="nav-item @if(in_array(Request::route()->getName(), $vendorsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#vendors_menu">
						<i class="fas fa-users"></i>
						<p>Vendors</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $vendorsRoutes)) show @endif" id="vendors_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $vendorRoutes)) active @endif">
								<a href="{{ @route('admin.vendors-index-page') }}">
									<span class="sub-item">Vendor List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-vendors-page'])) active @endif">
								<a href="{{ @route('admin.create-vendors-page') }}">
									<span class="sub-item">Add Vendor</span>
								</a>
							</li>
						</ul>
					</div>
				</li> --}}
				<?php 
					$carsRoutes = [
						'admin.vehicle-types-index-page',
						'admin.edit-vehicle-types-page',
						'admin.create-vehicle-types-page',
						'admin.vehicles-index-page',
						'admin.edit-vehicles-page',
						'admin.create-vehicles-page',
					];
					$vehicleTypeRoutes = [
						'admin.vehicle-types-index-page',
						'admin.edit-vehicle-types-page',
						'admin.create-vehicle-types-page',
					];
					$vehiclesRoutes = [
						'admin.vehicles-index-page',
						'admin.edit-vehicles-page',
						'admin.create-vehicles-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $carsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#cars_menu">
						<i class="fas fa-taxi"></i>
						<p>Vehicles</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $carsRoutes)) show @endif" id="cars_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $vehicleTypeRoutes)) active @endif">
								<a href="{{ @route('admin.vehicle-types-index-page') }}">
									<span class="sub-item">Vehicle Types</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $vehiclesRoutes)) active @endif">
								<a href="{{ @route('admin.vehicles-index-page') }}">
									<span class="sub-item">Vehicles</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
				$bookingsRoutes = [
					'admin.rides-page',
					'admin.view-rides-page',
					'admin.unassigned-bookings-page',
					'admin.view-unassigned-bookings-page',
					'admin.ride-reviews-page',
					'admin.view-ride-reviews-page',
					'admin.cod-bookings-page',
				];
				$unassignedBookingsRoutes = [
					'admin.unassigned-bookings-page',
					'admin.view-unassigned-bookings-page',
				];
				$rides_routes = [
					'admin.rides-page',
					'admin.view-rides-page',
				];
				$rides_reviews_routes = [
					'admin.ride-reviews-page',
					'admin.view-ride-reviews-page',
				];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(),$bookingsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#bookings_menu">
						<i class="fas fa-calendar-check"></i>
						<p>Bookings</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $bookingsRoutes)) show @endif" id="bookings_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $rides_routes)) active @endif">
								<a href="{{ @route('admin.rides-page') }}">
									<span class="sub-item">All Rides</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $unassignedBookingsRoutes)) active @endif">
								<a href="{{@route('admin.unassigned-bookings-page')}}">
									<span class="sub-item">Unassigned Rides</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.cod-bookings-page'])) active @endif">
								<a href="{{@route('admin.cod-bookings-page')}}">
									<span class="sub-item">COD Rides</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $rides_reviews_routes)) active @endif">
								<a href="{{@route('admin.ride-reviews-page')}}">
									<span class="sub-item">Ride Reviews</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
				$driver_locations_routes = [
					'admin.driver-locations-index-page',
				];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(),$driver_locations_routes)) active @endif">
					<a href="{{ @route('admin.driver-locations-index-page') }}">
						<i class="fas fa-street-view"></i>
						<p>Drivers Location</p>
					</a>
				</li>
				<?php 
					$adminsRoutes = [
						'admin.admins-index-page',
						'admin.edit-admins-page',
						'admin.create-admins-page',
					];
					$adminRoutes = [
						'admin.admins-index-page',
						'admin.edit-admins-page',
						'admin.view-admins-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $adminsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#admins_menu">
						<i class="fas fa-users-cog"></i>
						<p>Admins</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $adminsRoutes)) show @endif" id="admins_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $adminRoutes)) active @endif">
								<a href="{{ @route('admin.admins-index-page') }}">
									<span class="sub-item">Admin List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-admins-page'])) active @endif">
								<a href="{{ @route('admin.create-admins-page') }}">
									<span class="sub-item">Add Admin</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$ride_prices = [
						'admin.ride-prices-index-page',
						'admin.create-ride-prices-page',
						'admin.edit-ride-prices-page',
						'admin.ride-prices-import-page',
					];
					$ride_price = [
						'admin.ride-prices-index-page',
						'admin.edit-ride-prices-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $ride_prices)) submenu active @endif">
					<a data-toggle="collapse" href="#ride_price_menu">
						<i class="fas fa-money-check-alt"></i>
						<p>Ride Prices</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $ride_prices)) show @endif" id="ride_price_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $ride_price)) active @endif">
								<a href="{{ @route('admin.ride-prices-index-page') }}">
									<span class="sub-item">Ride Price List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-ride-prices-page'])) active @endif">
								<a href="{{ @route('admin.create-ride-prices-page') }}">
									<span class="sub-item">Add Ride Price</span>
								</a>
							</li>
							{{-- <li class="@if(in_array(Request::route()->getName(), ['admin.ride-prices-import-page'])) active @endif">
								<a href="{{ @route('admin.ride-prices-import-page') }}">
									<span class="sub-item">Import Ride Price</span>
								</a>
							</li> --}}
						</ul>
					</div>
				</li>
				<?php 
					$franchise_prices = [
						'admin.franchise-prices-index-page',
						'admin.create-franchise-prices-page',
						'admin.edit-franchise-prices-page',
						'admin.franchise-prices-import-page',
					];
					$franchise_price = [
						'admin.franchise-prices-index-page',
						'admin.edit-franchise-prices-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $franchise_prices)) submenu active @endif">
					<a data-toggle="collapse" href="#franchise_price_menu">
						<i class="fas fa-money-check-alt"></i>
						<p>Franchise Prices</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $franchise_prices)) show @endif" id="franchise_price_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $franchise_price)) active @endif">
								<a href="{{ @route('admin.franchise-prices-index-page') }}">
									<span class="sub-item">Franchise Price List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.create-franchise-prices-page'])) active @endif">
								<a href="{{ @route('admin.create-franchise-prices-page') }}">
									<span class="sub-item">Add Franchise Price</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$driversPayoutRoutes = [
						'admin.driver-payouts-index-page',
						'admin.driver-unpaid-payouts-index-page',
						'admin.driver-paid-payouts-index-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $driversPayoutRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#drivers_payout_menu">
						<i class="fas fa-user-shield"></i>
						<p>Driver Payouts</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $driversPayoutRoutes)) show @endif" id="drivers_payout_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), ['admin.driver-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.driver-payouts-index-page') }}">
									<span class="sub-item">Payout List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.driver-unpaid-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.driver-unpaid-payouts-index-page') }}">
									<span class="sub-item">Unpaid Payout List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.driver-paid-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.driver-paid-payouts-index-page') }}">
									<span class="sub-item">Paid Payout List</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$franchisesPayoutRoutes = [
						'admin.franchise-payouts-index-page',
						'admin.franchise-unpaid-payouts-index-page',
						'admin.franchise-paid-payouts-index-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $franchisesPayoutRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#franchises_payout_menu">
						<i class="fas fa-user-shield"></i>
						<p>Franchise Payouts</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $franchisesPayoutRoutes)) show @endif" id="franchises_payout_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), ['admin.franchise-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.franchise-payouts-index-page') }}">
									<span class="sub-item">Payout List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.franchise-unpaid-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.franchise-unpaid-payouts-index-page') }}">
									<span class="sub-item">Unpaid Payout List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.franchise-paid-payouts-index-page'])) active @endif">
								<a href="{{ @route('admin.franchise-paid-payouts-index-page') }}">
									<span class="sub-item">Paid Payout List</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$blogsCatsRoutes = [
						'admin.blogs-index-page',
						'admin.blogs-create-page',
						'admin.blogs-edit-page',
						'admin.blog-category-index-page',
						'admin.blog-category-create-page',
						'admin.blog-category-edit-page',
					];

					$blogRoutes = [
						'admin.blogs-index-page',
						'admin.blogs-create-page',
						'admin.blogs-edit-page',
					];

					$blogCatgoryRoutes = [
						'admin.blog-category-index-page',
						'admin.blog-category-create-page',
						'admin.blog-category-edit-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $blogsCatsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#blogs_menu">
						<i class="fab fa-blogger"></i>
						<p>Blogs</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $blogsCatsRoutes)) show @endif" id="blogs_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $blogCatgoryRoutes)) active @endif">
								<a href="{{ @route('admin.blog-category-index-page') }}">
									<span class="sub-item">Blog Category</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $blogRoutes)) active @endif">
								<a href="{{ @route('admin.blogs-index-page') }}">
									<span class="sub-item">Blogs</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$testimonialsRoutes = [
						'admin.testimonials-index-page',
						'admin.testimonials-edit-page',
						'admin.testimonials-create-page',
					];
					$testimonialRoutes = [
						'admin.testimonials-index-page',
						'admin.testimonials-edit-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $testimonialsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#testimonials_menu">
						<i class="fas fa-comments"></i>
						<p>Testimonials</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $testimonialsRoutes)) show @endif" id="testimonials_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $testimonialRoutes)) active @endif">
								<a href="{{ @route('admin.testimonials-index-page') }}">
									<span class="sub-item">Testimonial List</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.testimonials-create-page'])) active @endif">
								<a href="{{ @route('admin.testimonials-create-page') }}">
									<span class="sub-item">Add Testimonial</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$blogsCatsRoutes = [
						'admin.booking-reports-page',
						'admin.driver-reports-page',
						'admin.customer-reports-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $blogsCatsRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#reports_menu">
						<i class="fas fa-chart-bar"></i>
						<p>Reports</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $blogsCatsRoutes)) show @endif" id="reports_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), ['admin.booking-reports-page'])) active @endif">
								<a href="{{ @route('admin.booking-reports-page') }}">
									<span class="sub-item">Bookings Report</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.driver-reports-page'])) active @endif">
								<a href="{{ @route('admin.driver-reports-page') }}">
									<span class="sub-item">Driver Report</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['admin.customer-reports-page'])) active @endif">
								<a href="{{ @route('admin.customer-reports-page') }}">
									<span class="sub-item">Customer Report</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<?php 
					$mastersRoutes = [
						'admin.states-index-page',
						'admin.edit-states-page',
						'admin.create-states-page',
						'admin.cities-index-page',
						'admin.edit-cities-page',
						'admin.create-cities-page',
						'admin.city-pin-codes-index-page',
						'admin.edit-city-pin-codes-page',
						'admin.city-pin-codes-create-page',
					];
					$stateRoutes = [
						'admin.states-index-page',
						'admin.edit-states-page',
						'admin.create-states-page',
					];
					$cityRoutes = [
						'admin.cities-index-page',
						'admin.edit-cities-page',
						'admin.create-cities-page',
					];
					$pinCodeRoutes = [
						'admin.city-pin-codes-index-page',
						'admin.edit-city-pin-codes-page',
						'admin.city-pin-codes-create-page',
					];
				?>
				<li class="nav-item @if(in_array(Request::route()->getName(), $mastersRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#masters_menu">
						<i class="fas fa-layer-group"></i>
						<p>Masters</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $mastersRoutes)) show @endif" id="masters_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), $stateRoutes)) active @endif">
								<a href="{{ @route('admin.states-index-page') }}">
									<span class="sub-item">State Master</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $cityRoutes)) active @endif">
								<a href="{{ @route('admin.cities-index-page') }}">
									<span class="sub-item">City Master</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), $pinCodeRoutes)) active @endif">
								<a href="{{ @route('admin.city-pin-codes-index-page') }}">
									<span class="sub-item">Pin Codes</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(),['admin.contact-requests-index-page'])) active @endif">
					<a href="{{ @route('admin.contact-requests-index-page') }}">
						<i class="fas fa-address-book"></i>
						<p>Contact Requests</p>
					</a>
				</li>
				<li class="nav-item @if(Request::route()->getName() == 'admin.settings-page') active @endif">
					<a href="{{ @route('admin.settings-page') }}">
						<i class="fas fa-cog"></i>
						<p>Settings</p>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Sidebar -->