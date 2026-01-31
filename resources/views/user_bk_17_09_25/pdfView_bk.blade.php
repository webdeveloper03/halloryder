<!DOCTYPE html>
<?php 
$ride = null;
if(isset($booking['ride_details']['ride_details'])){
	$ride = $booking['ride_details']['ride_details'];
}
?>
<html>
	<head>
		<meta charset="utf-8" />
		<title>{{ date('d-m-Y', strtotime($ride['created_at'])) }} - {{ $ride['ride_uid'] }}</title>

		<style>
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
		// $path = public_path('assets/img/logo/logo.png');
		// $type = pathinfo($path, PATHINFO_EXTENSION);
		// $data = file_get_contents($path);
		// $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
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
									{{-- <img src="{{ $base64 }}" alt="logo" style="min-height:110;min-width:110px;max-height:110;max-width:110px;margin-top:30px;"  /> --}}
								</td>
								<td>
									Invoice #:  {{ $ride['ride_uid'] }}<br />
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
				<tr class="heading">
					<td>Ride ID</td>
					<td>Ride Type</td>
					<td>Ride Status</td>
					<td>Seats</td>
                    <td colspan="4"></td>
				</tr>
				<tr class="details">
					<td>
                        @if(isset($ride['ride_uid']) && !is_null($ride['ride_uid']))
                            {{$ride['ride_uid']}}
                        @else
                            NA
                        @endif
                    </td>
					<td>
                        @if(isset($ride['ride_type']) && !is_null($ride['ride_type']))
                            <?php 
                            if($ride['ride_type'] == 1){
                                $status = '<label class="badge badge-success text-white">One Way Ride</label>';
                            }elseif($ride['ride_type'] == 2){
                                $status = '<label class="badge badge-info text-white">Round Way Ride</label>';
                            }elseif($ride['ride_type'] == 3){
                                $status = '<label class="badge badge-primary text-white">Shared Booking Ride</label>';
                            }else{
                                $status = '<label class="badge badge-danger text-white">NA</label>';
                            }
                            echo $status;    
                            ?>
                        @else
                            NA
                        @endif
                    </td>
					<td>
                        @if(isset($ride['assign_status']) && !is_null($ride['assign_status']))
                            <?php 
                            if($ride['assign_status'] == 1){
                                $status = '<label class="badge badge-success text-white">Assigned</label>';
                            }elseif($ride['assign_status'] == 2){
                                $status = '<label class="badge badge-warning text-white">Not Assigned</label>';
                            }else{
                                $status = '<label class="badge badge-danger text-white">NA</label>';
                            }
                            echo $status;    
                            ?>
                        @else
                            NA
                        @endif
                            /
                        @if(isset($ride['ride_status']) && !is_null($ride['ride_status']))
                            <?php 
                            if($ride['ride_status'] == 1){
                                $status = '<label class="badge badge-success text-white">Ride Started</label>';
                            }elseif($ride['ride_status'] == 2){
                                $status = '<label class="badge badge-warning text-white">Ride Not Started</label>';
                            }elseif($ride['ride_status'] == 3){
                                $status = '<label class="badge badge-danger text-white">Ride Cancelled By User</label>';
                            }elseif($ride['ride_status'] == 4){
                                $status = '<label class="badge badge-danger text-white">No Driver Is Available</label>';
                            }elseif($ride['ride_status'] == 6){
                                $status = '<label class="badge badge-danger text-white">Ride Completed</label>';
                            }else{
                                $status = '<label class="badge badge-danger text-white">NA</label>';
                            }
                            echo $status;    
                            ?>
                        @else
                            NA
                        @endif
                    </td>
                    <td>
                        @if(isset($ride['seats_count']) && !is_null($ride['seats_count']))
                            {{$ride['seats_count']}}
                        @else
                            NA
                        @endif
                    </td>
                    <td colspan="4"></td>
				</tr>
                <?php 
                $pickup_state = null;
                $pickup_city = null;
                $drop_state = null;
                $drop_city = null;
                if(isset($booking['pickup_state_data']['state_name'])){
                    $pickup_state = $booking['pickup_state_data']['state_name'];
                }
                if(isset($booking['pickup_city_data']['city_name'])){
                    $pickup_city = $booking['pickup_city_data']['city_name'];
                }
                if(isset($booking['pickup_state_data']['state_name'])){
                    $drop_state = $booking['pickup_state_data']['state_name'];
                }
                if(isset($booking['drop_city_data']['city_name'])){
                    $drop_city = $booking['drop_city_data']['city_name'];
                }
                ?>
				<tr class="heading">
                    <td>Ride Date</td>
					<td>Ride Time</td>
                    <td>Pickup State / City</td>
					<td>Drop State / City</td>
                    <td colspan="6"></td>
				</tr>
				<tr class="details">
                    <td>
                        @if(isset($ride['ride_date']) && !is_null($ride['ride_date']))
                            {{$ride['ride_date']}}
                        @else
                            NA
                        @endif
                    </td>
					<td>
                        @if(isset($ride['ride_time']) && !is_null($ride['ride_time']))
                            {{date('h:s A',strtotime($ride['ride_time']))}}
                        @else
                            NA
                        @endif
                    </td>
					<td>{{$pickup_state}}/{{$pickup_city}}</td>
					<td>{{$drop_state}}/{{$drop_city}}</td>
                    <td colspan="6"></td>
				</tr>
                <?php 
                $driver_data =  null;
				if(isset($booking['ride_details']['trip_details']['driver_details']) && !is_null($booking['ride_details']['trip_details']['driver_details'])){
					$driver_data = $booking['ride_details']['trip_details']['driver_details'];
				}
                ?>
				<tr class="heading">
					<td>Driver Image</td>
					<td>Driver Name</td>
					<td>Driver Phone Number</td>
                    <td colspan="5"></td>
				</tr>
				<tr class="details">
					
					<td>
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
                    </td>
                    <td>
                        @if(isset($driver_data['name']) && !is_null($driver_data['name']))
                            {{$driver_data['name']}}
                        @else
                            NA
                        @endif
                    </td>
					<td>
                        @if(isset($driver_data['phone_number']) && !is_null($driver_data['phone_number']))
                            {{$driver_data['phone_number']}}
                        @else
                            NA
                        @endif
                    </td>
                    <td colspan="5"></td>
				</tr>
				<?php 
				$payment_data = null;
				if(isset($booking['ride_details']['ride_details']['payment_details']) && !is_null($booking['ride_details']['ride_details']['payment_details'])){
					$payment_data = $booking['ride_details']['ride_details']['payment_details'];
				}
				?>
				<tr class="heading">
					<td>Payment Method</td>
					<td>Payment Status</td>
					<td>Transaction ID</td>
					<td colspan="5"></td>
				</tr>
				<tr class="details">
					<td>{{ ucwords(str_replace('_',' ',$payment_data['payment_method'])) }}</td>
					<td>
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
                    </td>
					<td style="max-width: 10px;min-widht:10px;overflow-wrap: break-word;">{{ (isset($payment_data['reference_id']) && !is_null($payment_data['reference_id'])) ? $payment_data['reference_id'] : 'NA' }}</td>
					<td colspan="5"></td>
				</tr>
				
				<tr>
					<td colspan="8">
						<table>
						    <?php 
						    $tax_amount =  0;
						    ?>
							<tr class="total">
								<td colspan="7"></td>
								<td>Total Amount : Rs {{ ( isset($payment_data['total_amount']) && !is_null($payment_data['total_amount']) ) ? $payment_data['total_amount'] : 0 }}</td>
							</tr>
							{{-- <tr class="total">
								<td colspan="7"></td>
								<td>Tax : Rs {{ $tax_amount }}</td>
							</tr> --}}
							<tr class="total">
								<td colspan="7"></td>
								<td>Paid Amount: Rs {{ ( isset($payment_data['total_amount']) && !is_null($payment_data['paid_amount']) ) ? $payment_data['paid_amount'] : 0 }}</td>
							</tr>
						</table>
					</td>
				<tr>
				<tr class="details" style="margin-top:50px;font-weight:bold;">
					<td colspan="6" align="center">This is an electronically generated invoice</td>
				</tr>
			</table>
		</div>
	</body>
</html>