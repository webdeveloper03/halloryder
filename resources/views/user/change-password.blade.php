@extends('layouts/website/app')
@section('content')
<section class="pt-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        @include('layouts/user/includes/nav')
        <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Change Password</h3>
        <div class="account_form">
            <form class="password_form" action="{{@route('user.update-password')}}" method="POST" id="password_form">
            @csrf
            <div class="mb-3">
                <label class="form-label mb-1">Current Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" name="currentpassword" id="currentpassword" required data-msg-required="Please enter the old password" placeholder="Current Password">
                @error('currentpassword')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">New Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" name="newpassword" id="newpassword" required data-msg-required="Please enter the new password" placeholder="New Password">
                @error('newpassword')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-transparent border border-dark" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" required data-msg-required="Please enter the confirm password" />
                @error('confirmpassword')
                    <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <button type="submit" class="btn w-100 text-white font-21px save-btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                Submit
            </button>
        </form>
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