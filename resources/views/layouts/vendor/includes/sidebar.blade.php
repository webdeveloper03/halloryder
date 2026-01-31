<!-- Sidebar -->
<div class="sidebar">
	<div class="sidebar-background"></div>
	<div class="sidebar-wrapper scrollbar-inner">
		<div class="sidebar-content">
			<div class="user">
				<div class="avatar-sm float-left mr-2">
					@if(isset(Auth::guard('vendor')->user()->profile_picture) && !is_null(Auth::guard('vendor')->user()->profile_picture))
						<img src="{{ URL::asset(Auth::guard('vendor')->user()->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
					@else
						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
					@endif
				</div>
				<div class="info">
					<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
						<span>
							{{ Auth::guard('vendor')->user()->name }}
							<span class="user-level">
								Vendor	
							</span>
						</span>

					</a>
				</div>
			</div>
			<ul class="nav">
				<li class="nav-item @if(Request::route()->getName() == 'vendor.index-page' || Request::route()->getName() == 'vendor.dashboard-page') active @endif">
					<a href="{{ @route('vendor.dashboard-page') }}">
						<i class="fas fa-home"></i>
						<p>Dashboard</p>
					</a>
				</li>
				<li class="nav-item @if(in_array(Request::route()->getName(), ['vendor.bookings-index-page','vendor.view-bookings-page'])) active @endif">
					<a href="{{ @route('vendor.bookings-index-page') }}">
						<i class="fas fa-taxi"></i>
						<p>Bookings</p>
					</a>
				</li>
				@php
					$wallet_routes = [
						'vendor.wallet-index-page',
					];
				@endphp
				<li class="nav-item @if(in_array(Request::route()->getName(),$wallet_routes)) active @endif">
					<a href="{{ @route('vendor.wallet-index-page') }}">
						<i class="fas fa-wallet"></i>
						<p>Wallet</p>
					</a>
				</li>
				@if(!is_null(auth()->guard('vendor')->user()->vendor_api_key))
					<li class="nav-item @if(Request::route()->getName() == 'vendor.api-settings-index-page') active @endif">
						<a href="{{ @route('vendor.api-settings-index-page') }}">
							<i class="fas fa-code"></i>
							<p>API Settings</p>
						</a>
					</li>
				@endif
			</ul>
		</div>
	</div>
</div>
<!-- End Sidebar -->