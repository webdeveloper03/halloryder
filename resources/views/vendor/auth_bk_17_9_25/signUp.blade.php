@extends('layouts/website/app')
@section('css')
<style>
    .field-holder select{
        height: 50px;
    }
</style>
@endsection
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Vendor Sign Up</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Vendor Sign Up</li>
        </ul>
    </div>
</div>
<section class="tj-register">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#register" data-toggle="tab">Vendor Sign Up</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="register">
                        {{-- <div class="col-md-2 col-sm-3"></div> --}}
                        <div class="col-md-12 col-sm-6">
                            <form class="reg-frm" id="reg-frm" style="max-width:inherit;width:100%" enctype="multipart/form-data" action="{{@route('vendor.register-page')}}" method="POST">
                                @csrf
                                <input type="hidden" name="price_id" id="price_id">
                                <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
                                <input type="hidden" id="total_amount" name="total_amount" />
                                <input type="hidden" id="razorpay_payment_id" name="razorpay_payment_id" />
                                <div class="col-md-12 text-center" style="margin-bottom:30px;">
                                    <h3>Sign Up Into Your Account</h3>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <span class="far fa-user"></span>
                                        <input type="text" name="name" id="name" value="{{old('name')}}" placeholder="Enter your Name" required data-msg-required="Please enter the name">
                                        @error('name')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <span class="fas fa-mobile"></span>
                                        <input type="text" name="phone_number" id="phone_number" value="{{old('phone_number')}}" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" placeholder="Enter your Phone Number">
                                        @error('phone_number')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <span class="far fa-envelope"></span>
                                        <input type="email" name="email" id="email" value="{{old('email')}}" placeholder="Enter your Email Address" required data-msg-required="Please enter the email address">
                                        @error('email')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <textarea placeholder="Enter your Address" id="address" class="form-control" name="address" required data-msg-required="Please enter the address">{{old('address')}}</textarea>
                                        @error('address')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <select id="state_id" class="form-control" name="state_id" required data-msg-required="Please select the state">
                                            <option value="">Select State</option>
                                            @if(isset($state_lists) && $state_lists->count() > 0)
                                                @foreach($state_lists as $state_list)
                                                    <option value="{{$state_list->id}}" @if(old('state_id') == $state_list->id) selected @endif>{{$state_list->state_name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('state_id')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                @php
                                    $whr_city['state_id'] = old('state_id');
                                    $whr_city['city_status'] = 1;
                                    $city_lists = DB::table('cities')->where($whr_city)->get();
                                @endphp
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <select id="city_id" class="form-control" name="city_id" required data-msg-required="Please select the city">
                                            <option value="">Select City</option>
                                            @if(isset($city_lists) && $city_lists->count() > 0)
                                                @foreach($city_lists as $city_list)
                                                    <option value="{{$city_list->id}}" data-city_name="{{$city_list->city_name}}" @if(old('city_id') == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('city_id')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <span class="far fa-user"></span>
                                        <input type="text" placeholder="Enter your postal" id="postal" value="{{old('postal')}}" name="postal" required data-msg-required="Please enter the postal"/>
                                        @error('postal')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        {{-- <select id="city_pin_id" class="form-control" name="city_pin_id" required data-msg-required="Please select the pin code">
                                            <option value="">Select Pin Code</option>
                                            @if(isset($city_pin_codes) && $city_pin_codes->count() > 0)
                                                @foreach($city_pin_codes as $city_pin_code)
                                                    <option value="{{$city_pin_code->id}}" data-pin_code="{{$city_pin_code->pin_code}}" @if(old('city_pin_id') == $city_pin_code->id) selected @endif>{{$city_pin_code->pin_code}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('city_pin_id')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror --}}
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <span class="far fa-user"></span>
                                        <input type="text" placeholder="Enter your aadhar number" id="aadhar_number" value="{{old('aadhar_number')}}" name="aadhar_number" required data-msg-required="Please enter the aadhar number"/>
                                        @error('aadhar_number')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder" style="margin-bottom: 10px">
                                        <span class="far fa-user"></span>
                                        <input type="text" placeholder="Enter your pan number" id="pan_card" name="pan_card" value="{{old('pan_card')}}" required data-msg-required="Please enter the pan number"/>
                                        @error('pan_card')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <span>Aadhaar Document</span>
                                        <input type="file" style="margin-top: 10px;height:auto;padding:10px 12px;" class="form-control" id="aadhaar_document" accept="image/*,application/pdf" name="aadhaar_document" required data-msg-required="Please select the aadhaar document"/>
                                        @error('aadhaar_document')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <span>Pan Document</span>
                                        <input type="file" style="margin-top: 10px;height:auto;padding:10px 12px;" class="form-control"  id="pan_document" accept="image/*,application/pdf" name="pan_document" required data-msg-required="Please select the pan document"/>
                                        @error('pan_document')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6" style="margin-top: 10px">
                                    <div class="field-holder mt-3">
                                        <span class="fas fa-lock"></span>
                                        <input type="password" name="password" id="password" placeholder="Enter your Password">
                                        @error('password')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6" style="margin-top: 10px">
                                    <div class="field-holder">
                                        <span class="fas fa-lock"></span>
                                        <input type="password" name="password_confirmation" placeholder="Enter your Confirm Password">
                                        @error('password_confirmation')
                                            <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6 col-sm-6">
                                    <label for="terms">
                                        <input type="checkbox" name="terms" id="terms" required data-msg-required="Please accept the terms and conditions">
                                        I accept terms & conditions
                                        <p id="everything2"></p>
                                    </label>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-3"></div>
                                <div class="col-md-6 col-sm-6">
                                    <button type="submit" class="reg-btn">Signup <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-3"></div>
                                {{-- <button type="submit" class="facebook-btn">Login with Facebook <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button> --}}
                                <div class="col-md-6 col-sm-6">
                                    <button type="button" onclick="window.location.href='{{@route('vendor.login-page')}}'" class="google-btn">Already Have An Account</button>
                                </div>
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
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var RAZORPAY_KEY = "{{ env('RAZORPAY_KEY') }}";
</script>
<script>
    $.validator.addMethod("strictEmail", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
    }, "Please enter a valid email address with domain");
    $.validator.addMethod("indianPhone", function(value, element) {
        return this.optional(element) || /^[0-9]\d{9,10}$/.test(value);
    }, "Please enter a valid phone number");
    $('#reg-frm').validate({
        errorPlacement: function(error, element) {
            if (element.attr("name") == "terms") {
                    error.appendTo($("#everything2"));
                } else {
                    error.insertAfter(element)
                }
        },
        rules: {
            phone_number: {
                required: true,
                indianPhone: true
            },
            email: {
                required: true,
                strictEmail: true
            },
            password:{
                required:true,
            },
            password_confirmation : {
                required : true,
                equalTo:'#password'
            }
        },
        messages: {
            email: {
                required: 'Please enter the email address',
                email: 'Please enter the valid email address',
            },
            password:{
                required: 'Please enter the password',
            },
            password_confirmation:{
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
<script>
	$(document).on('change','#state_id',function(){
		$.ajax({
			url  : '{{@route("vendor.get-sign-up-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city_id').html(html);
			}
		});
	});
</script>
{{-- <script>
	$(document).on('change','#city_id',function(){
        $('.selected_city').text($(this).find("option:selected").text());
		$.ajax({
			url  : '{{@route("vendor.get-sign-up-pin-code")}}',
			type : 'POST',
			data : { city_id : $(this).val() },
			success : function(html){
				$('#city_pin_id').html(html);
                
			}
		});
	});
</script> --}}
@endsection