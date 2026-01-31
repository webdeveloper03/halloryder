@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>My Account</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">My Account</li>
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
                        <form class="account-frm" action="{{@route('user.update-profile')}}" enctype="multipart/form-data" id="account-frm" method="POST">
                            @csrf
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>Name</label>
                                    <span class="far fa-user"></span>
                                    <input type="text" name="name" value="{{Auth::user()->name}}" required data-msg-required="Please enter the name" required data-msg-required="Please enter the name" placeholder="Enter Name">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>Phone</label>
                                    <span class="icon-phone icomoon"></span>
                                    <input type="tel" name="phone_number" value="{{Auth::user()->phone_number}}" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" placeholder="Enter Phone Number">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>Email</label>
                                    <span class="far fa-envelope"></span>
                                    <input type="email" name="email" value="{{Auth::user()->email}}" placeholder="Enter Email id" required data-msg-required="Please enter the email">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>Profile Image</label>
                                    <input type="file" id="profile_picture" name="profile_picture" />
                                </div>
                                @if(isset(Auth::user()->profile_picture) && !is_null(Auth::user()->profile_picture))
                                    <img src="{{URL::asset(Auth::user()->profile_picture)}}" class="img-fluid" height="90" width="90" /><br />
                                @endif
                                <span class="limit">Maximum file size : 5MB </span>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>State</label>
                                    <select class="form-control" name="state" id="state" required data-msg-required="Please select the state">
                                        <option value="">Select State</option>
                                        @if(isset($states_list) && $states_list->count() > 0)
                                            @foreach($states_list as $states)
                                                <option value="{{$states->id}}" @if(Auth::user()->state == $states->id) selected @endif>{{$states->state_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="account-field">
                                    <label>City</label>
                                    <select class="form-control" name="city" id="city" required data-msg-required="Please select the city">
                                        <option value="">Select City</option>
                                        @if(isset($city_list) && $city_list->count() > 0)
                                            @foreach($city_list as $city)
                                                <option value="{{$city->id}}" @if(Auth::user()->city == $city->id) selected @endif>{{$city->city_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12" style="margin-top: 20px;">
                                <div class="account-field">
                                    <label>Address</label>
                                    <textarea id="address" name="address" placeholder="Address" required data-msg-required="Please enter the address">{{Auth::user()->address}}</textarea>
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
    $('#account-frm').validate({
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
<script>
	$(document).on('change','#state',function(){
		$.ajax({
			url  : '{{@route("user.profile-get-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city').html(html);
			}
		});
	});
</script>
@endsection