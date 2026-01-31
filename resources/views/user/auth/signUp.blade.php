@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="pt-30px pb-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        <form class="reg-frm" action="{{@route('user.register-page')}}" method="POST" id="reg-frm">
            @csrf
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Sign Up Into Your Account</h3>
            <div class="mb-3">
                <label class="form-label mb-1">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" id="name" name="name" placeholder="Name" required data-msg-required="Please enter the name" />
                @error('name')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Phone Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control bg-transparent border border-dark" id="phone_number" name="phone_number" placeholder="Phone Number" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length &gt; this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" />
                @error('phone_number')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" placeholder="Email" required data-msg-required="Please enter the email" />
                @error('email')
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
            <a href="{{@route('user.login-page')}}" class="btn w-100 text-white font-21px btn-success mt-3" style="font-weight: 500;padding: 12px;border-radius: 6px;">
                Already Have An Account
            </a>
        </form>
    </div>
</section>
@endsection
@section('script')
<script>
    $('#reg-frm').validate({
        errorPlacement: function(error, element) {
            if (element.attr("name") == "terms") {
                    error.appendTo($("#terms_error"));
                } else {
                    error.insertAfter(element)
                }
        },
        rules: {
            email: {
                required: true,
                email:true,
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
@endsection