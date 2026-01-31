<!DOCTYPE html>
<?php 
$ride = null;
if(isset($booking['ride_details'])){
	$ride = $booking['ride_details'];
}
$ride_details = null;
if(isset($booking['ride_details']['ride_details'])){
	$ride_details = $booking['ride_details']['ride_details'];
}
$driver_data =  null;
if(isset($booking['ride_details']['ride_details']['driver_details']) && !is_null($booking['ride_details']['ride_details']['driver_details'])){
	$driver_data = $booking['ride_details']['ride_details']['driver_details'];
}
$payment_data = null;
if(isset($booking['ride_details']['payment_details']) && !is_null($booking['ride_details']['payment_details'])){
	$payment_data = $booking['ride_details']['payment_details'];
}
$car_details =  null;
if(isset($booking['ride_details']['ride_details']['car_details']) && !is_null($booking['ride_details']['ride_details']['car_details'])){
	$car_details = $booking['ride_details']['ride_details']['car_details'];
}
$car_type_details =  null;
if(isset($booking['ride_details']['ride_details']['car_type_details']) && !is_null($booking['ride_details']['ride_details']['car_type_details'])){
	$car_type_details = $booking['ride_details']['ride_details']['car_type_details'];
}
?>
<html>
	<head>
		<meta charset="utf-8" />
		@if(isset($ride['created_at']) && isset($ride['ride_uid']))
			<title>{{ date('d-m-Y', strtotime($ride['created_at'])) }} - {{ $ride['ride_uid'] }}</title>
		@else
			<title>{{ date('d-m-Y') }} - Invoice</title>
		@endif

		<style>
			body{
				font-family:'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
			}
			.page-break {
				page-break-after: always;
			}
			.invoice-box {
				max-width: 800px;
				margin: auto;
				padding: 30px;
				border: 1px solid #eee;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
				font-size: 16px;
				line-height: 24px;
				font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
				color: #555;
			}
			.invoice-box2 {
				max-width: 800px;
				margin: auto;
				padding: 30px;
				border: 1px solid #eee;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
				font-size: 16px;
				line-height: 24px;
				font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
				color: #555;
			}

			.invoice-box table {
				width: 100%;
				line-height: inherit;
				text-align: left;
			}

			.invoice-box table td {
				padding: 5px;
				vertical-align: top;
			}

			.invoice-box table tr td:nth-child(2) {
				text-align: right;
			}

			.invoice-box table tr.top table td {
				padding-bottom: 20px;
			}

			.invoice-box table tr.top table td.title {
				font-size: 45px;
				line-height: 45px;
				color: #333;
			}

			.invoice-box table tr.information table td {
				padding-bottom: 40px;
			}

			.invoice-box table tr.heading td {
				background: #eee;
				border-bottom: 1px solid #ddd;
				font-weight: bold;
			}

			.invoice-box table tr.details td {
				padding-bottom: 20px;
			}

			.invoice-box table tr.item td {
				border-bottom: 1px solid #eee;
			}

			.invoice-box table tr.item.last td {
				border-bottom: none;
			}

			.invoice-box table tr.total td:nth-child(2) {
				border-top: 2px solid #eee;
				font-weight: bold;
			}

			@media only screen and (max-width: 600px) {
				.invoice-box table tr.top table td {
					width: 100%;
					display: block;
					text-align: center;
				}

				.invoice-box table tr.information table td {
					width: 100%;
					display: block;
					text-align: center;
				}
			}

			/** RTL **/
			.invoice-box.rtl {
				direction: rtl;
				font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
			}

			.invoice-box.rtl table {
				text-align: right;
			}

			.invoice-box.rtl table tr td:nth-child(2) {
				text-align: left;
			}
		</style>
	</head>
	<?php 
		$path = public_path('assets/images/logo_1.png');
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$data = file_get_contents($path);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
		// echo '<pre>';
		// print_r($ride_details);
		// echo '</pre>';
	?>
	<body>
		<div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="top">
					<td colspan="8">
						<table>
							<tr>
								<td class="title" align="middle" style="vertical-align: middle">
                                    {{Helper::siteName()}}
									{{-- <img src="{{ $base64 }}" alt="logo" style="min-height:130;min-width:130px;max-height:130;max-width:130px;border-radius:20px;"  /> --}}
								</td>
								<td>
									Ride ID:  {{ $ride['ride_uid'] }}<br />
									Created: {{ date('F d, Y', strtotime($ride['created_at'])) }}<br />
                                    {{Helper::siteName()}}<br>
                                    {{Helper::sitePhoneNumber()}}<br>
                                    {{Helper::siteEmail()}}<br>
                                    {{Helper::siteAddress()}}
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
		<h3>Ride Details</h3>
		<div class="invoice-box" style="margin-top: 20px;">
			<table width="100" style="width: 100%">
				<tr class="heading">
					<td>Ride ID</td>
					<th>{{$ride['ride_uid']}}</th>
				</tr>
				<tr class="heading">
					<td>Ride Date</td>
					<th>
						@if(isset($booking['date']) && !is_null($booking['date']))
                            {{$booking['date']}}
                        @else
                            NA
                        @endif
					</th>
				</tr>
				<tr class="heading">
					<td>Ride Status</td>
					<th>
						@if(isset($ride_details['driver_id']) && !is_null($ride_details['driver_id']))
							@if(isset($ride['status']) && !is_null($ride['status']))
								@if($ride['status'] == 1)
									Ride Confirmed
								@elseif($ride['status'] == 2)
									Ride Started
								@elseif($ride['status'] == 3)
									Ride Completed
								@elseif($ride['status'] == 4)
									Ride Cancelled
								@elseif($ride['status'] == 5)
									Cancelled By Driver
								@else
									NA
								@endif
							@else
								Ride Not Assigned
							@endif
                        @else
                            Ride Not Assigned
                        @endif
					</th>
				</tr>
				@if(isset($ride['ride_start_otp']) && !is_null($ride['ride_start_otp']))
					<tr class="heading">
						<td>Ride Start OTP</td>
						<th>
							@if(isset($ride['ride_start_otp']) && !is_null($ride['ride_start_otp']))
							{{$ride['ride_start_otp']}}
							@endif
						</th>
					</tr>
				@endif
				@if(isset($ride['ride_end_otp']) && !is_null($ride['ride_end_otp']))
					<tr class="heading">
						<td>Ride End OTP</td>
						<th>
							@if(isset($ride['ride_end_otp']) && !is_null($ride['ride_end_otp']))
							{{$ride['ride_end_otp']}}
							@endif
						</th>
					</tr>
				@endif
				{{-- @if(isset($ride['booked_seats']) && !is_null($ride['booked_seats']))
					<tr class="heading">
						<td>Booked Seats</td>
						<th>
							@if(isset($ride['booked_seats']) && !is_null($ride['booked_seats']))
								{{$ride['booked_seats']}}
							@else
								NA
							@endif
						</th>
					</tr>
				@endif --}}
				<tr class="heading">
					<td>Car Type</td>
					<th>
						@if(isset($car_type_details['type_name']) && !is_null($car_type_details['type_name']))
							{{$car_type_details['type_name']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Car Name</td>
					<th>
						@if(isset($car_details['car_name']) && !is_null($car_details['car_name']))
							{{$car_details['car_name']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Car Register No</td>
					<th>
						@if(isset($car_details['car_reg_number']) && !is_null($car_details['car_reg_number']))
							{{$car_details['car_reg_number']}}
						@else
							NA
						@endif
					</th>
				</tr>
			</table>
		</div>
		<h3>Pickup / Drop Location Details</h3>
		<div class="invoice-box" style="margin-top: 20px;">
			<table width="100" style="width: 100%">
				<tr class="heading">
					<td>Pickup Location</td>
					<th>
						@if(isset($booking['pickup_location']) && !is_null($booking['pickup_location']))
							{{$booking['pickup_location']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Pickup Location</td>
					<th>
						@if(isset($booking['drop_location']) && !is_null($booking['drop_location']))
							{{$booking['drop_location']}}
						@else
							NA
						@endif
					</th>
				</tr>
				@if(isset($booking['ride_type']) && !is_null($booking['ride_type']) && $booking['ride_type'] == 1 && $booking['ride_type'] == 3)
					<tr class="heading">
						<td>Drop State</td>
						<th>
							@if(isset($drop_state) && !is_null($drop_state))
								{{$drop_state}}
							@else
								NA
							@endif
						</th>
					</tr>
					<tr class="heading">
						<td>Drop City</td>
						<th>
							@if(isset($drop_city) && !is_null($drop_city))
								{{$drop_city}}
							@else
								NA
							@endif
						</th>
					</tr>
				@endif
			</table>
		</div>
		<h3>Driver Details</h3>
		<div class="invoice-box" style="margin-top: 20px;">
			<table width="100" style="width: 100%">
				<tr class="heading">
					<td style="vertical-align: middle">Driver Image</td>
					<th>
						@if(isset($driver_data['profile_picture']) && !is_null($driver_data['profile_picture']))
							<?php 
							$driver_path = public_path($driver_data['profile_picture']);
							$driver_type = pathinfo($driver_path, PATHINFO_EXTENSION);
							$driver_datas = file_get_contents($driver_path);
							$driver_base64 = 'data:image/' . $driver_type . ';base64,' . base64_encode($driver_datas);
							?>
							<img src="{{$driver_base64}}" height="90" width="90" />
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Driver Name</td>
					<th>
						@if(isset($driver_data['name']) && !is_null($driver_data['name']))
							{{$driver_data['name']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Driver Phone Number</td>
					<th>
						@if(isset($driver_data['phone_number']) && !is_null($driver_data['phone_number']))
							{{$driver_data['phone_number']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Driver Email</td>
					<th>
						@if(isset($driver_data['email']) && !is_null($driver_data['email']))
							{{$driver_data['email']}}
						@else
							NA
						@endif
					</th>
				</tr>
			</table>
		</div>
		<h3>Payment Details ( Initial Fare ) </h3>
		<div class="invoice-box" style="margin-top: 20px;">
			<p style="font-weight:bold;">Note: If the trip kilometer exceeds the selected price kilometer, then additional charges will be applicable.</p>
			<table width="100" style="width: 100%">
				<tr class="heading">
					<td>Payment Type</td>
					<th>
						@if(isset($payment_data['payment_type']) && !is_null($payment_data['payment_type']))
							@if($payment_data['payment_type'] == 1)
								Cash On Drop
							@else
								Online Payment
							@endif
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Payment Method</td>
					<th>
						@if(isset($payment_data['payment_method']) && !is_null($payment_data['payment_method']))
							{{$payment_data['payment_method']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Payment Status</td>
					<th>
						@if(isset($payment_data['payment_status']) && !is_null($payment_data['payment_status']))
							<?php 
							if($payment_data['payment_status'] == 1){
								$status = '<label class="label label-success">Payment Success</label>';
							}elseif($payment_data['payment_status'] == 2){
								$status = '<label class="label label-warning">Payment Pending</label>';
							}elseif($payment_data['payment_status'] == 3){
								$status = '<label class="label label-danger">Payment Canceled</label>';
							}elseif($payment_data['payment_status'] == 4){
								$status = '<label class="label label-danger">Payment Failed</label>';
							}else{
								$status = '<label class="label label-success">NA</label>';
							}
							echo $status;
							?>
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Transaction ID</td>
					<th>
						@if(isset($payment_data['reference_id']) && !is_null($payment_data['reference_id']))
							{{$payment_data['reference_id']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Total Amount</td>
					<th>
						@if(isset($payment_data['total_amount']) && !is_null($payment_data['total_amount']))
							Rs {{$payment_data['total_amount']}}
						@else
							NA
						@endif
					</th>
				</tr>
				<tr class="heading">
					<td>Paid Amount</td>
					<th>
						@if(isset($payment_data['paid_amount']) && !is_null($payment_data['paid_amount']))
							Rs {{$payment_data['paid_amount']}}
						@else
							NA
						@endif
					</th>
				</tr>
			</table>
		</div>
		@if(isset($ride['is_over_km']) && !is_null($ride['is_over_km']) && $ride['is_over_km'] == 1)
			<div class="form-group form-group-default">
				<h3>Ride Time Exceed Charge </h3>
			</div>
			<div class="invoice-box" style="margin-top: 20px;">
				<table width="100" style="width: 100%">
					<tbody>
						<tr class="heading">
							<td>Ride Expected Time ( In Minutes )</td>
							<th>{{$booking['distance_minutes']}} Mins</th>
						</tr>
						<tr class="heading">
							<?php 
							$start_time = Carbon\Carbon::parse($ride['start_time']);
							$end_time = Carbon\Carbon::parse($ride['end_time']);
							$diffInMinutes = $start_time->diffInMinutes($end_time);    
							?>
							<td>Ride End Time ( In Minutes )</td>
							<th>{{$diffInMinutes}} Mins</th>
						</tr>
						<tr class="heading">
							<td>Extra Time ( In Minutes )</td>
							<th>{{$ride['over_km_minutes']}} Mins</th>
						</tr>
						<tr class="heading">
							<td>Extra Time Charge</td>
							<th>Rs {{$ride['over_km_amount']}} Mins</th>
						</tr>
					</tbody>
				</table>
			</div>
			<h3>Ride Time Exceed Payments</h3>
			<div class="invoice-box" style="margin-top: 20px;">
				<table width="100" style="width: 100%">
					<thead>
						<tr class="heading">
							<th>S.No</th>
							<th>Payment Amount</th>
							<th>Paid Amount</th>
							<th>Payment Status</th>
							<th>Payment Method</th>
							<th>Payment Reference Id</th>
						</tr>
					</thead>
					<tr class="heading">
						@if(isset($extra_charge_payments) && $extra_charge_payments->count() > 0)
							@foreach($extra_charge_payments as $charge_payment)
								<tr>
									<td>{{$loop->iteration}}</td>
									<td>
										@if(isset($charge_payment->total_amount) && !is_null($charge_payment->total_amount))
											Rs {{$charge_payment->total_amount}}
										@else
											NA
										@endif
									</td>
									<td>
										@if(isset($charge_payment->paid_amount) && !is_null($charge_payment->paid_amount))
											Rs {{$charge_payment->paid_amount}}
										@else
											NA
										@endif
									</td>
									<td>
										@if(isset($charge_payment->payment_status) && !is_null($charge_payment->payment_status))
											<?php 
											if($charge_payment->payment_status == 1){
												$status = '<label class="label label-success">Payment Success</label>';
											}elseif($charge_payment->payment_status == 2){
												$status = '<label class="label label-warning">Payment Pending</label>';
											}elseif($charge_payment->payment_status == 3){
												$status = '<label class="label label-danger">Payment Canceled</label>';
											}elseif($charge_payment->payment_status == 4){
												$status = '<label class="label label-danger">Payment Failed</label>';
											}else{
												$status = '<label class="label label-success">NA</label>';
											}
											echo $status;
											?>
										@else
											NA
										@endif
									</td>
									<td>
										@if(isset($charge_payment->payment_method) && !is_null($charge_payment->payment_method))
											{{$charge_payment->payment_method}}
										@else
											NA
										@endif
									</td>
									<td>
										@if(isset($charge_payment->reference_id) && !is_null($charge_payment->reference_id))
											{{$charge_payment->reference_id}}
										@else
											NA
										@endif
									</td>
								</tr>
							@endforeach
						@endif
					</tr>
				</table>
			</div>
		@endif
		<div class="invoice-box" style="margin-top: 20px;">
			<table>
				<tr class="details" style="margin-top:50px;font-weight:bold;">
					<td colspan="6" align="center">This is an electronically generated invoice</td>
				</tr>
			</table>
		</div>
	</body>
</html>