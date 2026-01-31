@extends('layouts/website/app')
@section('css')
<style>
    .highlight{
        color:red;
        font-weight: bold;
    }
    .tj-aboutus .about-info {
        width: 100%;
        float: left;
        padding: 50px 0 0;
    }
</style>
@endsection
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Terms and Conditions</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Terms and Conditions</li>
        </ul>
    </div>
</div>
<section class="tj-aboutus blog-item">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Terms and Conditions</h3>
                    </div>
                    <h2>1. Introduction</h2>
                    <p>Welcome to {{Helper::siteName()}}. These Terms and Conditions govern your use of our website and services. By accessing or using {{Helper::siteName()}}, you agree to comply with and be bound by these terms. If you do not agree with any part of these terms, please do not use our services.</p>
                    <h2>2. Services</h2>
                    <p>{{Helper::siteName()}} offers the following services:</p>
                    <ul>
                    <li>One-way trip bookings</li>
                    <li>Round trip bookings</li>
                    <li>Shared bookings</li>
                    <li>Taxi services</li>
                    <li>Online bookings and payments</li>
                    </ul>
                    <p>Drivers will be assigned to trips based on availability and booking details.</p>
                    <h2>3. User Obligations</h2>
                    <p>By using our services, you agree to:</p>
                    <ul>
                    <li>Provide accurate and complete information during the booking process.</li>
                    <li>Comply with all applicable laws and regulations.</li>
                    <li>Ensure payment details are valid and up-to-date.</li>
                    <li>Respect the assigned drivers and other passengers in shared bookings.</li>
                    </ul>
                    <h2>4. Booking and Payments</h2>
                    <h3>4.1 Booking</h3>
                    <ul>
                    <li>All bookings must be made through the {{Helper::siteName()}} website.</li>
                    <li>Booking confirmation will be provided via email.</li>
                    <li>For shared bookings, users may be paired with other passengers.</li>
                    </ul>
                    <h3>4.2 Payments</h3>
                    <ul>
                    <li>Payments must be made online through the payment gateway provided on the website.</li>
                    <li>Prices are subject to change based on market conditions and availability.</li>
                    <li>All payments are non-refundable, except as outlined in our cancellation policy.</li>
                    </ul>
                    <h2>5. Cancellation Policy</h2>
                    <ul>
                    <li>Users may cancel their bookings up to 24 hours before the scheduled trip for a partial refund (50% of the booking fee).</li>
                    <li>Cancellations made within 24 hours of the scheduled trip are non-refundable.</li>
                    <li>{{Helper::siteName()}} reserves the right to cancel bookings due to unforeseen circumstances. In such cases, a full refund will be provided.</li>
                    </ul>
                    <h2>6. Driver Assignment</h2>
                    <ul>
                    <li>Drivers are assigned based on availability and booking requirements.</li>
                    <li>Users will be informed of driver details prior to the trip.</li>
                    <li>{{Helper::siteName()}} ensures all drivers are licensed and qualified.</li>
                    </ul>
                    <h2>7. Limitation of Liability</h2>
                    <ul>
                    <li>{{Helper::siteName()}} is not liable for any indirect, incidental, or consequential damages arising from the use of our services.</li>
                    <li>We are not responsible for delays or cancellations due to factors beyond our control, such as weather conditions or traffic.</li>
                    </ul>
                    <h2>8. Privacy Policy</h2>
                    <p>We are committed to protecting your privacy. Please refer to our Privacy Policy for detailed information on how we collect, use, and protect your personal data.</p>
                    <h2>9. Amendments</h2>
                    <ul>
                    <li>{{Helper::siteName()}} reserves the right to amend these Terms and Conditions at any time. Users will be notified of any changes via email or through a notice on our website.</li>
                    <li>Continued use of our services after any changes constitutes acceptance of the new terms.</li>
                    </ul>
                    <h2>10. Governing Law</h2>
                    <p>These Terms and Conditions are governed by and construed in accordance with the laws of [Your Country/State]. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts in [Your Country/State].</p>
                    <h2>11. Contact Information</h2>
                    <p>For any questions or concerns regarding these Terms and Conditions, please contact us at:</p>
                    <p>Email: {{Helper::siteEmail()}}<br> Phone:{{Helper::sitePhoneNumber()}} <br> Address: Office number 106/107,first floor gurudatta building,opposite donbosco school, Near market Panaji Delhi pincode 403001</p>
                    <p>By using {{Helper::siteName()}}, you acknowledge that you have read, understood, and agree to these Terms and Conditions. Thank you for choosing {{Helper::siteName()}} for your transportation needs.</p>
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