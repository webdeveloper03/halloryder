@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Update Password</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Update Password</li>
        </ul>
    </div>
</div>
<section class="tj-register">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#register" data-toggle="tab">Update Password</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active blog-item" id="register">
                        <div class="col-md-3 col-sm-3"></div>
                        <div class="col-md-6 col-sm-6">
                            <form class="login-frm" id="login-frm" style="max-width:inherit;width:100%" action="{{@route('user.update-forgot-password')}}" method="POST">
                                <h4 class="text-center">Update Password</h4>
                                @csrf
                                <input type="hidden" id="email" name="email" value="{{$user->email}}">
                                <div class="field-holder mt-3">
                                    <span class="far fa-envelope"></span>
                                    <input type="password" name="new_password" id="new_password" placeholder="Enter your Password">
                                    @error('new_password')
                                        <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="field-holder mt-3">
                                    <span class="far fa-envelope"></span>
                                    <input type="password" name="confirm_password" placeholder="Enter your Confirm Password">
                                    @error('confirm_password')
                                        <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <button type="submit" class="reg-btn">Submit <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                            </form>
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
    $('#login-frm').validate({
        rules: {
            new_password:{
                required:true,
            },
            confirm_password : {
                required : true,
                equalTo:'#new_password'
            }
        },
        messages: {
            new_password:{
                required: 'Please enter the password',
            },
            confirm_password:{
                required: 'Please enter the confirm password',
            }
        },
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $(".reg-btn").attr("disabled", true);
            $(".reg-btn").text("Loading...");
            form.submit();
        }
    });
</script>
@endsection