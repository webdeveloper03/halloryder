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
        <form class="reg-frm" action="{{@route('driver.update-forgot-password')}}" method="POST" id="reg-frm">
            @csrf
            <input type="hidden" id="email" name="email" value="{{$user->email}}">
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Update Password</h3>
            <div class="mb-3">
                <label class="form-label mb-1">New Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="new_password" name="new_password" placeholder="New Password" required data-msg-required="Please enter the new password" />
                @error('new_password')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Confirm Password  <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required data-msg-required="Please enter the confirm password" />
                @error('confirm_password')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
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
    $('#reg-frm').validate({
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