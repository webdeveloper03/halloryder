@extends('layouts/website/app')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="{{URL::asset('assets/css/bootstrap-datetimepicker.min.css')}}" rel="stylesheet">
<style>
    .booking-frm label[for="shared"] {
        display: inline-block;
        font-family: 'Montserrat', sans-serif;
        font-size: 16px;
        line-height: 22px;
        color: #444444;
        text-transform: capitalize;
        margin-bottom: 30px;
        margin-right: 45px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
        right: 10px;
        width: 20px;
    }
    .select2-container .select2-selection--single {
        height: 100% !important;
        padding: 10px 15px;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #e8e8e8 !important;
    }
    .select2{
        width: 100%;
    }
</style>
@endsection
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Booking</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Booking</li>
        </ul>
    </div>
</div>
<section class="tj-booking-frm">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <div class="tj-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#point" data-toggle="tab">Ride Booking</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="point">
                        <form class="booking-frm" method="POST" id="ride-bform">
                            @csrf
                            <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
                            <input type="hidden" id="total_amount" name="total_amount" />
                            <input type="hidden" id="trip_id" name="trip_id" />
                            <input type="hidden" id="pickup_lat" name="pickup_lat" />
                            <input type="hidden" id="pickup_lan" name="pickup_lan" />
                            <div class="col-md-12 col-sm-12">
                                <div class="field-holder">
                                    <label for="one_way">
                                        <input type="radio" name="ride_type" id="one_way" required data-msg-required="Please select ride type" value="1">One Way
                                    </label>
                                    <label for="two_way">
                                        <input type="radio" name="ride_type" id="two_way" required data-msg-required="Please select ride type" value="2">Round Way
                                    </label>
                                    <label for="shared">
                                        <input type="radio" name="ride_type" id="shared" required data-msg-required="Please select ride type" value="3">Shared
                                    </label>
                                </div>
                                <span id="everything2"></span>
                            </div>
                            @if(!Auth::check())
                                <div class="col-md-12 col-sm-12">
                                    <strong>Contact Details</strong>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <label>Name</label>
                                        <input type="text" id="name" name="name" placeholder="Name" @if(Auth::check()) value="{{Auth::user()->name}}" @endif required data-msg-required="Please enter the name" />
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <label>Email</label>
                                        <input type="email" id="email" name="email" placeholder="Email" @if(Auth::check()) value="{{Auth::user()->email}}" @endif required data-msg-required="Please enter the email" />
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="field-holder">
                                        <label>Phone Number</label>
                                        <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" @if(Auth::check()) value="{{Auth::user()->phone_number}}" @endif required data-msg-required="Please enter the phone number" />
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-12 col-sm-12">
                                <strong>Picking Up</strong>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Pickup State</label>
                                    <select class="select2" id="select2" name="pickup_state" required data-msg-required="Please select pickup state">
                                        <option value="">Select</option>
                                        @if(isset($state_list) && $state_list->count() > 0)
                                            @foreach($state_list as $state)
                                                <option value="{{$state->id}}" data-state_name="{{$state->state_name}}">{{$state->state_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Pickup City</label>
                                    <select class="select2" id="pickup_city" name="pickup_city" required data-msg-required="Please select pickup city">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 pickup_section_div" style="margin-top: 20px;">
                                <div class="field-holder">
                                    <label>Pickup Address</label>
                                    <input type="text" name="pickup_address" placeholder="Pickup Address" id="pickup_address_elem" required data-msg-required="Please select enter the pickup address">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 pickup_section_div">
                                <div class="field-holder">
                                    <label>Pickup Timing</label>
                                    <input type="text" name="pickup_time" placeholder="Pickup Time" id="pickup_time_elem" required data-msg-required="Please select enter the pickup time">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12" style="margin-top: 20px;">
                                <strong>Drop Off</strong>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Drop State</label>
                                    <select class="select2" id="drop_state" name="drop_state" required data-msg-required="Please select drop state">
                                        <option value="">Select</option>
                                        @if(isset($state_list) && $state_list->count() > 0)
                                            @foreach($state_list as $state)
                                                <option value="{{$state->id}}" data-state_name="{{$state->state_name}}">{{$state->state_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Drop City</label>
                                    <select class="select2" id="drop_city" name="drop_city" required data-msg-required="Please select drop city">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 per_seat hide" style="margin-top: 20px;">
                                <div class="field-holder">
                                    <label>Seat Count</label>
                                    <input type="text" name="seats_count" placeholder="Enter Seat Count" id="per_seat_elem" data-msg-required="Please select enter the seat count">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12"style="margin-top: 20px">
                                <p class="ride-terms">I understand and agree with the <a href="#">Terms</a> of Service and Cancellation </p>
                                <label for="book_terms">
                                    <input name="book_terms" id="book_terms" type="checkbox" required data-msg-required="Please select pickup time">
                                </label>
                                <span id="book_terms_error"></span>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <button type="submit" class="book-btn">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="booking-summary">
                    <h3>Booking Summary</h3>
                    <div class="journey-info" style="margin-top: 20px">
                        <h4	class="service_type">Select Service Type</h4>
                    </div>
                    <ul class="service-info">
                        <li><span>From: </span>
                            <div class="startup_loc info-outer">
                                Enter Startup Location
                            </div>
                        </li>
                        <li><span>To: </span>
                            <div class="end_loc info-outer">
                                Enter Destination
                            </div>
                        </li>
                    </ul>
                    <div class="journey-info price_info hide">
                        <h4>Price Info</h4>
                    </div>
                    <ul class="service-info price_info hide">
                        <li class="per_seats_li hide">
                            <span>Per Seat: </span>
                            <div class="per_seats_price info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span>Total: </span>
                            <div class="ride_total info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span>Sub Total: </span>
                            <div class="ride_sub_total info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                    </ul>
                    <div class="journey-info driver_info hide">
                        <h4>Driver & Car Info</h4>
                    </div>
                    <ul class="service-info driver_info hide">
                        <li>
                            <span>Driver Name: </span>
                            <div class="driver_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Driver Image: </span>
                            <div class="driver_image info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Type: </span>
                            <div class="car_type_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Name: </span>
                            <div class="car_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Reg.No: </span>
                            <div class="car_reg_no info-outer">
                                NA
                            </div>
                        </li>
                    </ul>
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
                        <p>Our commitment to you: find the best rates for shared taxis, one-way, and round-trip journeys, ensuring your travel is both economical and efficient</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon2.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>24/7 Customer Care</strong>
                        <p>We're here for you around the clock, with dedicated support to assist you in booking your ride and ensuring your journey with us is smooth and hassle-free.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon3.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>Easy Bookings</strong>
                        <p>Booking your ride with us is simple and quick. Our intuitive platform ensures a seamless experience from start to finish, making your travel plans effortless.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script src="{{URL::asset('assets/js/moment.js')}}"></script> 
<script src="{{URL::asset('assets/js/bootstrap-datetimepicker.min.js')}}"></script> 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{URL::asset('assets/js/booking.js')}}"></script> 
<script>
    var RAZORPAY_KEY = "{{ env('RAZORPAY_KEY') }}";
</script>
@endsection