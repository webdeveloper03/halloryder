<!-- Sidebar -->
<div class="sidebar">
	<div class="sidebar-background"></div>
	<div class="sidebar-wrapper scrollbar-inner">
		<div class="sidebar-content">
			<div class="user">
				<div class="avatar-sm float-left mr-2">
					@if(isset(Auth::guard('driver')->user()->profile_picture) && !is_null(Auth::guard('driver')->user()->profile_picture))
						<img src="{{ URL::asset(Auth::guard('driver')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
					@else
						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
					@endif
				</div>
				<div class="info">
					<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
						<span>
							{{ Auth::guard('driver')->user()->name }}
							<span class="user-level">
								Admin	
							</span>
						</span>

					</a>
				</div>
			</div>
			<ul class="nav">
				<li class="nav-item @if(Request::route()->getName() == 'driver.index-page' || Request::route()->getName() == 'driver.dashboard-page') active @endif">
					<a href="{{ @route('driver.dashboard-page') }}">
						<i class="fas fa-home"></i>
						<p>Dashboard</p>
					</a>
				</li>
				<li class="nav-item @if(Request::route()->getName() == 'driver.my-route-and-cars-index-page') active @endif">
					<a href="{{ @route('driver.my-route-and-cars-index-page') }}">
						<i class="fas fa-map"></i>
						<p>My Route & Car</p>
					</a>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(), ['driver.active-rides-page','driver.view-active-rides-page'])) active @endif">
					<a href="{{ @route('driver.active-rides-page') }}">
						<i class="fas fa-taxi"></i>
						<p>Active Rides</p>
					</a>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(), ['driver.completed-rides-page','driver.view-completed-rides-page'])) active @endif">
					<a href="{{ @route('driver.completed-rides-page') }}">
						<i class="fas fa-calendar-check"></i>
						<p>Completed Rides</p>
					</a>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(), ['driver.cancelled-rides-page','driver.view-cancelled-rides-page'])) active @endif">
					<a href="{{ @route('driver.cancelled-rides-page') }}">
						<i class="fas fa-calendar-times"></i>
						<p>Cancelled Rides</p>
					</a>
				</li>
				<?php 
					$ridesRoutes = [
						'driver.completed-rides-page',
						'driver.active-rides-page',
						'driver.view-active-rides-page',
						'driver.cancelled-rides-page',
						'driver.view-completed-rides-page',
						'driver.view-cancelled-rides-page'
					];
				?>
				{{-- <li class="nav-item @if(in_array(Request::route()->getName(), $ridesRoutes)) submenu active @endif">
					<a data-toggle="collapse" href="#newsletter_menu">
						<i class="fas fa-taxi"></i>
						<p>Rides</p>
						<span class="caret"></span>
					</a>
					<div class="collapse @if(in_array(Request::route()->getName(), $ridesRoutes)) show @endif" id="newsletter_menu">
						<ul class="nav nav-collapse">
							<li class="@if(in_array(Request::route()->getName(), ['driver.active-rides-page','driver.view-active-rides-page'])) active @endif">
								<a href="{{ @route('driver.active-rides-page') }}">
									<span class="sub-item">Active Rides</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['driver.completed-rides-page','driver.view-completed-rides-page'])) active @endif">
								<a href="{{ @route('driver.completed-rides-page') }}">
									<span class="sub-item">Completed Rides</span>
								</a>
							</li>
							<li class="@if(in_array(Request::route()->getName(), ['driver.cancelled-rides-page','driver.view-cancelled-rides-page'])) active @endif">
								<a href="{{ @route('driver.cancelled-rides-page') }}">
									<span class="sub-item">Cancelled Rides</span>
								</a>
							</li>
						</ul>
					</div>
				</li> --}}
			</ul>
		</div>
	</div>
</div>
<!-- End Sidebar -->