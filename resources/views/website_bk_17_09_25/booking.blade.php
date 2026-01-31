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
    .main-container 
    {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    }

    .main-container h2 
    {
    margin: 0 0 80px 0;
    color: #555;
    font-size: 30px;
    font-weight: 300;
    }

    .radio-buttons 
    {
    width: 100%;
    margin: 0 auto;
    text-align: center;
    }

    .custom-radio input 
    {
    display: none;
    }

    .radio-btn 
    {
    margin: 10px;
    width: 220px;
    height: 240px;
    border: 3px solid transparent;
    display: inline-block;
    border-radius: 10px;
    position: relative;
    text-align: center;
    box-shadow: 0 0 20px #c3c3c367;
    cursor: pointer;
    }

    .radio-btn > i {
    color: #ffffff;
    background-color: #FFDAE9;
    font-size: 20px;
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%) scale(2);
    border-radius: 50px;
    padding: 3px;
    transition: 0.5s;
    pointer-events: none;
    opacity: 0;
    }

    .radio-btn .hobbies-icon 
    {
    width: 150px;
    height: 150px;
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%);
    }
    .radio-btn .hobbies-icon img
    {
    display:block;
    width:100%;
    margin-bottom:20px;
    
    }
    .radio-btn .hobbies-icon i 
    {
    color: #FFDAE9;
    line-height: 80px;
    font-size: 60px;
    }

    .radio-btn .hobbies-icon h3 
    {
    color: #555;
    font-size: 18px;
    font-weight: 300;
    text-transform: uppercase;
    letter-spacing:1px;
    }

    .custom-radio input:checked + .radio-btn 
    {
    border: 2px solid #FFDAE9;
    }

    .custom-radio input:checked + .radio-btn > i 
    {
    opacity: 1;
    transform: translateX(-50%) scale(1);
    }
</style>
<style>
    .radio-group {
      display: flex;
      gap: 20px;
      flex-direction: row;
      flex-wrap: wrap;
    }

    .radio-option {
      width: 160px;
      height: 90px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      cursor: pointer;
      transition: border-color 0.3s, background-color 0.3s;
      text-align: center;
    }

    .radio-option input[type="radio"] {
      visibility: hidden;
    }

    .radio-option img {
      width: 50px;
      height: 50px;
      margin-bottom: 10px;
    }

    .radio-option span {
      font-size: 14px;
      color: #333;
    }

    .radio-option input[type="radio"]:checked + img {
      border: 2px solid #e41f07;
      border-radius: 50%;
      padding: 2px;
    }

    .radio-option input[type="radio"]:checked + img + span {
      font-weight: bold;
      color: #e41f07;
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
                        <li class="active"><a href="#point" data-toggle="tab">Book Now</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="point">
                        <form class="booking-frm" method="POST" id="ride-bform">
                            @csrf
                            <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
                            <input type="hidden" id="total_amount" name="total_amount" />
                            {{-- <input type="hidden" id="trip_id" name="trip_id" /> --}}
                            <input type="hidden" id="pickup_lat" name="pickup_lat" />
                            <input type="hidden" id="pickup_lan" name="pickup_lan" />
                            <input type="hidden" id="drop_lat" name="drop_lat" />
                            <input type="hidden" id="drop_lan" name="drop_lan" />
                            <input type="hidden" id="distance_km" name="distance_km" />
                            <input type="hidden" id="distance_meter" name="distance_meter" />
                            <input type="hidden" id="distance_seconds" name="distance_seconds" />
                            <input type="hidden" id="distance_minutes" name="distance_minutes" />
                            {{-- <div class="col-md-12 col-sm-12">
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
                            </div> --}}
                            <div class="col-md-12 col-sm-12 trip_section">
                                @if(isset($car_types) && count($car_types) > 0)
                                    <div class="radio-group mt-4">
                                        @foreach($car_types as $car_type)
                                        <div class="panel panel-body">
                                            <label class="radio-option">
                                                <input type="radio" type="radio" name="car_type" class="car_type"  required data-msg-required="Please select the vehicle type" value="<?=$car_type->id?>">
                                                @if(!is_null($car_type->type_image))
                                                    <img src="{{{asset($car_type->type_image)}}}" alt="{{$car_type->type_name}}">
                                                @else
                                                    <img src="{{{asset('assets/images/welcome-img.jpg')}}}" alt="{{$car_type->type_name}}">
                                                @endif
                                                <span class="fw-bold"><?=$car_type->type_name?></span>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-12 col-sm-12 ride_price_section"></div>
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
                            <div class="col-md-12 col-sm-12 pickup_section_div">
                                {{-- <p class="text-danger" style="font-weight:bold;">Free upto 5km from Pickup and drop city post that charges will applicable</p> --}}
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
                            <div class="col-md-12 col-sm-12 drop_section_div">
                                <strong>Drop Off</strong>
                            </div>
                            <div class="col-md-12 col-sm-12 drop_section_div">
                                <div class="field-holder">
                                    <label>Drop Address</label>
                                    <input type="text" name="drop_location" placeholder="Drop Address" id="drop_location_elem" required data-msg-required="Please select enter the drop address">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 per_seat hide">
                                <div class="field-holder">
                                    <span class="fas fa-chair"></span>
                                    <input type="text" name="seats_count" placeholder="Enter Seat Count" id="per_seat_elem" data-msg-required="Please select enter the seat count">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12"style="margin-top: 10px">
                                <p class="ride-terms">I understand and agree with the <a href="#">Terms</a> of Service and Cancellation </p>
                                <label for="book_terms">
                                    <input name="book_terms" id="book_terms" type="checkbox" required data-msg-required="Please accept the terms">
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
                            <div class="end_loc info-outer fw-bold">
                                Enter Destination
                            </div>
                        </li>
                    </ul>
                    <div class="journey-info price_info hide">
                        <h4>Initial Fare Info</h4>
                    </div>
                    <ul class="service-info price_info hide">
                        <li class="per_seats_li hide">
                            <span><strong>Per Seat: </strong></span>
                            <div class="per_seats_price info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span class="fw-bold"><strong>Sub Total: </strong></span>
                            <div class="ride_sub_total info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span class="fw-bold"><strong>Total: </strong></span>
                            <div class="ride_total info-outer">
                                ₹ 0.00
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