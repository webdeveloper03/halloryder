@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
@if(isset($car_type) && !is_null($car_type))
    <section class="choose-your-ride bg-theme-yellow">
        <div class="container-fluid">
            <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-10px">Selected Vehicle</h2>
            <div class="row justify-content-center  mt-3">
                <div class="col-6">
                    <div class="ride-box">
                        @if(!is_null($car_type->type_image))
                            <img src="{{asset($car_type->type_image)}}" alt="{{$car_type->type_name}}" class="img-fluid" >
                        @else
                            <img src="{{asset('assets/img/ride-1.png')}}" alt="{{$car_type->type_name}}" class="img-fluid" />
                        @endif
                        <div class="d-flex mt-10px">
                            <h6 class="m-0 lh-20px text-capitalize">{{$car_type->type_name}}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
<section class="pt-30px pb-30px bg-theme-yellow">
    <div class="container-fluid">
        
        <form class="booking-frm" method="POST" id="ride-bform">
            @csrf
            <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
            <input type="hidden" id="price_id" name="price_id" />
            <input type="hidden" id="total_amount" name="total_amount" />
            <input type="hidden" id="car_type" name="car_type" value="{{$car_type->id}}" />
            <input type="hidden" id="pickup_lat" name="pickup_lat" />
            <input type="hidden" id="pickup_lan" name="pickup_lan" />
            <input type="hidden" id="drop_lat" name="drop_lat" />
            <input type="hidden" id="drop_lan" name="drop_lan" />
            <input type="hidden" id="distance_km" name="distance_km" />
            <input type="hidden" id="distance_meter" name="distance_meter" />
            <input type="hidden" id="distance_seconds" name="distance_seconds" />
            <input type="hidden" id="distance_minutes" name="distance_minutes" />
            @if(!Auth::check())
                <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Contact Details</h3>
                <div class="mb-3">
                    <label class="form-label mb-1">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-transparent border border-dark" id="name" name="name" placeholder="Name" @if(Auth::check()) value="{{Auth::user()->name}}" @endif required data-msg-required="Please enter the name" />
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" placeholder="Email" @if(Auth::check()) value="{{Auth::user()->email}}" @endif required data-msg-required="Please enter the email" />
                </div>
                <div class="mb-3">
                    <label class="form-label mb-1">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-transparent border border-dark" id="phone_number" name="phone_number" placeholder="Phone Number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" @if(Auth::check()) value="{{Auth::user()->phone_number}}" @endif required data-msg-required="Please enter the phone number" />
                </div>
            @endif
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Picking Up</h3>
            <div class="mb-3">
                <label class="form-label mb-1">Pickup Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" name="pickup_address" id="pickup_address_elem" required data-msg-required="Please select enter the pickup address" placeholder="Pickup Address" />
            </div>
            <div class="mb-3">
                <label class="form-label mb-1">Pickup Time <span class="text-danger">*</span></label>
                <div class="input-group" id="timepicker" data-td-target-input="nearest" data-td-target-toggle="nearest">
                    <input id="pickup_time_elem"  name="pickup_time" readonly type="text" required data-msg-required="Please select enter the pickup time" placeholder="Pickup Time" class="form-control bg-transparent border border-dark" data-td-target="#timepicker"/>
                    <span class="input-group-text" data-td-toggle="datetimepicker" data-td-target="#timepicker">
                        <i class="fa-solid fa-clock"></i>
                    </span>
                </div>
                <span class="text-danger" id="pickup_time_error"></span>
            </div>
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Drop Off</h3>
            <div class="mb-3">
                <label class="form-label mb-1">Drop Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-transparent border border-dark" name="drop_location" placeholder="Drop Address" id="drop_location_elem" required data-msg-required="Please select enter the drop address">
            </div>
            <section class="pt-10px pb-30px bg-theme-yellow">
                <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Booking Summary</h3>
                <div class="p-3 shadow-sm rounded" style="border: 1px solid #000;">
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">📡</span>
                        <strong>Select Service Type</strong>
                        <span class="ms-auto text-danger fs-4">✔️</span>
                    </div>
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">📍</span>
                        <p class="mb-0"><strong>From&nbsp;:&nbsp;</strong> <span class="startup_loc info-outer">Enter Startup Location</span></p>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="me-2">📍</span>
                        <p class="mb-0"><strong>To&nbsp;:&nbsp;</strong> <span class="end_loc info-outer">Enter Startup Location</span></p>
                    </div>
                    <div class="d-flex align-items-start mb-2">
                        <span class="me-2">ℹ️</span>
                        <strong>Initial Fare Info</strong>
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
                <input class="form-check-input" type="checkbox" required data-msg-required="Please accept the terms and conditions" name="book_terms" id="book_terms" />
                <label class="form-check-label" for="book_terms">
                    I understand and agree with the Terms of Service and Cancellation
                </label>
                <span class="text-danger" id="book_terms_error"></span>
            </div>
            <button type="submit" class="btn w-100 text-white font-21px book-btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                Book Now
            </button>
        </form>
    </div>
</section>
@endsection
@section('script')
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0')}}&libraries=places"></script>
<script src="{{asset('assets/js/booking.js')}}"></script>
@endsection