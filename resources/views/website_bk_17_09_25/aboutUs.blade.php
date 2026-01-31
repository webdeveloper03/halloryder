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
        <h2>About Us</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">About Us</li>
        </ul>
    </div>
</div>
<section class="tj-aboutus blog-item">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <!--<h3>About Us</h3>-->
                    </div>
                    <h3>
                        Welcome to <a href="{{url('/')}}"> <span class="highlight"> {{Helper::siteName()}}</span> </a>, your premier transportation service in the beautiful state of Delhi. We provide reliable and comfortable travel solutions tailored to meet your needs. 
                    </h3>
                    
                    <!--<p>Welcome to <span class="highlight">{{Helper::siteName()}}</span>! We are a pioneering platform dedicated to transforming the way you travel. Our mission is to provide a reliable, convenient, and cost-effective transportation solution through shared taxi services. Whether you need a ride for a oneway trip or a round trip, {{Helper::siteName()}} is here to cater to all your travel needs.</p>-->
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Our Visionary Path</h3>
                    </div>
                    <p><a href="{{url('/')}}"> <span class="highlight"> {{Helper::siteName()}}</span> </a>comes with a clear vision: to redefine travel experiences in Delhi by providing safe, reliable, and customer-centric transportation services. They envision {{Helper::siteName()}} as the go-to choice for tourists and locals alike, offering hassle-free travel solutions that prioritize comfort, convenience, and affordability. Their goal is to enhance the overall travel experience in Delhi through innovation and exceptional service.</p>
                </div>
            </div>
            
            
            
               <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Epic Journey</h3>
                    </div>
                    <h4>Our journey began with a vision to transform the transportation landscape. Here are some key milestones.</h4>
                    <p>In 2023, Third Vision Logistics Pvt. Ltd. launched its first service offerings, focusing on local taxi services and small-scale logistics solutions. Investments were made in advanced fleet management systems and customer service platforms to enhance operational efficiency. The service portfolio expands to include long-haul transportation services for various industries.</p>
                    <p>In 2024, the company earns industry recognition for sustainability initiatives, including integrating hybrid and electric vehicles.
This same year, i.e. 2024 Third Vision Logistics surpasses 2500 completed rides or deliveries, marking significant market presence and customer trust.
</p>
                </div>
            </div>
            
            
               <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Our Mission and Core Beliefs</h3>
                    </div>
                    <h4>Our mission is to be the leading transportation solutions provider in Delhi. We are dedicated to:</h4>
                   <ul>
                       <li>	Ensuring customer satisfaction through punctuality, reliability, and personalized service.</li>
                       <li> Upholding the highest standards of safety and comfort for our passengers.</li>
                       <li> Supporting Delhi's tourism industry by promoting responsible travel practices and enhancing visitor experiences.</li>
                       <li> Fostering a positive work environment that values integrity, professionalism, and continuous improvement.</li>
                   </ul>
                </div>
            </div>
            
            
            
            
            
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>What We Offer</h3>
                    </div>
                    <p>{{Helper::siteName()}} offers a range of services designed to make your travel experience seamless:</p>
                    <ul>
                        <li><strong>Shared Taxis:</strong> Save on travel costs by sharing a ride with others heading in the same direction.</li>
                        <li><strong>Oneway Trips:</strong> Book a ride for a single journey with ease.</li>
                        <li><strong>Round Trips:</strong> Plan your entire trip with our round trip booking option.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Why Choose {{Helper::siteName()}}?</h3>
                    </div>
                    <p>{{Helper::siteName()}} offers a range of services designed to make your travel experience seamless:</p>
                    <ul>
                        <li><strong>Cost-Effective:</strong> Shared rides mean lower fares and more savings.</li>
                        <li><strong>Convenience:</strong> Our user-friendly platform makes booking a ride quick and easy.</li>
                        <li><strong>Sustainability:</strong> Fewer cars on the road lead to a greener environment.</li>
                        <li><strong>Reliability:</strong> We partner with professional drivers and reputable taxi services to ensure your safety and comfort.</li>
                    </ul>            
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Our Story</h3>
                    </div>
                    <p>{{Helper::siteName()}} was founded with a vision to revolutionize the way people travel. We recognized the need for a more affordable and sustainable transportation solution and set out to create a platform that connects travelers with shared taxis. Today, {{Helper::siteName()}} is proud to serve a growing community of satisfied customers who trust us for their travel needs.</p>         
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="bounceInLeft animated delay-2s">
                    <div class="tj-heading-style">
                        <h3>Book Your Ride Now</h3>
                    </div>
                    <p>We invite you to experience the difference with {{Helper::siteName()}}. Whether you're exploring Delhi's stunning beaches, visiting historical landmarks, or attending business meetings, we are here to make your journey seamless and enjoyable. Contact us today at 
                    <a href="mailto: {{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a>
                    or book your ride online to discover why it is Delhi's trusted transportation partner.</p>
                    <!--<p>We invite you to join our community of smart travelers who value convenience, affordability, and sustainability. Whether you're commuting to work, heading to the airport, or exploring new destinations, {{Helper::siteName()}} is here to make your journey smoother and more enjoyable.</p>-->
                    <!--<p>Ready to experience the future of travel? Visit <a href="{{url('/')}}" target="_blank" class="cta">{{Helper::siteName()}}</a> and book your ride today!</p>-->
                    <!--<p>For more information, updates, and travel tips, follow us on social media and subscribe to our newsletter. Thank you for choosing {{Helper::siteName()}}!</p>-->
                    {{-- <p>Powered by   <a href="https://thirdvisionlogistics.in/" target="_blank"> <span class="highlight">third vision Logistics </span> </a>  </p> --}}
                
                </div> 
            </div>
        </div>
    </div>
</section>
@if(isset($testimonials) && $testimonials->count() > 0)
    <section class="tj-reviews">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="tj-heading-style">
                        <h3>Testimonials</h3>
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div id="testimonial-slider" class="reviews-slider">
                        @foreach($testimonials as $testimonial)
                            <div class="review-item">
                                <figure class="img-box">
                                    @if(!is_null($testimonial->image))
                                        <img src="{{URL::asset($testimonial->image)}}" height="90" alt="" />
                                    @else
                                        <img src="{{URL::asset('assets/images/download.png')}}" height="90" alt="" />
                                    @endif
                                </figure>
                                <div class="review-info">
                                    <strong>{{$testimonial->name}}</strong>
                                    <div class="review-quote">
                                        <p>{{$testimonial->comments}}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>	
            </div>
        </div>
    </section>
@endif
<section class="tj-team slideInLeft animated delay-3s hide">
    <div class="container">
        <div class="row">
            <div class="tj-heading-style">
                <h3>Our Drivers</h3>
                <p>Lorem Ipsum passages, and more recently with desktop publishing software like aldus</p>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/team-img1.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">John Martin</strong>
                        <span>Luxury Driver</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="member-box">
                    <figure class="member-img">
                        <img src="{{URL::asset('assets/images/team-img2.png')}}" alt=""/>
                        <div class="member-overlay">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </figure>
                    <div class="member-info">
                        <strong class="name">Paul Heyman</strong>
                        <span>Van Driver</span>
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
                        <span>Limo Driver</span>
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
                        <span>Suv Driver</span>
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