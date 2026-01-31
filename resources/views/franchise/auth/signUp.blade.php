@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="pt-30px pb-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        <form class="reg-frm" action="{{@route('franchise.register-page')}}" method="POST" id="reg-frm">
            <input type="hidden" name="price_id" id="price_id">
            <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
            <input type="hidden" id="total_amount" name="total_amount" />
            <input type="hidden" id="razorpay_payment_id" name="razorpay_payment_id" />
            @csrf
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Sign Up Into Your Account</h3>
            <div class="mb-3">
                <label class="form-label mb-1">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="name" name="name" value="{{old('name')}}" placeholder="Name" required data-msg-required="Please enter the name" />
                @error('name')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Phone Number  <span class="text-danger">*</span></label>
                <input type="number" class="form-control bg-transparent border border-dark" id="phone_number" name="phone_number" value="{{old('phone_number')}}" placeholder="Phone Number" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length &gt; this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" />
                @error('phone_number')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Email  <span class="text-danger">*</span></label>
                <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" value="{{old('email')}}" placeholder="Email" required data-msg-required="Please enter the email" />
                @error('email')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Address  <span class="text-danger">*</span></label>
                <textarea class="form-control bg-transparent border border-dark" id="address" name="address" placeholder="Address" required data-msg-required="Please enter the name">{{old('address')}}</textarea>
                @error('address')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">State  <span class="text-danger">*</span></label>
                <select id="state_id" class="form-control bg-transparent border border-dark" name="state_id" required data-msg-required="Please select the state">
                    <option value="">Select State</option>
                    @if(isset($state_master_lists) && $state_master_lists->count() > 0)
                        @foreach($state_master_lists as $state_master)
                            <option value="{{$state_master->id}}" @if(old('state_id') == $state_master->id) selected @endif>{{$state_master->state_name}}</option>
                        @endforeach
                    @endif
                </select>
                @error('state_id')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            @php
                $whr_city['state_id'] = old('state_id');
                $whr_city['city_status'] = 1;
                $cities_masters_lists = DB::table('cities_masters')->where($whr_city)->get();
            @endphp
            <div class="mb-3">
                <label class="form-label mb-1">City <span class="text-danger">*</span></label>
                <select id="city_id" class="form-control bg-transparent border border-dark" name="city_id" required data-msg-required="Please select the city">
                    <option value="">Select City</option>
                    @if(isset($cities_masters_lists) && $cities_masters_lists->count() > 0)
                        @foreach($cities_masters_lists as $cities_masters_list)
                            <option value="{{$cities_masters_list->id}}" data-city_name="{{$cities_masters_list->city_name}}" @if(old('city_id') == $cities_masters_list->id) selected @endif>{{$cities_masters_list->city_name}}</option>
                        @endforeach
                    @endif
                </select>
                @error('city_id')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Postal  <span class="text-danger">*</span></label>
                <input type="number" class="form-control bg-transparent border border-dark" id="postal" name="postal" value="{{old('postal')}}" placeholder="Postal" required data-msg-required="Please enter the pin code" />
                @error('postal')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Aadhaar Number  <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="aadhar_number" name="aadhar_number" value="{{old('aadhar_number')}}" placeholder="Aadhaar Number" required data-msg-required="Please enter the aadhaar number" />
                @error('aadhar_number')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Pan Card  <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="pan_card" name="pan_card" placeholder="Pan Card" value="{{old('pan_card')}}" required data-msg-required="Please enter the pan card" />
                @error('pan_card')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Aadhaar Document  <span class="text-danger">*</span></label>
                <input type="file" class="form-control bg-transparent border border-dark" id="aadhaar_document" name="aadhaar_document" accept="image/*,application/pdf" name="aadhaar_document" required data-msg-required="Please select the aadhaar document" />
                @error('aadhaar_document')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Pan Document  <span class="text-danger">*</span></label>
                <input type="file" class="form-control bg-transparent border border-dark" id="pan_document" accept="image/*,application/pdf" name="pan_document" required data-msg-required="Please select the pan document"/>
                @error('pan_document')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Password  <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="password" name="password" placeholder="Password" required data-msg-required="Please enter the password" />
                @error('password')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Confirm Password  <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required data-msg-required="Please enter the confirm password" />
                @error('password_confirmation')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Franchise Information</h3>
            <div class="mb-3">
                <label class="form-label mb-1">State  <span class="text-danger">*</span></label>
                <select id="fr_state_id" class="form-control bg-transparent border border-dark" name="fr_state_id" required data-msg-required="Please select the state">
                    <option value="">Select State</option>
                    @if(isset($state_lists) && $state_lists->count() > 0)
                        @foreach($state_lists as $state_list)
                            <option value="{{$state_list->id}}" @if(old('fr_state_id') == $state_list->id) selected @endif>{{$state_list->state_name}}</option>
                        @endforeach
                    @endif
                </select>
                @error('fr_state_id')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            @php
                $whr_city['state_id'] = old('fr_state_id');
                $whr_city['city_status'] = 1;
                $city_lists = DB::table('cities')->where($whr_city)->get();
            @endphp
            <div class="mb-3">
                <label class="form-label mb-1">City <span class="text-danger">*</span></label>
                <select id="fr_city_id" class="form-control bg-transparent border border-dark" name="fr_city_id" required data-msg-required="Please select the city">
                    <option value="">Select City</option>
                    @if(isset($city_lists) && $city_lists->count() > 0)
                        @foreach($city_lists as $city_list)
                            <option value="{{$city_list->id}}" data-city_name="{{$city_list->city_name}}" @if(old('fr_city_id') == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
                        @endforeach
                    @endif
                </select>
                @error('fr_city_id')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            @php
                $whr_city_pin['state_id'] = old('fr_state_id');
                $whr_city_pin['city_id'] = old('fr_city_id');
                $whr_city_pin['pin_code_status'] = 1;
                $city_pin_codes = DB::table('city_pin_codes')->where($whr_city_pin)->get();
            @endphp
            <div class="mb-3">
                <label class="form-label mb-1">City <span class="text-danger">*</span></label>
                <select id="city_pin_id" class="form-control bg-transparent border border-dark" name="city_pin_id" required data-msg-required="Please select the pin code">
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
                @enderror
            </div>
            <section class="pt-10px pb-30px bg-theme-yellow">
                <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Franchise Fees</h3>
                <div class="p-3 shadow-sm rounded" style="border: 1px solid #000;">
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">📡</span>
                        <strong>Select City and Pin Code</strong>
                        <span class="ms-auto text-danger fs-4">✔️</span>
                    </div>
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">📍</span>
                        <p class="mb-0"><strong>State&nbsp;:&nbsp;</strong> <span class="selected_state info-outer">Select State</span></p>
                    </div>
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">📍</span>
                        <p class="mb-0"><strong>City&nbsp;:&nbsp;</strong> <span class="selected_city info-outer">Select City</span></p>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="me-2">📍</span>
                        <p class="mb-0"><strong>Pin Code&nbsp;:&nbsp;</strong> <span class="selected_pin_code info-outer">Select Pin Code</span></p>
                    </div>
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">ℹ️</span>
                        <strong>Franchise Fees Info</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2" style="border-top: 1px solid #000;">
                        <span>Sub Total</span>
                        <span class="ride_sub_total">₹ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total Fare</span>
                        <span class="ride_total">₹ 0.00</span>
                    </div>
                </div>
            </section>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" required data-msg-required="Please accept the terms and conditions" name="terms" id="terms" />
                <label class="form-check-label" for="terms">
                    I understand and agree with the Terms of Service and Cancellation
                </label>
                <span class="text-danger" id="terms_error"></span>
            </div>
            <button type="submit" class="btn w-100 text-white font-21px reg-btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                Submit
            </button>
            <a href="{{@route('franchise.login-page')}}" class="btn w-100 text-white font-21px btn-success mt-3" style="font-weight: 500;padding: 12px;border-radius: 6px;">
                Already Have An Account
            </a>
        </form>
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
            $form = form;
            $.ajax({
                url  : '{{@route("franchise.get-franchise-price")}}',
                type : 'POST',
                data : { state_id : $('#fr_state_id').val(), city_id : $('#fr_city_id').val(), city_pin_id : $('#city_pin_id').val(), },
                success : function(data){
                    if(data.franchise_available){
                        if(data.price_id){
                            $('#price_id').val(data.price_id);
                        }
                        if(data.franchise_cost){
                            $('#sub_total_amount').val(data.franchise_cost);
                        }
                        if(data.franchise_cost){
                            $('#total_amount').val(data.franchise_cost);
                        }
                        $(".reg-btn").attr("disabled", true);
                        $(".reg-btn").text("Loading...");
                        make_payment();
                    }else{
                        Swal.fire({
                            title: "Sorry",
                            text: "Franchise not available!",
                            icon: "error"
                        });
                    }
                }
            });
        }
    });
</script>
<script>
    function make_payment() {
        Swal.fire({
            title: 'Please Wait!',
            html: 'Processing...',
            allowOutsideClick: false,
            showCancelButton: false,
            showConfirmButton: false,
            onBeforeOpen: () => {
                Swal.showLoading()
            },
        });
        var amount = $('#total_amount').val();
        var sub_tot_amount = $('#sub_total_amount').val();
        var total_amount = amount * 100;
        var name = $('#name').val();
        var email = $('#email').val();
        var $_phone_number = $('#phone_number').val();
        var $price_id = $('#price_id').val();
        var logo = null;
        var options = {
            "key": RAZORPAY_KEY,
            "amount": total_amount,
            "currency": "INR",
            "name": name,
            "description": "Payment " + $("meta[name='site_name']").attr("content"),
            "image": logo,
            "order_id": "",
            "modal": {
                "ondismiss": function(){
                    window.location.replace("/franchise/sign-up");
                }
            },
            "handler": function(response) {
                $("#razorpay_payment_id").val(response.razorpay_payment_id);
                var form = $("#reg-frm")[0];
                // Create FormData
                var formData = new FormData(form);
                $.ajax({
                    type: 'POST',
                    url  : '/franchise/register',
                    // data: $('#reg-frm').serialize(),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        // console.log(data);
                        if(data.status === 'success'){
                            Swal.fire({
                                title: "Success",
                                text: data.success,
                                icon: "success"
                            });
                            setTimeout(function() {
                                swal.close();
                                window.location.href = '/franchise/sign-up';
                            }, 3000);
                        }else{
                            Swal.fire({
                                title: "Sorry",
                                text: data.error,
                                icon: "error"
                            });
                            setTimeout(function() {
                                swal.close();
                                window.location.href = "/franchise/sign-up";
                            }, 3000);
                        }
                    },
                    statusCode: {
                        500: function() {
                            Swal.fire({
                                title: "Sorry",
                                text: "SERVER ERROR",
                                icon: "error"
                            });
                            setTimeout(function() {
                                swal.close();
                                window.location.href = "/franchise/sign-up";
                            }, 3000);
                        } 
                    }
                });
            },
            "prefill": {
                "name": name,
                "email": email,
            },
            "theme": {
                "color": "#F37254"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
</script>
<script>
	$(document).on('change','#state_id',function(){
		$.ajax({
			url  : '{{@route("franchise.get-sign-up-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#city_id').html(html);
			}
		});
	});
</script>
<script>
	$(document).on('change','#fr_state_id',function(){
        $('.selected_state').text($(this).find("option:selected").text());
		$.ajax({
			url  : '{{@route("franchise.get-franchise-city")}}',
			type : 'POST',
			data : { state_id : $(this).val() },
			success : function(html){
				$('#fr_city_id').html(html);
			}
		});
	});
</script>
<script>
	$(document).on('change','#fr_city_id',function(){
        $('.selected_city').text($(this).find("option:selected").text());
		$.ajax({
			url  : '{{@route("franchise.get-sign-up-pin-code")}}',
			type : 'POST',
			data : { city_id : $(this).val() },
			success : function(html){
				$('#city_pin_id').html(html);
                
			}
		});
	});
</script>
<script>
	$(document).on('change','#city_pin_id',function(){
        $('.selected_pin_code').text($(this).find("option:selected").text());
		$.ajax({
            url  : '{{@route("franchise.get-franchise-price")}}',
            type : 'POST',
            data : { state_id : $('#fr_state_id').val(), city_id : $('#fr_city_id').val(), city_pin_id : $('#city_pin_id').val(), },
            success : function(data){
                if(data.franchise_available){
                    if(data.price_id){
                        $('#price_id').val(data.price_id);
                    }
                    if(data.franchise_cost){
                        $('#sub_total_amount').val(data.franchise_cost);
                    }
                    if(data.franchise_cost){
                        $('#total_amount').val(data.franchise_cost);
                    }
                     $('.ride_total').text('₹ '+data.franchise_cost);
                        $('.ride_sub_total').text('₹ '+data.franchise_cost);
                    $('.price_info').removeClass('hide');
                    $('.reg-btn').attr('disabled',false);
                }else{
                    Swal.fire({
                        title: "Sorry",
                        text: "Franchise not available!",
                        icon: "error"
                    });
                    $('.reg-btn').attr('disabled',true);
                    $('#total_amount').val(0);
                    $('#sub_total_amount').val(0);
                    $('.ride_total').text('₹ 0.00');
                    $('.ride_sub_total').text('₹ 0.00');
                    $('.price_info').addClass('hide');
                }
            }
        });
	});
</script>
@endsection