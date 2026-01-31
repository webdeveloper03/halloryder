@extends('layouts/website/app')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="{{URL::asset('assets/css/bootstrap-datetimepicker.min.css')}}" rel="stylesheet">
<style>
    .booking-frm label[for="shared"] {
        display: inline-block;
        font-family: 'Montserrat', sans-serif;
        font-size: 16px;
        line-height: 22px;
        color: #444444;
        text-transform: capitalize;
        margin-bottom: 30px;
        margin-right: 45px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
        right: 10px;
        width: 20px;
    }
    .select2-container .select2-selection--single {
        height: 100% !important;
        padding: 10px 15px;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #e8e8e8 !important;
    }
    .select2{
        width: 100%;
    }
</style>
@endsection
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Booking</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Booking</li>
        </ul>
    </div>
</div>
<section class="tj-booking-frm">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <div class="tj-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#point" data-toggle="tab">Ride Booking</a></li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="point">
                        <form class="booking-frm" method="POST" id="ride-bform">
                            @csrf
                            <input type="hidden" id="sub_total_amount" name="sub_total_amount" />
                            <input type="hidden" id="total_amount" name="total_amount" />
                            <input type="hidden" id="trip_id" name="trip_id" />
                            <div class="col-md-12 col-sm-12">
                                <div class="field-holder">
                                    <label for="one_way">
                                        <input type="radio" name="ride_type" id="one_way" required data-msg-required="Please select ride type" value="1">One Way
                                    </label>
                                    <label for="two_way">
                                        <input type="radio" name="ride_type" id="two_way" required data-msg-required="Please select ride type" value="2">Round Way
                                    </label>
                                    <label for="shared">
                                        <input type="radio" name="ride_type" id="shared" required data-msg-required="Please select ride type" value="3">Shared
                                    </label>
                                </div>
                                <span id="everything2"></span>
                            </div>
                            @if(!Auth::check())
                                <div class="col-md-12 col-sm-12">
                                    <strong>Contact Details</strong>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <label>Name</label>
                                        <input type="text" id="name" name="name" placeholder="Name" @if(Auth::check()) value="{{Auth::user()->name}}" @endif required data-msg-required="Please enter the name" />
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="field-holder">
                                        <label>Email</label>
                                        <input type="email" id="email" name="email" placeholder="Email" @if(Auth::check()) value="{{Auth::user()->email}}" @endif required data-msg-required="Please enter the email" />
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="field-holder">
                                        <label>Phone Number</label>
                                        <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" @if(Auth::check()) value="{{Auth::user()->phone_number}}" @endif required data-msg-required="Please enter the phone number" />
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-12 col-sm-12">
                                <strong>Picking Up</strong>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Pickup State</label>
                                    <select class="select2" id="select2" name="pickup_state" required data-msg-required="Please select pickup state">
                                        <option value="">Select</option>
                                        @if(isset($state_list) && $state_list->count() > 0)
                                            @foreach($state_list as $state)
                                                <option value="{{$state->id}}" data-state_name="{{$state->state_name}}">{{$state->state_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Pickup City</label>
                                    <select class="select2" id="pickup_city" name="pickup_city" required data-msg-required="Please select pickup city">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12" style="margin-top: 20px;">
                                <strong>Drop Off</strong>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Drop State</label>
                                    <select class="select2" id="drop_state" name="drop_state" required data-msg-required="Please select drop state">
                                        <option value="">Select</option>
                                        @if(isset($state_list) && $state_list->count() > 0)
                                            @foreach($state_list as $state)
                                                <option value="{{$state->id}}" data-state_name="{{$state->state_name}}">{{$state->state_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="field-holder">
                                    <label>Drop City</label>
                                    <select class="select2" id="drop_city" name="drop_city" required data-msg-required="Please select drop city">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 per_seat hide" style="margin-top: 20px;">
                                <div class="field-holder">
                                    <span class="fas fa-chair"></span>
                                    <input type="text" name="seats_count" placeholder="Enter Seat Count" id="per_seat_elem" data-msg-required="Please select enter the seat count">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12"style="margin-top: 20px">
                                <p class="ride-terms">I understand and agree with the <a href="#">Terms</a> of Service and Cancellation </p>
                                <label for="book_terms">
                                    <input name="book_terms" id="book_terms" type="checkbox" required data-msg-required="Please select pickup time">
                                </label>
                                <span id="book_terms_error"></span>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <button type="submit" class="book-btn">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="booking-summary">
                    <h3>Booking Summary</h3>
                    <div class="journey-info" style="margin-top: 20px">
                        <h4	class="service_type">Select Service Type</h4>
                    </div>
                    <ul class="service-info">
                        <li><span>From: </span>
                            <div class="startup_loc info-outer">
                                Enter Startup Location
                            </div>
                        </li>
                        <li><span>To: </span>
                            <div class="end_loc info-outer">
                                Enter Destination
                            </div>
                        </li>
                    </ul>
                    <div class="journey-info price_info hide">
                        <h4>Price Info</h4>
                    </div>
                    <ul class="service-info price_info hide">
                        <li class="per_seats_li hide">
                            <span>Per Seat: </span>
                            <div class="per_seats_price info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span>Total: </span>
                            <div class="ride_total info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                        <li>
                            <span>Sub Total: </span>
                            <div class="ride_sub_total info-outer">
                                ₹ 0.00
                            </div>
                        </li>
                    </ul>
                    <div class="journey-info driver_info hide">
                        <h4>Driver & Car Info</h4>
                    </div>
                    <ul class="service-info driver_info hide">
                        <li>
                            <span>Driver Name: </span>
                            <div class="driver_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Driver Image: </span>
                            <div class="driver_image info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Type: </span>
                            <div class="car_type_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Name: </span>
                            <div class="car_name info-outer">
                                NA
                            </div>
                        </li>
                        <li>
                            <span>Car Reg.No: </span>
                            <div class="car_reg_no info-outer">
                                NA
                            </div>
                        </li>
                    </ul>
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
<script src="{{URL::asset('assets/js/moment.js')}}"></script> 
<script src="{{URL::asset('assets/js/bootstrap-datetimepicker.min.js')}}"></script> 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$('input[type=radio][name=ride_type]').change(function() {
    if (this.value == 3) {
        $('.per_seat').removeClass('hide');
        $('#per_seat_elem').attr('required',true);
    }else{
        $('.per_seat').addClass('hide');
        $('#per_seat_elem').attr('required',false);
    }
    if (this.value == 1){
        $('.service_type').text('One Way Trip');
    }
    else if(this.value == 2){
        $('.service_type').text('Round Way Trip');
    }
    else{
        $('.service_type').text('Shared Trip');
    }
    check_ride_price();
});
</script>
<script>
    $('#select2').select2();
    $('#drop_state').select2();
    $('#drop_city').select2();
    $('#pickup_city').select2();
</script>
<script>
    $(document).on('change','#select2',function(){
        $('.startup_loc').text("");
        $city_name = 'NA';
        if(typeof $('#pickup_city').find(':selected').attr('data-city_name') !== "undefined"){
            $city_name = $('#pickup_city').find(':selected').attr('data-city_name');
        }
        $state_name = 'NA';
        if(typeof $('#select2').find(':selected').attr('data-state_name') !== "undefined"){
            $state_name = $('#select2').find(':selected').attr('data-state_name')
        }
        $('.startup_loc').text( $state_name + '/' + $city_name);
        $.ajax({
            url : '{{@route("website.booking-get-booking-city")}}',
            type : 'POST',
            data : { state_id : $(this).val() },
            success : function(result){
                $('#pickup_city').html(result);
            }
        });
        check_ride_price();
    });
    $(document).on('change','#drop_state',function(){
        $drop_city_name = 'NA';
        if(typeof $('#drop_city').find(':selected').attr('data-city_name') !== "undefined"){
            $drop_city_name = $('#drop_city').find(':selected').attr('data-city_name');
        }
        $drop_state_name = 'NA';
        if(typeof $('#drop_state').find(':selected').attr('data-state_name') !== "undefined"){
            $drop_state_name = $('#drop_state').find(':selected').attr('data-state_name')
        }
        $('.end_loc').text( $drop_state_name + '/' + $drop_city_name);
        $.ajax({
            url : '{{@route("website.booking-get-booking-city")}}',
            type : 'POST',
            data : { state_id : $(this).val() },
            success : function(result){
                $('#drop_city').html(result);
            }
        });
        check_ride_price();
    });
    $(document).on('change','#pickup_city',function(){
        $('.startup_loc').text("");
        $city_name = 'NA';
        if(typeof $('#pickup_city').find(':selected').attr('data-city_name') !== "undefined"){
            $city_name = $('#pickup_city').find(':selected').attr('data-city_name');
        }
        $state_name = 'NA';
        if(typeof $('#select2').find(':selected').attr('data-state_name') !== "undefined"){
            $state_name = $('#select2').find(':selected').attr('data-state_name')
        }
        $('.startup_loc').text( $state_name + '/' + $city_name);
        check_ride_price();
    });
    $(document).on('change','#drop_city',function(){
        $drop_city_name = 'NA';
        if(typeof $('#drop_city').find(':selected').attr('data-city_name') !== "undefined"){
            $drop_city_name = $('#drop_city').find(':selected').attr('data-city_name');
        }
        $drop_state_name = 'NA';
        if(typeof $('#drop_state').find(':selected').attr('data-state_name') !== "undefined"){
            $drop_state_name = $('#drop_state').find(':selected').attr('data-state_name')
        }
        $('.end_loc').text( $drop_state_name + '/' + $drop_city_name);
        check_ride_price();
    });
</script>
<script>
    $('.booking-frm').validate({
        rules: {
            phone_number: {
                required: true,
                digits: true
            }
        },
        messages: {
            phone_number: {
                required: "Please enter your mobile number",
                digits:"Please enter numbers only"
            }
        },
        errorPlacement: function(error, element) {
            if (element.attr("name") == "ride_type") {
                error.appendTo($("#everything2"));
            } else {
                error.insertAfter(element)
            }
            if (element.attr("name") == "book_terms") {
                error.appendTo($("#book_terms_error"));
            } else {
                error.insertAfter(element)
            }
        },
        submitHandler: function (form) {
            $form = form;
            $('.book-btn').attr('disabled',true);
            $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
            $.ajax({
                url  : '{{@route("website.check-price-exists")}}',
                type : 'POST',
                data : { 
                    pickup_city : $('#pickup_city').val(), 
                    drop_city : $('#drop_city').val(), 
                    pickup_state : $('#select2').val(), 
                    drop_state : $('#drop_state').val(),
                    ride_type : $("input[name='ride_type']:checked").val(),
                    seats_count : $('#per_seat_elem').val(),
                },
                success : function(data){
                    // if(data.status=== "error" || !data.is_driver_found)
                    if(!$.isEmptyObject(data.price)){
                        if(!data.is_driver_found){
                            const ride_type = $("input[name='ride_type']:checked").val();
                            const seats_count = $('#per_seat_elem').val();
                            var price = data.price.sale_price
                            if(ride_type == '3'){
                                $('.per_seats_li').removeClass('hide');
                                $('.per_seats_price').text('₹ '+price);
                                price = parseInt(price) * parseInt(seats_count);
                            }else{
                                $('.per_seats_li').addClass('hide');
                                $('.per_seats_price').text('₹ 0.00');
                            }
                            if(isNaN(price)) {
                                var price = '0.00';
                            }
                            $('#total_amount').val(price);
                            $('#sub_total_amount').val(price);
                            $('.book-btn').attr('disabled',true);
                            $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                            unavailable_booking();
                        }else{
                            const ride_type = $("input[name='ride_type']:checked").val();
                            const seats_count = $('#per_seat_elem').val();
                            var price = data.price.sale_price
                            if(ride_type == '3'){
                                $('.per_seats_li').removeClass('hide');
                                $('.per_seats_price').text('₹ '+price);
                                price = parseInt(price) * parseInt(seats_count);
                            }else{
                                $('.per_seats_li').addClass('hide');
                                $('.per_seats_price').text('₹ 0.00');
                            }
                            if(isNaN(price)) {
                                var price = '0.00';
                            }
                            $('#total_amount').val(price);
                            $('#sub_total_amount').val(price);
                            $('#trip_id').val(data.driver.id);
                            $('.book-btn').attr('disabled',true);
                            $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                            mackpyment();
                        }
                    }else{
                        Swal.fire({
                            title: "Sorry",
                            text: data.error,
                            icon: "error"
                        });
                        $('.book-btn').attr('disabled',false);
                        $('.book-btn').html(`Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                    }
                }
            });
        }
    });
</script>
<script>
    function check_ride_price() {
        var $site_url = "{{url('/')}}";
        $('.ride_total').text('₹ 0.00');
        $('.ride_sub_total').text('₹ 0.00');
        $('.driver_name').text('NA');
        $('.car_type_name').text('NA');
        $('.car_name').text('NA');
        $('.car_reg_no').text('NA');
        $('.driver_image').text('NA');
        $.ajax({
            url  : '{{@route("website.check-price-exists")}}',
            type : 'POST',
            data : { 
                pickup_city : $('#pickup_city').val(), 
                drop_city : $('#drop_city').val(), 
                pickup_state : $('#select2').val(), 
                drop_state : $('#drop_state').val(),
                ride_type : $("input[name='ride_type']:checked").val(),
                seats_count : $('#per_seat_elem').val(),
            },
            success : function(data){
                if(!$.isEmptyObject(data.price)){
                    const ride_type = $("input[name='ride_type']:checked").val();
                    const seats_count = $('#per_seat_elem').val();
                    var price = data.price.sale_price
                    if(ride_type == '3'){
                        $('.per_seats_li').removeClass('hide');
                        $('.per_seats_price').text('₹ '+price);
                        price = parseInt(price) * parseInt(seats_count);
                    }else{
                        $('.per_seats_li').addClass('hide');
                        $('.per_seats_price').text('₹ 0.00');
                    }
                    if(isNaN(price)) {
                        var price = '0.00';
                    }
                    $('#total_amount').val(price);
                    $('#sub_total_amount').val(price);
                    $('.ride_total').text('₹ '+price);
                    $('.ride_sub_total').text('₹ '+price);
                    if($.isEmptyObject(data.is_driver_found)){
                        if($.isEmptyObject(data.driver) == false){
                            $('.driver_info').removeClass('hide');
                            let driver_details = data.driver.driver_details;
                            $('.driver_name').text(driver_details.name);
                            if(!$.isEmptyObject(driver_details.profile_picture)){
                                $('.driver_image').html(`<img src="${$site_url}/${driver_details.profile_picture}" height="50" width="50" />`);
                            }else{
                                $('.driver_image').text('NA');
                            }
                            $('#trip_id').val(data.driver.id);
                            if($.isEmptyObject(data.driver.car_type_details) == false){
                                let car_type_details = data.driver.car_type_details;
                                $('.car_type_name').text(car_type_details.type_name);
                            }
                            if($.isEmptyObject(data.driver.car_details) == false){
                                let car_details = data.driver.car_details;
                                $('.car_name').text(car_details.car_name);
                                $('.car_reg_no').text(car_details.car_reg_number);
                            }
                        }else{
                            $('.driver_info').addClass('hide');
                        }
                    }
                }else{
                    $('.price_info').addClass('hide');
                }
            }
        });
    }
</script>
<script>
    function unavailable_booking() {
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
        var logo = null;
        $.ajax({
            url  : '{{@route("website.booking-payment-page")}}',
            type: 'POST',
            data: { 
                payment :  $('.radio-input:checked').val() , 
                total_amount : amount,
                sub_total_amount : sub_tot_amount,
                pickup_city : $('#pickup_city').val(), 
                drop_city : $('#drop_city').val(), 
                pickup_state : $('#select2').val(), 
                drop_state : $('#drop_state').val(),
                ride_type : $("input[name='ride_type']:checked").val(),
                trip_id: $("#trip_id").val(),
                ride_date: $('#pickup_date').val(),
                ride_time: $('#pickup_time').val(),
                seats_count: $('#per_seat_elem').val(),
                email : $('#email').val(),
                name : $('#name').val(),
                phone_number : $('#phone_number').val(),
            },
            success: function(data) {
                if(data.status === 'success'){
                    Swal.fire({
                        title: "Success",
                        text: data.success,
                        icon: "success"
                    });
                    setTimeout(function() {
                        window.location.href = '{{@route("user.booking-history-page")}}';
                        swal.close();
                    }, 3000);
                }else{
                    Swal.fire({
                        title: "Sorry",
                        text: data.error,
                        icon: "error"
                    });
                    setTimeout(function() {
                        window.location.href = "{{ url('/booking/') }}";
                        swal.close();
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
                        window.location.href = "{{ url('/booking/') }}";
                    }, 3000);
                }
            }
        });
    }
</script>
<script>
    function mackpyment() {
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
        var logo = null;
        var options = {
            "key": "{{ env('RAZORPAY_KEY') }}",
            "amount": total_amount,
            "currency": "INR",
            "name": name,
            "description": "Payment {{ config('app.name', 'Laravel') }}",
            "image": logo,
            "order_id": "",
            "modal": {
                "ondismiss": function(){
                    window.location.replace("{{ url('/booking/') }}");
                }
            },
            "handler": function(response) {
                $.ajax({
                    url  : '{{@route("website.booking-payment-page")}}',
                    type: 'POST',
                    data: { 
                        payment :  $('.radio-input:checked').val() , 
                        total_amount : amount,
                        sub_total_amount : sub_tot_amount,
                        razorpay_payment_id : response.razorpay_payment_id,
                        pickup_city : $('#pickup_city').val(), 
                        drop_city : $('#drop_city').val(), 
                        pickup_state : $('#select2').val(), 
                        drop_state : $('#drop_state').val(),
                        ride_type : $("input[name='ride_type']:checked").val(),
                        trip_id: $("#trip_id").val(),
                        ride_date: $('#pickup_date').val(),
                        ride_time: $('#pickup_time').val(),
                        seats_count: $('#per_seat_elem').val(),
                        email : $('#email').val(),
                        name : $('#name').val(),
                        phone_number : $('#phone_number').val(),
                    },
                    success: function(data) {
                        if(data.status === 'success'){
                            Swal.fire({
                                title: "Success",
                                text: data.success,
                                icon: "success"
                            });
                            setTimeout(function() {
                                swal.close();
                                window.location.href = '{{@route("user.booking-history-page")}}';
                            }, 3000);
                        }else{
                            Swal.fire({
                                title: "Sorry",
                                text: data.error,
                                icon: "error"
                            });
                            setTimeout(function() {
                                swal.close();
                                window.location.href = "{{ url('/booking/') }}";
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
                                window.location.href = "{{ url('/booking/') }}";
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
    $(document).on('input','#per_seat_elem',function(){
        check_ride_price();
    });
</script>
@endsection