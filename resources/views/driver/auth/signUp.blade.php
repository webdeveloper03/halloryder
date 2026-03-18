@extends('layouts/website/app')
@section('content')

<style>
    header, nav, .navbar, .site-header {
        display: none !important;
    }
</style>

<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="pt-30px pb-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        <form class="reg-frm" action="{{@route('driver.register-page')}}" method="POST" id="reg-frm">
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
                <label class="form-label mb-1">Phone Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control bg-transparent border border-dark" id="phone_number" name="phone_number" value="{{old('phone_number')}}" placeholder="Phone Number" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" />
                @error('phone_number')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" value="{{old('email')}}" placeholder="Email" required data-msg-required="Please enter the email" />
                @error('email')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Address <span class="text-danger">*</span></label>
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
            @php
                $whr_city['state_id'] = old('state_id');
                $whr_city['city_status'] = 1;
                $city_lists = DB::table('cities_masters')->where($whr_city)->get();
            @endphp
            <div class="mb-3">
                <label class="form-label mb-1">City <span class="text-danger">*</span></label>
                <select id="city_id" class="form-control bg-transparent border border-dark" name="city_id" required data-msg-required="Please select the city">
                    <option value="">Select City</option>
                    @if(isset($city_lists) && $city_lists->count() > 0)
                        @foreach($city_lists as $city_list)
                            <option value="{{$city_list->id}}" @if(old('city_id') == $city_list->id) selected @endif>{{$city_list->city_name}}</option>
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
                <label class="form-label mb-1">Postal <span class="text-danger">*</span></label>
                <input type="number" class="form-control bg-transparent border border-dark" id="postal" name="postal" value="{{old('postal')}}" placeholder="Postal" required data-msg-required="Please enter the postal" />
                @error('postal')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Aadhaar Number <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="aadhar_number" name="aadhar_number" value="{{old('aadhar_number')}}" placeholder="Aadhaar Number" required data-msg-required="Please enter the aadhaar number" />
                @error('aadhar_number')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Pan Card <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="pan_card" name="pan_card" placeholder="Pan Card" value="{{old('pan_card')}}" required data-msg-required="Please enter the pan card" />
                @error('pan_card')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Aadhaar Document <span class="text-danger">*</span></label>
                <input type="file" class="form-control bg-transparent border border-dark" id="aadhaar_document" name="aadhaar_document" accept="image/*,application/pdf" name="aadhaar_document" required data-msg-required="Please select the aadhaar document" />
                @error('aadhaar_document')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Pan Document <span class="text-danger">*</span></label>
                <input type="file" class="form-control bg-transparent border border-dark" id="pan_document" accept="image/*,application/pdf" name="pan_document" required data-msg-required="Please select the pan document"/>
                @error('pan_document')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="password" name="password" placeholder="Password" required data-msg-required="Please enter the password" />
                @error('password')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required data-msg-required="Please enter the confirm password" />
                @error('password_confirmation')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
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
            <a href="{{@route('driver.login-page')}}" class="btn w-100 text-white font-21px btn-success mt-3" style="font-weight: 500;padding: 12px;border-radius: 6px;">
                Already Have An Account
            </a>
        </form>
    </div>
</section>
@endsection
@section('script')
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
                error.appendTo($("#terms_error"));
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
            url  : '{{@route("driver.get-sign-up-city")}}',
            type : 'POST',
            data : { state_id : $(this).val() },
            success : function(html){
                $('#city_id').html(html);
            }
        });
    });
</script>
@endsection