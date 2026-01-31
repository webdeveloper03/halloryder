@extends('layouts/website/app')
@section('css')
<style>
    .carousel-inner img{
        min-height: 400px;
        max-height:400px;
        min-width: 500px;
        max-width:500px;
    }
    @media screen and (max-width: 480px) {
        .carousel-inner img{
            min-height: 200px !important;
            max-height: 200px !important;
            min-width: 400px !important;
            max-width: 400px !important;
        }
    }
</style>
@endsection
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Booking View</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Booking View</li>
        </ul>
    </div>
</div>
<section class="tj-account-frm">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-tabs">
                    @include('layouts/user/includes/nav')
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="confirm_booking">
                        <a href="{{@route('user.booking-history-page')}}" class="btn btn-info" style="float: right;margin-top:15px;margin-right:20px;"><i class="fas fa-arrow-left" style="margin-right:10px"></i>Back</a>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4>Booking View</h4>
                            </div>
                            <?php 
                            $ride = null;
                            $driver = null;
                            $payment_details = null;
                            $car_details = null;
                            $car_type_details = null;
                            $pickup_state = null;
                            $pickup_city = null;
                            $drop_state = null;
                            $drop_city = null;
                            if(isset($booking->ride_details)){
                                $ride = $booking->ride_details;
                            }
                            if(isset($booking->payment_details)){
                                $payment_details = $booking->payment_details;
                            }
                            if(isset($booking->ride_details_data->driver_details) && !is_null($booking->ride_details_data->driver_details)){
                                $driver = $booking->ride_details_data->driver_details;
                            }
                            if(isset($booking->ride_details_data->car_details) && !is_null($booking->ride_details_data->car_details)){
                                $car_details = $booking->ride_details_data->car_details;
                            }
                            if(isset($booking->ride_details_data->car_type_details) && !is_null($booking->ride_details_data->car_type_details)){
                                $car_type_details = $booking->ride_details_data->car_type_details;
                            }
                            // echo '<pre>';
                            // print_r($car_type_details);
                            // echo '</pre>';
                            ?>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Ride Details</h4>
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    @if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
                                                        <tr>
                                                            <th>Ride ID</th>
                                                            <td>
                                                                @if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
                                                                    {{$ride->ride_uid}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <th>Ride Date</th>
                                                        <td>
                                                            @if(isset($booking->date) && !is_null($booking->date))
                                                                {{$booking->date}}
                                                            @else
                                                                NA
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    {{-- @if(isset($booking->booked_seats) && !is_null($booking->booked_seats) && $booking->booked_seats > 0)
                                                        <tr>
                                                            <th>Ride Booked Seats</th>
                                                            <td>@if(isset($booking->booked_seats) && !is_null($booking->booked_seats))
                                                                {{$booking->booked_seats}} Seats
                                                            @else
                                                                NA
                                                            @endif</td>
                                                        </tr>
                                                    @endif --}}
                                                    <tr>
                                                        <th>Pickup Location</th>
                                                        <td>{{$booking->pickup_location}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Drop Location</th>
                                                        <td>{{$booking->drop_location}}</td>
                                                    </tr>
                                                    @if(isset($ride->status) && !is_null($ride->status))
                                                        <tr>
                                                            <th>Ride Status</th>
                                                            <td>
                                                                <?php 
                                                                if(isset($booking->ride_details_data->driver_id) && !is_null($booking->ride_details_data->driver_id)){
                                                                    if(isset($ride->status) && !is_null($ride->status)){
                                                                        if($ride->status == 1){
                                                                            $status = '<label class="label label-warning text-white">Ride Confirmed</label>';
                                                                        }elseif($ride->status == 2){
                                                                            $status = '<label class="label label-success text-white">Ride Started</label>';
                                                                        }elseif($ride->status == 3){
                                                                            $status = '<label class="label label-success text-white">Ride Completed</label>';
                                                                        }elseif($ride->status == 4){
                                                                            $status = '<label class="label label-danger text-white">Ride Cancelled</label>';
                                                                        }else{
                                                                            $status = '<label class="label label-danger text-white">NA</label>';
                                                                        }
                                                                    }else{
                                                                        $status = '<label class="label label-danger text-white">NA</label>';
                                                                    }
                                                                }else{
                                                                    $status =  '<label class="label label-danger text-white">Ride Not Assigned</label>';
                                                                }
                                                                echo $status;    
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if(isset($ride->ride_start_otp) && !is_null($ride->ride_start_otp))
                                                        <tr>
                                                            <th>Ride Start OTP</th>
                                                            <td>{{$ride->ride_start_otp}}</td>
                                                        </tr>
                                                    @endif
                                                    @if(isset($ride->ride_end_otp) && !is_null($ride->ride_end_otp))
                                                        <tr>
                                                            <th>Ride End OTP</th>
                                                            <td>{{$ride->ride_end_otp}}</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @if(isset($payment_details) && !is_null($payment_details))
                                        <div class="col-md-12">
                                            <h4>Payment Details ( Initial Fare ) </h4>
                                            @if(isset($ride->ride_end_otp))
                                                <p class="text-warning" style="margin-top:10px;font-weight:bold;">Note: If the trip kilometer exceeds the selected price kilometer, then additional charges will be applicable.</p>
                                            @endif
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th>Payment Amount</th>
                                                            <td>
                                                                @if(isset($payment_details->total_amount) && !is_null($payment_details->total_amount))
                                                                    ₹ {{$payment_details->total_amount}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Paid Amount</th>
                                                            <td>
                                                                @if(isset($payment_details->paid_amount) && !is_null($payment_details->paid_amount))
                                                                    ₹ {{$payment_details->paid_amount}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Payment Status</th>
                                                            <td>
                                                                @if(isset($payment_details->payment_status) && !is_null($payment_details->payment_status))
                                                                    <?php 
                                                                    if($payment_details->payment_status == 1){
                                                                        $status = '<label class="label label-success">Payment Success</label>';
                                                                    }elseif($payment_details->payment_status == 2){
                                                                        $status = '<label class="label label-warning">Payment Pending</label>';
                                                                    }elseif($payment_details->payment_status == 3){
                                                                        $status = '<label class="label label-danger">Payment Canceled</label>';
                                                                    }elseif($payment_details->payment_status == 4){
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
                                                        </tr>
                                                        <tr>
                                                            <th>Payment Method</th>
                                                            <td>
                                                                @if(isset($payment_details->payment_method) && !is_null($payment_details->payment_method))
                                                                    {{$payment_details->payment_method}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Payment Reference Id</th>
                                                            <td>
                                                                @if(isset($payment_details->reference_id) && !is_null($payment_details->reference_id))
                                                                    {{$payment_details->reference_id}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                    @if(isset($ride->is_over_km) && !is_null($ride->is_over_km) && $ride->is_over_km == 1)
                                        <div class="col-md-12">
                                            <input type="hidden" id="total_amount" name="total_amount" @if(isset($ride->over_km_amount) && !is_null($ride->over_km_amount)) value="{{$ride->over_km_amount}}" @endif/>
                                            <input type="hidden" id="sub_total_amount" name="sub_total_amount" @if(isset($ride->over_km_amount) && !is_null($ride->over_km_amount)) value="{{$ride->over_km_amount}}" @endif/>
                                            <input type="hidden" id="ride_id" name="ride_id" @if(isset($ride->id) && !is_null($ride->id)) value="{{$ride->id}}" @endif />
                                            <input type="hidden" id="booking_id" name="booking_id" @if(isset($ride->booking_id) && !is_null($ride->booking_id)) value="{{$ride->booking_id}}" @endif />
                                            <h4>Ride Time Exceed Charge </h4>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th>Ride Expected Time ( In Minutes )</th>
                                                            <th>{{$ride->booking->distance_minutes}} Mins</th>
                                                        </tr>
                                                        <tr>
                                                            <?php 
                                                            $start_time = Carbon\Carbon::parse($ride->start_time);
                                                            $end_time = Carbon\Carbon::parse($ride->end_time);
                                                            $diffInMinutes = $start_time->diffInMinutes($end_time);    
                                                            ?>
                                                            <th>Ride End Time ( In Minutes )</th>
                                                            <th>{{$diffInMinutes}} Mins</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Extra Time ( In Minutes )</th>
                                                            <th>{{$diffInMinutes - $ride->booking->distance_minutes}} Mins</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Extra Time Charge</th>
                                                            <th>₹ {{$ride->over_km_amount}}</th>
                                                        </tr>
                                                        @if($ride->is_over_km_paid == 0)
                                                            <tr>
                                                                <th colspan="2" class="text-center">
                                                                    <a href="javascript:void(0);" onclick="makePayment();" class="btn btn-success">
                                                                        Pay ₹ {{$ride->over_km_amount}}
                                                                    </a>
                                                                </th>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                            <?php 
                                            $whr_pay['user_id'] = auth()->user()->id;
                                            $whr_pay['ride_id'] = $ride->id;
                                            $whr_pay['transaction_type'] = 2;
                                            $extra_charge_payments = DB::table('ride_payments')->where($whr_pay)->get();
                                            ?>
                                            <h4>Ride Time Exceed Payments </h4>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Payment Amount</th>
                                                            <th>Paid Amount</th>
                                                            <th>Payment Status</th>
                                                            <th>Payment Method</th>
                                                            <th>Payment Reference Id</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(isset($extra_charge_payments) && $extra_charge_payments->count() > 0)
                                                            @foreach($extra_charge_payments as $charge_payment)
                                                                <tr>
                                                                    <td>{{$loop->iteration}}</td>
                                                                    <td>
                                                                        @if(isset($charge_payment->total_amount) && !is_null($charge_payment->total_amount))
                                                                            ₹ {{$charge_payment->total_amount}}
                                                                        @else
                                                                            NA
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if(isset($charge_payment->paid_amount) && !is_null($charge_payment->paid_amount))
                                                                            ₹ {{$charge_payment->paid_amount}}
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
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                    @if(isset($driver) && !is_null($driver))
                                        <div class="col-md-12">
                                            <h4>Driver Details</h4>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        @if(isset($driver->profile_picture) && !is_null($driver->profile_picture))
                                                            <tr>
                                                                <th style="vertical-align: middle">Driver Profile</th>
                                                                <td>
                                                                    @if(isset($driver->profile_picture) && !is_null($driver->profile_picture))
                                                                        <img src="{{URL::asset($driver->profile_picture)}}" height="90" width="90" />
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        <tr>
                                                            <th>Driver Name</th>
                                                            <td>
                                                                @if(isset($driver) && !is_null($driver))
                                                                    {{$driver->name}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Driver Email</th>
                                                            <td>
                                                                @if(isset($driver) && !is_null($driver))
                                                                    {{$driver->email}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Driver Phone Number</th>
                                                            <td>
                                                                @if(isset($driver) && !is_null($driver))
                                                                    {{$driver->phone_number}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                    @if(isset($car_details) && !is_null($car_details))
                                        <div class="col-md-12">
                                            <h4>Vehicle Details</h4>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th>Vehicle Type</th>
                                                            <td>
                                                                @if(isset($car_details->car_type_data->type_name) && !is_null($car_details->car_type_data->type_name))
                                                                    {{$car_details->car_type_data->type_name}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th style="vertical-align: middle">Vehicle Model</th>
                                                            <td>
                                                                @if(isset($car_details->car_model) && !is_null($car_details->car_model))
                                                                    {{$car_details->car_model}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th style="vertical-align: middle">Vehicle Name</th>
                                                            <td>
                                                                @if(isset($car_details->car_name) && !is_null($car_details->car_name))
                                                                    {{$car_details->car_name}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th style="vertical-align: middle">Vehicle Seating Capacity</th>
                                                            <td>
                                                                @if(isset($car_details->car_capacity) && !is_null($car_details->car_capacity))
                                                                    {{$car_details->car_capacity}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th style="vertical-align: middle">Vehicle Image</th>
                                                            <td>
                                                                @if(isset($car_details->car_thumbnail) && !is_null($car_details->car_thumbnail))
                                                                    <img src="{{URL::asset($car_details->car_thumbnail)}}" class="img-rounded" height="90" width="90" />
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th style="vertical-align: middle">Vehicle Register No</th>
                                                            <td>
                                                                @if(isset($car_details->car_reg_number) && !is_null($car_details->car_reg_number))
                                                                    {{$car_details->car_reg_number}}
                                                                @else
                                                                    NA
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <?php 
                                            $car_photos = [];
                                            if(isset($car_details->car_photos) && !is_null($car_details->car_photos)){
                                                $car_photos = json_decode($car_details->car_photos,TRUE);
                                            }
                                            ?>
                                            @if(isset($car_photos) && is_array($car_photos) && count($car_photos) > 0)
                                                <div class="row">
                                                    <div class="col-md-12 text-center">
                                                        <div class="row">
                                                            <div class="col-md-3"></div>
                                                            <div class="col-md-6 text-center">
                                                                <div class="panel-group" id="accordion">
                                                                    <div class="panel panel-default">
                                                                        <div class="panel-heading">
                                                                            <a data-toggle="collapse" style="text-decoration: none" data-parent="#accordion" href="#collapse2">
                                                                                <h4 class="panel-title">
                                                                                    Vehicle Photos
                                                                                </h4>
                                                                            </a>
                                                                        </div>
                                                                        <div id="collapse2" class="panel-collapse collapse">
                                                                            <div class="panel-body">
                                                                                <div id="myCarousel" class="carousel slide" data-ride="carousel">
                                                                                    <ol class="carousel-indicators">
                                                                                        @foreach($car_photos as $car_photo)
                                                                                            @if($loop->first)
                                                                                                <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                                                                                            @else
                                                                                                <li data-target="#myCarousel" data-slide-to="1"></li>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </ol>
                                                                                    <div class="carousel-inner">
                                                                                        @foreach($car_photos as $car_photo)
                                                                                            @if($loop->first)
                                                                                                <div class="item active">
                                                                                                    <img src="{{URL::asset($car_photo)}}" alt="Los Angeles">
                                                                                                </div>
                                                                                            @else
                                                                                                <div class="item">
                                                                                                    <img src="{{URL::asset($car_photo)}}" alt="Los Angeles">
                                                                                                </div>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </div>
                                                                                    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                                                                                        <span class="glyphicon glyphicon-chevron-left"></span>
                                                                                        <span class="sr-only">Previous</span>
                                                                                    </a>
                                                                                    <a class="right carousel-control" href="#myCarousel" data-slide="next">
                                                                                        <span class="glyphicon glyphicon-chevron-right"></span>
                                                                                        <span class="sr-only">Next</span>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                @if(isset($ride->status) && !is_null($ride->status))
                                    <?php 
                                    $whr['ride_id'] = $ride->id;
                                    $whr['user_id'] = Auth::user()->id;
                                    $ride_review = DB::table('ride_reviews')->where($whr)->first();
                                    ?>
                                    @if($ride->status == 3)
                                        @if(is_null($ride_review))
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading">
                                                            Ride Review
                                                        </div>
                                                        <div class="panel-body">
                                                            <form id="review_frm" action="{{@route('user.booking-review-page')}}" enctype="multipart/form-data" method="POST">
                                                                @csrf
                                                                <input type="hidden" id="ride_id" name="ride_id" value="{{$ride->id}}" />
                                                                @if(isset($driver->id) && !is_null($driver->id))
                                                                    <input type="hidden" id="driver_id" name="driver_id" value="{{$driver->id}}" />
                                                                @endif
                                                                <input type="hidden" id="booking_id" name="booking_id" value="{{$booking->id}}" />
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label>Rating</label>
                                                                            <select class="form-control" id="rating" name="rating" required data-msg-required="Please select the rating">
                                                                                <option value="">Select</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                            </select>
                                                                        </div>
                                                                        @error('rating')
                                                                            <span class="text-danger" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label>Review</label>
                                                                            <textarea class="form-control" id="review" name="review" required data-msg-required="Please enter the review" placeholder="Review"></textarea>
                                                                        </div>
                                                                        @error('review')
                                                                            <span class="text-danger" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="col-md-12 text-center">
                                                                        <div class="form-group">
                                                                            <button class="btn btn-success review_frm_btn" type="submit" id="review_frm_btn">Submit</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading">
                                                            Your Ride Review
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Rating</label>
                                                                        <div style="display: flex">
                                                                            @for($i=1;$i<=5;$i++)
                                                                                @if ($i <= $ride_review->rating)
                                                                                    <i class="fa fa-star" style="color:#ffc600;margin:1px;"></i>
                                                                                @else
                                                                                    <i class="far fa-star" style="margin:1px;"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Review</label>
                                                                        <p>{{$ride_review->review}}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="tj-cal-to-action">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon1.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>Best Price Guaranteed</strong>
                        <p>A more recently with desktop softy  like aldus page maker.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon2.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>24/7 Customer Care</strong>
                        <p>A more recently with desktop softy  like aldus page maker.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon3.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>Easy Bookings</strong>
                        <p>A more recently with desktop softy  like aldus page maker.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $('#review_frm').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $(".review_frm_btn").attr("disabled", true);
            $(".review_frm_btn").text("Loading...");
            form.submit();
        }
    });
</script>
<script>
    function makePayment() {
        var amount = $('#total_amount').val();
        var sub_tot_amount = $('#sub_total_amount').val();
        var total_amount = amount * 100;
        var name = "{{ Auth::user()->name }}";
        var email = "{{ Auth::user()->email }}";
        var logo = null;
        var options = {
            "key": "{{ env('RAZORPAY_KEY') }}",
            "amount": total_amount,
            "currency": "INR",
            "name": name,
            "description": "Payment {{ config('app.name', 'Multi Cab') }}",
            "image": logo,
            "order_id": "",
            "modal": {
                "ondismiss": function(){
                    window.location.replace("{{ url('/user/booking-history/view/'.$booking_id) }}");
                }
            },
            "handler": function(response) {
                $.ajax({
                    url  : '{{@route("user.ride-extra-time-payment-page")}}',
                    type: 'POST',
                    data: { 
                        payment : 1, 
                        total_amount : amount,
                        sub_total_amount : sub_tot_amount,
                        razorpay_payment_id : response.razorpay_payment_id,
                        ride_id: $("#ride_id").val(),
                        booking_id: $("#booking_id").val(),
                    },
                    success: function(data) {
                        // window.location.href = data.redirect_url;
                        if(data.status === 'success')
                        {
                            Swal.fire({
                                title: "Success",
                                text: data.success,
                                icon: "success"
                            });
                            setTimeout(function() {
                                window.location.href = "{{ url('/user/booking-history/view/'.$booking_id) }}";
                            }, 5000);
                        }
                        else
                        {
                            Swal.fire({
                                title: "Sorry",
                                text: data.error,
                                icon: "error"
                            });
                            setTimeout(function() {
                                window.location.href = "{{ url('/user/booking-history/view/'.$booking_id) }}";
                            }, 5000);
                        }
                    },
                    statusCode: {
                        500: function() {
                            alert('SERVER ERROR');
                        }
                    }
                });
            },
            "prefill": {
                "name": name,
                "email": email,
            },
            "theme": {
                "color": "#F37254"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
</script>
@endsection