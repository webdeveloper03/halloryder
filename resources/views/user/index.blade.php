@extends('layouts/website/app')
@section('content')
<section class="pt-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        @include('layouts/user/includes/nav')
        <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">My Account</h3>
        <div class="account_form">
            <form class="account-frm" action="{{@route('user.update-profile')}}" enctype="multipart/form-data"   method="POST" id="account-frm">
                @csrf
                <div class="mb-3">
                    <label class="form-label mb-1">Name  <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-transparent border border-dark" name="name" value="{{Auth::user()->name}}" required data-msg-required="Please enter the name" required data-msg-required="Please enter the name" placeholder="Enter Name">
                    @error('name')
                        <span class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Email  <span class="text-danger">*</span></label>
                    <input type="email" class="form-control bg-transparent border border-dark" value="{{Auth::user()->email}}" id="email" name="email" placeholder="Email" required data-msg-required="Please enter the email" />
                    @error('email')
                        <span class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Phone Number  <span class="text-danger">*</span></label>
                    <input type="tel" name="phone_number" class="form-control bg-transparent border border-dark" value="{{Auth::user()->phone_number}}" required data-msg-required="Please enter the phone number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" placeholder="Enter Phone Number">
                    @error('phone_number')
                        <span class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Profile Image</label>
                    <input  type="file" id="profile_picture" name="profile_picture" class="form-control bg-transparent border border-dark">
                    @if(isset(Auth::user()->profile_picture) && !is_null(Auth::user()->profile_picture))
                        <div class="mt-1 mb-3">
                            <img src="{{URL::asset(Auth::user()->profile_picture)}}" class="img-fluid img-thumbnail" height="90" width="90" />
                        </div>
                    @endif
                    @error('profile_picture')
                        <span class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">State  <span class="text-danger">*</span></label>
                    <select class="form-control bg-transparent border border-dark" name="state" id="state" required data-msg-required="Please select the state">
                        <option value="">Select State</option>
                        @if(isset($states_list) && $states_list->count() > 0)
                            @foreach($states_list as $states)
                                <option value="{{$states->id}}" @if(Auth::user()->state == $states->id) selected @endif>{{$states->state_name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">City <span class="text-danger">*</span></label>
                    <select class="form-control bg-transparent border border-dark" name="city" id="city" required data-msg-required="Please select the city">
                        <option value="">Select City</option>
                        @if(isset($city_list) && $city_list->count() > 0)
                            @foreach($city_list as $city)
                                <option value="{{$city->id}}" @if(Auth::user()->city == $city->id) selected @endif>{{$city->city_name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Address <span class="text-danger">*</span></label>
                    <textarea name="address" id="address" class="form-control bg-transparent border border-dark" required data-msg-required="Please enter the address" placeholder="Enter Address">{{Auth::user()->address}}</textarea>
                    @error('address')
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