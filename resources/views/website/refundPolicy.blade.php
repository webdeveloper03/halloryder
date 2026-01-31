@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        <div class="p-3 shadow-sm rounded mt-3" style="border:1px solid #000;">
            <div class="blog-text">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="bounceInLeft animated delay-2s">
                            <div class="tj-heading-style">
                                <h3>Cancellation and Refund Policy</h3>
                            </div>
                            <p>Effective Date: [{{date('Y-m-d')}}]</p>
                
                            <h2>1. Introduction</h2>
                            <p>At {{Helper::siteName()}}, we strive to provide the best service to our customers. However, we understand that plans can change. This Cancellation and Refund Policy outlines the conditions under which cancellations and refunds can be made.</p>

                            <h2>2. Cancellation Policy</h2>
                            <h3>2.1 Customer-Initiated Cancellations</h3>
                            <p>Customers may cancel their bookings under the following conditions:</p>
                            <ul>
                                <li>Cancellations made more than 24 hours before the scheduled pick-up time will be fully refunded.</li>
                                <li>Cancellations made between 12 to 24 hours before the scheduled pick-up time will be refunded 50% of the booking amount.</li>
                                <li>Cancellations made less than 12 hours before the scheduled pick-up time will not be eligible for a refund.</li>
                            </ul>

                            <h3>2.2 {{Helper::siteName()}}-Initiated Cancellations</h3>
                            <p>In the rare event that {{Helper::siteName()}} needs to cancel a booking due to unforeseen circumstances, customers will be notified as soon as possible and will be offered either:</p>
                            <ul>
                                <li>A full refund of the booking amount, or</li>
                                <li>An option to reschedule the booking without any additional charges.</li>
                            </ul>

                            <h2>3. Refund Policy</h2>
                            <h3>3.1 Eligibility for Refunds</h3>
                            <p>Refunds are processed under the following conditions:</p>
                            <ul>
                                <li>Bookings cancelled by the customer as per the conditions outlined in section 2.1.</li>
                                <li>Bookings cancelled by {{Helper::siteName()}} as per the conditions outlined in section 2.2.</li>
                            </ul>

                            <h3>3.2 Refund Process</h3>
                            <p>To request a refund, customers should contact our customer service team at <a href="mailto:{{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a>. Refunds will be processed within 7-10 business days from the date of cancellation. The amount will be refunded to the original payment method used during booking.</p>

                            <h3>3.3 Non-Refundable Situations</h3>
                            <p>Refunds will not be issued in the following situations:</p>
                            <ul>
                                <li>Customer no-show at the scheduled pick-up time.</li>
                                <li>Incorrect or incomplete booking information provided by the customer.</li>
                                <li>Partial service availed by the customer (e.g., customer decides to end the trip early).</li>
                            </ul>

                            <h2>4. Contact Us</h2>
                            <p>If you have any questions or concerns about our Cancellation and Refund Policy, please contact us:</p>
                            <p >Email: <a href="mailto:{{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a></p>
                            <p>Phone: [{{Helper::sitePhoneNumber()}}]</p>
                            <p>We appreciate your understanding and cooperation.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection