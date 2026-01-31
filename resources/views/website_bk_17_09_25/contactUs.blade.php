@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Contact Us</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Contact Us</li>
        </ul>
    </div>
</div>
<section class="tj-contact-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-heading-style">
                    <h3>Contact Us</h3>
                </div>
            </div>
            <div class="col-md-8 col-sm-8">
                <div class="form-holder">
                    <form action="{{@route('website.send-contact-request')}}"  method="POST" class="tj-contact-form" id="contact-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="inner-holder">
                                    <label for="name">Name</label>
                                    <input placeholder="Enter Your Name" name="name" value="{{old('name')}}" type="text" id="name" required data-msg-required="Please enter your name">
                                </div>
                                @error('name')
                                    <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 no-pad">
                                <div class="inner-holder">
                                    <label for="email">Email</label>
                                    <input placeholder="Enter Your Email" name="email" value="{{old('email')}}" type="email" id="email" required data-msg-required="Please enter your email">
                                </div>
                                @error('email')
                                    <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="inner-holder">
                                    <label for="subject">Subject</label>
                                    <input placeholder="Your Subject" name="subject" value="{{old('subject')}}" type="text" id="subject" required data-msg-required="Please enter the subject">
                                </div>
                                @error('subject')
                                    <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="inner-holder">
                                    <label for="message">Message</label>
                                    <textarea name="message" placeholder="Your Message" required data-msg-required="Please enter your message" id="message">{{old('message')}}</textarea>
                                </div>
                                @error('message')
                                    <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="inner-holder">
                                    <button class="btn-submit" type="submit" id="frm_submit_btn">Send Message <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="address-box">
                    <div class="add-info">
                        <span class="icon-map icomoon"></span>
                        <p>{{Helper::sitePhoneNumber()}}</p>
                    </div>
                    <div class="add-info">
                        <span class="icon-phone icomoon"></span>
                        <p>
                            <a href="tel:{{Helper::sitePhoneNumber()}}">{{Helper::sitePhoneNumber()}}</a>
                            <a href="tel:{{Helper::sitePhoneNumberTwo()}}">{{Helper::sitePhoneNumberTwo()}}</a>
                        </p>
                    </div>
                    <div class="add-info">
                        <span class="icon-mail-envelope-open icomoon"></span>
                        <p>
                            <a href="mailto:{{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a>
                            <a href="mailto:{{Helper::siteEmailTwo()}}">{{Helper::siteEmailTwo()}}</a>
                        </p>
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
@section('script')
<script>
    $('#contact-form').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $("#frm_submit_btn").attr("disabled", true);
            $("#frm_submit_btn").text("Loading...");
            form.submit();
        }
    });
</script>
@endsection