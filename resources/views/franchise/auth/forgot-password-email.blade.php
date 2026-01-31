@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="pt-30px pb-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        <form class="login-frm" action="{{@route('franchise.forgot-password-email-check')}}" method="POST" id="login-frm">
            @csrf
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Forgot Password</h3>
            <div class="mb-3">
                <label class="form-label mb-1">Email  <span class="text-danger">*</span></label>
                <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" placeholder="Email" required data-msg-required="Please enter the email" />
                @error('email')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <button type="submit" class="btn w-100 text-white font-21px reg-btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                Submit
            </button>
            <a href="{{@route('franchise.sign-up-page')}}" class="btn w-100 text-white font-21px btn-success mt-3" style="font-weight: 500;padding: 12px;border-radius: 6px;">
                Don't Have An Account
            </a>
        </form>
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