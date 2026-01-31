@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Change Password</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Change Password</li>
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
                        <form class="account-frm" id="password_form" action="{{@route('user.update-password')}}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="col-md-4 col-sm-4">
                                <div class="account-field">
                                    <label>Old Password</label>
                                    <span class="fas fa-lock"></span>
                                    <input type="password" name="currentpassword" id="currentpassword" placeholder="Password">
                                    @error('currentpassword')
                                        <div class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="account-field">
                                    <label>New Password</label>
                                    <span class="fas fa-lock"></span>
                                    <input type="password" name="newpassword" id="newpassword" placeholder="Password">
                                    @error('newpassword')
                                        <div class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="account-field">
                                    <label>Confirm Password</label>
                                    <span class="fas fa-lock"></span>
                                    <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Password">
                                    @error('confirmpassword')
                                        <div class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="save-btn">Save <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                            </div>
                        </form>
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
<script>
    $('#password_form').validate({
        rules: {
            currentpassword: {
                required: true,
                remote: {
                    url: '{{@route("user.check-old-password")}}',
                    type: "post"
                }
            },
            newpassword:{
                required:true,
            },
            confirmpassword:{
                required:true,
                equalTo:"#newpassword",
            }
        },
        messages: {
            currentpassword: {
                required: 'Please enter the current password',
                remote: "Please enter the correct password"
            },
            newpassword:{
                required:'Please enter the new password',
            },
            confirmpassword:{
                required:'Please enter the confirm password',
            }
        },
        errorElement: 'div',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $(".save-btn").attr("disabled", true);
            $(".save-btn").text("Loading...");
            form.submit();
        }
    });
</script>
@endsection