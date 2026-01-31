@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Login</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Login</li>
        </ul>
    </div>
</div>
<section class="tj-register">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#login" data-toggle="tab">Login</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active blog-item" id="login">
                        <div class="col-md-3 col-sm-3"></div>
                        <div class="col-md-6 col-sm-6">
                            <form class="login-frm" style="max-width:inherit;width:100%" id="login-frm" action="{{@route('user.authenticate-login')}}" method="POST">
                                @csrf
                                <div class="col-md-12 text-center">
                                    <h3>Login Into Your Account</h3>
                                </div>
                                <div class="clearfix"></div>
                                <div class="field-holder">
                                    <span class="far fa-envelope"></span>
                                    <input type="email" name="email" placeholder="Enter your Email Address">
                                    @error('email')
                                        <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="field-holder">
                                    <span class="fas fa-lock"></span>
                                    <input type="password" name="password" id="password" placeholder="Password">
                                    @error('password')
                                        <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <a href="{{@route('user.forgot-password-email-page')}}" class="forget-pass">Forget Password?</a>
                                <button type="submit" class="reg-btn">Login <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                {{-- <button type="submit" class="facebook-btn">Login with Facebook <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button> 
                                <button type="button" onclick="window.location.href='{{@route('user.google-sign-in-page')}}'" class="google-btn">Login with Google <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>--}}
                            </form>
                            <a href="{{@route('user.sign-up-page')}}" class="forget-pass">Don't Have An Account?</a>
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
            email: {
                required: true,
                email:true,
            },
            password:{
                required:true,
            }
        },
        messages: {
            email: {
                required: 'Please enter the email address',
                email: 'Please enter the valid email address',
            },
            password:{
                required: 'Please enter the password',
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