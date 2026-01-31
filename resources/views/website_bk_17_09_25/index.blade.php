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
<section class="tj-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="banner-caption">
                    <div class="banner-inner bounceInRight animated delay-2s">
                        <h2>Explore Hot Deals on Taxi Bookings Across Popular Cities!</h2>
                        <div class="banner-btns">
                            <a href="#book-now-form" class="btn-style-1">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                        </div>		
                    </div>
                </div>
            </div>		
        </div>
    </div>
</section>
<section class="tj-booking-frm" id="book-now-form">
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
                                        <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" @if(Auth::check()) value="{{Auth::user()->phone_number}}" @endif required data-msg-required="Please enter the phone number" />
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
<section class="tj-book-services">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-heading-style">
                    <h3>Get Booking in 3 Steps</h3>
                    <p>Lorem Ipsum passages, and more recently with desktop publishing</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="service-box">
                    <div class="icon-outer">
                        <span>01</span>
                        <i class="far fa-edit"></i>
                    </div>
                    <div class="service-caption">
                        <h3>Plan & Book </h3>
                        <p>Reserve your ride effortlessly with our intuitive booking system. Quick, simple, and hassle-free!</p>
                        <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="service-box">
                    <div class="icon-outer">
                        <span>02</span>
                        <i class="fas fa-taxi"></i>
                    </div>
                    <div class="service-caption">
                        <h3>Confirm Your Ride </h3>
                        <p>Receive prompt confirmation of your vehicle. All details will be ready for you in advance.</p>
                        <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="service-box">
                    <div class="icon-outer">
                        <span>03</span>
                        <i class="far fa-thumbs-up"></i>
                    </div>
                    <div class="service-caption">
                        <h3>Enjoy Your Trip </h3>
                        <p>Sit back and relax with {{Helper::siteName()}}. Our professional drivers and dependable service ensure a smooth journey.</p>
                        <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="tj-facts2">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-3">
                <div class="fact-outer">
                    <i class="far fa-smile"></i>
                    <div class="fact-desc">
                        <h3 class="fact-num">90</h3>
                        <strong>K</strong>
                        <span>Happy Clients</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="fact-outer">
                    <i class="fas fa-tachometer-alt"></i>
                    <div class="fact-desc">
                        <h3 class="fact-num">85</h3>
                        <strong>K</strong>
                        <span>Tidal Rides</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="fact-outer">
                    <i class="fas fa-user-circle"></i>
                    <div class="fact-desc">
                        <h3 class="fact-num">280</h3>
                        <span>Our Drivers</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="fact-outer">
                    <i class="far fa-map"></i>
                    <div class="fact-desc">
                        <h3 class="fact-num">105</h3>
                        <span>Branches</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- <section class="tj-cab-filter">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-heading-style">
                    <h3>Our Car Fleet</h3>
                </div>
                <nav class="cab-filter-nav">
                    <a href="#" data-filter="*" class="current">All</a>
                    <a href="#" data-filter=".audi">Audi</a>
                    <a href="#" data-filter=".benz">Benz</a>
                    <a href="#" data-filter=".bmw">BMW</a>
                    <a href="#" data-filter=".volvo">Volvo</a>
                    <a href="#" data-filter=".zetta">Zetta</a>
                </nav>
            </div>
            <div class="cab-filter">
                <div class="audi bmw zetta col-md-4 col-sm-4 col-xs-12">
                    <div class="cab-box">
                        <figure>
                            <img src="{{URL::asset('assets/images/isotope_img1.jpg')}}" alt=""/>
                        </figure>
                        <div class="cab-desc">
                            <strong class="cab-price">$190 <span>/ day</span></strong>
                            <h4>Mercedes Benz Z-Series</h4>
                            <ul class="cab-meta">
                                <li><i class="fas fa-taxi"></i>Luxery</li>
                                <li><i class="fas fa-user-circle"></i>2 Passengers</li>
                                <li><i class="fas fa-tachometer-alt"></i>5.6/100 MPG</li>
                            </ul>
                            <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
                <div class="benz zetta bmw volvo col-md-4 col-sm-4 col-xs-12">
                    <div class="cab-box">
                        <figure>
                            <img src="{{URL::asset('assets/images/isotope_img2.jpg')}}" alt=""/>
                        </figure>
                        <div class="cab-desc">
                            <strong class="cab-price">$230 <span>/ day</span></strong>
                            <h4>Mercedes Benz Sedan</h4>
                            <ul class="cab-meta">
                                <li><i class="fas fa-taxi"></i>Luxery</li>
                                <li><i class="fas fa-user-circle"></i>2 Passengers</li>
                                <li><i class="fas fa-tachometer-alt"></i>7.5/100 MPG</li>
                            </ul>
                            <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
                <div class="benz volvo audi zetta col-md-4 col-sm-4 col-xs-12">
                    <div class="cab-box">
                        <figure>
                            <img src="{{URL::asset('assets/images/isotope_img3.jpg')}}" alt=""/>
                        </figure>
                        <div class="cab-desc">
                            <strong class="cab-price">$160 <span>/ day</span></strong>
                            <h4>Mercedes Benz Van</h4>
                            <ul class="cab-meta">
                                <li><i class="fas fa-taxi"></i>Luxery</li>
                                <li><i class="fas fa-user-circle"></i>8 Passengers</li>
                                <li><i class="fas fa-tachometer-alt"></i>6.6/100 MPG</li>
                            </ul>
                            <a href="#">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<section class="tj-app">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-7">
                <div class="app-info">
                    <div class="tj-heading-style">
                        <h3>{{Helper::siteName()}}</h3>
                    </div>
         <<ul class="feature-list">
    <li><i class="fa fa-check" aria-hidden="true"></i>Book your ride in a flash, load your wallet, and hit the Delhi roads in style.</li>
    <li><i class="fa fa-check" aria-hidden="true"></i>Effortless booking with a thumb swipe and real-time pickup updates.</li>
    <li><i class="fa fa-check" aria-hidden="true"></i>Track your taxi’s arrival, distance, and fare with GPS magic on your app.</li>
    <li><i class="fa fa-check" aria-hidden="true"></i> Round-the-clock customer support for a hassle-free experience. We are here to help, anytime, anywhere!</li>
    <li><i class="fa fa-check" aria-hidden="true"></i> Go cashless with easy digital payments—all at the tap of a button.</li>
    <li><i class="fa fa-check" aria-hidden="true"></i> Choose from various vehicles to suit your travel needs, whether a solo trip or a group adventure.</li>
    {{-- <li class="webymom-line"></i> <span class="bold-text">Developed by</span> <a href="https://www.webymom.com" target="_blank" class="webymom-link">WEBYMOM</a></li>
    <li class="powered-by-line"></i> <span class="bold-text">Powered by</span> <a href="https://thirdvisionlogistics.in/" target="_blank" class="powered-by-link">Third Vision Logistics</a></li> --}}
</ul>

<!-- Add custom CSS for the new lines -->
<style>
    .webymom-line, .powered-by-line {
        font-size: 1.2em;
        margin-top: 10px;
        color: #555;
    }
    .webymom-line a, .powered-by-line a {
        color: #007bff;
        font-weight: bold;
    }
    .bold-text {
        font-weight: bold;
        font-size: 1.2em;
    }
    .webymom-link, .powered-by-link {
        color: #007bff;
    }
    .webymom-line i, .powered-by-line i {
        color: #28a745; /* Green color for the check icon */
    }
</style>

                       
                    </ul>
                    <div class="app-links"></div>
                </div>
            </div>
            <div class="col-md-6 col-sm-5">
                <div class="app-banner-wrap">
                    <div class="outer-circle">
                        <div class="inner-circle">
                            <div class="inner-circle2">
                                <img src="{{URL::asset('assets/images/mobile-app-img.png')}}" alt=""/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- <section class="tj-team">
    <div class="container">
        <div class="row">
            <div class="tj-heading-style">
                <h3>Our Drivers</h3>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/Abdul.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">Abdul Kadar Tayabali Dalayat</strong>
                        <span> Driver</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/Wajid.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">Wajad Ali Dhalayat</strong>
                        <span>Driver</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/team-img3.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">Dwayne Johnson</strong>
                        <span> Driver</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/team-img4.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">Fernandez</strong>
                        <span> Driver</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<section class="tj-clients">
    <div class="container">
        <div class="partners-list">
            <div class="partner-item">
                <a href="#"><img src="{{URL::asset('assets/images/client-logo1.png')}}" alt=""></a>
            </div>
            <div class="partner-item">
                <a href="#"><img src="{{URL::asset('assets/images/client-logo2.png')}}" alt=""></a>
            </div>
            <div class="partner-item">
                <a href="#"><img src="{{URL::asset('assets/images/client-logo3.png')}}" alt=""></a>
            </div>
            <div class="partner-item">
                <a href="#"><img src="{{URL::asset('assets/images/client-logo4.png')}}" alt=""></a>
            </div>
            <div class="partner-item">
                <a href="#"><img src="{{URL::asset('assets/images/client-logo5.png')}}" alt=""></a>
            </div>
        </div>
    </div>
</section>
@if(isset($blog_lists) && $blog_lists->count() > 0)
    <section class="tj-news">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="tj-heading-style">
                        <h3>Latest Blogs</h3>
                        <p>Check Our Latest Blogs</p>
                    </div>
                </div>
                @foreach($blog_lists as $blog_list)
                    <div class="col-md-4 col-sm-6">
                        <div class="news-box">
                            <figure>
                                <a href="{{@route('website.blog-details-page',['slug'=>$blog_list->blog_slug])}}">
                                    @if(!is_null($blog_list->blog_featured_image))
                                        <img src="{{URL::asset($blog_list->blog_featured_image)}}" width="360" height="220" alt=""/>
                                    @else
                                        <img src="{{URL::asset('assets/images/news_img1.jpg')}}" alt=""/>
                                    @endif
                                </a>
                            </figure>
                            <div class="news-detail">
                                <a style="text-decoration: none;" href="{{@route('website.blog-details-page',['slug'=>$blog_list->blog_slug])}}">
                                    <h4>{{$blog_list->blog_title}}</h4>
                                </a>
                                <p>{{substr(strip_tags($blog_list->blog_description),0,100)}}...</p>
                                <ul>
                                    <li><i class="far fa-clock"></i> {{$blog_list->created_at->format('M d, Y')}}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
@section('script')
<script src="{{URL::asset('assets/js/moment.js')}}"></script> 
<script src="{{URL::asset('assets/js/bootstrap-datetimepicker.min.js')}}"></script> 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{URL::asset('assets/js/booking_home.js')}}"></script> 
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0')}}&libraries=places"></script>
<script>
    var RAZORPAY_KEY = "{{ env('RAZORPAY_KEY') }}";
</script>
@endsection