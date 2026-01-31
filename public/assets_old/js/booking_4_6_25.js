$('#select2').select2();
$('#drop_state').select2();
$('#drop_city').select2();
$('#pickup_city').select2();
$('#pickup_time_elem').datetimepicker({
    format: 'h:mm a',
});
google.maps.event.addDomListener(window, 'load', initialize);
function initialize() {
    var input = document.getElementById('pickup_address_elem');
    var input2 = document.getElementById('drop_location_elem');
    var autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.addListener('place_changed', function () {
        var place = autocomplete.getPlace();
        $('#pickup_lat').val(place.geometry['location'].lat());
        $('#pickup_lan').val(place.geometry['location'].lng());
    });
    var autocomplete2 = new google.maps.places.Autocomplete(input2);
    autocomplete2.addListener('place_changed', function () {
        var place2 = autocomplete2.getPlace();
        $('#drop_lat').val(place2.geometry['location'].lat());
        $('#drop_lan').val(place2.geometry['location'].lng());
    });
}
$('input[type=radio][name=ride_type]').change(function() {
    $('.trip_section').empty();
    $('.ride_price_section').empty();
    if (this.value == 3) {
        $('.per_seat').removeClass('hide');
        $('.pickup_section_div').addClass('hide');
        
        $('#per_seat_elem').attr('required',true);
        $('#pickup_address_elem').attr('required',false);
        $('#drop_location_elem').attr('required',false);
        $('#pickup_time_elem').attr('required',false);
        
        $('.drop_section_div').removeClass('hide');
        $('#drop_location_elem').attr('required',true);
        $('#drop_state').attr('required',true);
        $('#drop_city').attr('required',true);
    }else if(this.value==2){

        $('.per_seat').addClass('hide');
        $('#per_seat_elem').attr('required',false);
        
        $('.pickup_section_div').removeClass('hide');
        $('#pickup_address_elem').attr('required',true);
        $('#pickup_time_elem').attr('required',true);
        
        $('.drop_section_div').addClass('hide');
        $('#drop_location_elem').attr('required',false);
        $('#drop_state').attr('required',false);
        $('#drop_city').attr('required',false);
    }
    else if(this.value==1){
        $('.per_seat').addClass('hide');
        $('#per_seat_elem').attr('required',false);
        
        $('.pickup_section_div').removeClass('hide');
        $('#drop_location_elem').attr('required',true);
        $('#pickup_address_elem').attr('required',true);
        $('#pickup_time_elem').attr('required',true);

        $('.drop_section_div').removeClass('hide');
        $('#drop_location_elem').attr('required',true);
        $('#drop_state').attr('required',true);
        $('#drop_city').attr('required',true);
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
        url : '/get-booking-city',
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
        url : '/get-booking-city',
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
            url  : '/check-price-exists',
            type : 'POST',
            data : { 
                pickup_city : $('#pickup_city').val(), 
                drop_city : $('#drop_city').val(), 
                pickup_state : $('#select2').val(), 
                drop_state : $('#drop_state').val(),
                ride_type : $("input[name='ride_type']:checked").val(),
                seats_count : $('#per_seat_elem').val(),
                ride_price : $('#ride_price').find(':selected').attr('data-price_id'),
                trip_id : ($("input[name='ride_type']:checked").val() == 3) ? $('#trip_id').val() : $("input[name='trip_id']:checked").val(),
            },
            success : function(data){
                const ride_type = $("input[name='ride_type']:checked").val();
                const seats_count = $('#per_seat_elem').val();
                if(!$.isEmptyObject(data.price)){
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
                        var price = 0;
                    }
                    $('#total_amount').val(price);
                    $('#sub_total_amount').val(price);
                }
                if(!data.is_driver_found){
                    $('.book-btn').attr('disabled',true);
                    $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                    unavailable_booking();
                }else{
                    $('.book-btn').attr('disabled',true);
                    $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                    if(!$.isEmptyObject(data.price)){
                        if(ride_type == '3'){
                            $('#trip_id').val(data.driver.id);
                        }
                        mackpyment();
                    }else{
                        unavailable_booking();
                    }
                }
            }
        });
    }
});
function check_ride_price() {
    var $site_url = $("meta[name='site_url']").attr("content");
    $('.ride_total').text('₹ 0.00');
    $('.ride_sub_total').text('₹ 0.00');
    $('.driver_name').text('NA');
    $('.car_type_name').text('NA');
    $('.car_name').text('NA');
    $('.car_reg_no').text('NA');
    $('.driver_image').text('NA');
    $.ajax({
        url  : '/check-price-exists',
        type : 'POST',
        data : { 
            pickup_city : $('#pickup_city').val(), 
            drop_city : $('#drop_city').val(), 
            pickup_state : $('#select2').val(), 
            drop_state : $('#drop_state').val(),
            ride_type : $("input[name='ride_type']:checked").val(),
            seats_count : $('#per_seat_elem').val(),
            ride_price : $('#ride_price').find(':selected').attr('data-price_id'),
            trip_id : ($("input[name='ride_type']:checked").val() == 3) ? $('#trip_id').val() : $("input[name='trip_id']:checked").val(),
        },
        success : function(data){
            if(!$.isEmptyObject(data.trip)){
                $('.trip_section').html(data.trip);
            }
            if(!$.isEmptyObject(data.price)){
                $('.price_info').removeClass('hide');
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
                $('#total_amount').val(0);
                $('#sub_total_amount').val(0);
                $('.ride_total').text('₹ 0.00');
                $('.ride_sub_total').text('₹ 0.00');
                $('.price_info').addClass('hide');
                $('.driver_info').addClass('hide');
            }
        }
    });
}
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
    var name = $('#name').val();
    var email = $('#email').val();
    var $_phone_number = $('#phone_number').val();
    var $_payment_method = $('.radio-input:checked').val();
    var $_pickup_city = $('#pickup_city').val();
    var $_drop_city = $('#drop_city').val();
    var $_pickup_state = $('#select2').val();
    var $_drop_state = $('#drop_state').val();
    var $_ride_type = $("input[name='ride_type']:checked").val();
    var $_trip_id = ($("input[name='ride_type']:checked").val() == 3) ? $('#trip_id').val() : $("input[name='trip_id']:checked").val();
    var $_seats_count = $('#per_seat_elem').val();
    var $_pickup_lat = $('#pickup_lat').val();
    var $_pickup_lan = $('#pickup_lan').val();
    var $_pickup_address = $('#pickup_address_elem').val();
    var $_pickup_time= $('#pickup_time_elem').val();
    var $_drop_lat = $('#drop_lat').val();
    var $_drop_lan = $('#drop_lan').val();
    var $_ride_price_id = $('#ride_price').find(':selected').attr('data-price_id');
    var $_drop_address = $('#drop_location_elem').val();
    let formdata = {
        payment :   $_payment_method, 
        total_amount : amount,
        sub_total_amount : sub_tot_amount,
        pickup_city : $_pickup_city, 
        drop_city :$_drop_city, 
        pickup_state : $_pickup_state, 
        drop_state : $_drop_state,
        ride_type : $_ride_type,
        trip_id : $_trip_id,
        seats_count: $_seats_count,
        pickup_lat : $_pickup_lat,
        pickup_lan : $_pickup_lan,
        pickup_address : $_pickup_address,
        pickup_time : $_pickup_time,
        drop_lat : $_drop_lat,
        drop_lan : $_drop_lan,
        drop_address : $_drop_address,
        ride_price_id : $_ride_price_id,
        phone_number : $_phone_number,
        email : email,
        name : name,
    }
    $.ajax({
        url  : '/booking-payment',
        type: 'POST',
        data: formdata,
        success: function(data) {
            if(data.status === 'success'){
                Swal.fire({
                    title: "Success",
                    text: data.success,
                    icon: "success"
                });
                setTimeout(function() {
                    window.location.href = '/user/booking-history';
                    swal.close();
                }, 3000);
            }else{
                Swal.fire({
                    title: "Sorry",
                    text: data.error,
                    icon: "error"
                });
                setTimeout(function() {
                    window.location.href = "/booking";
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
                    window.location.href = "/booking";
                }, 3000);
            }
        }
    });
}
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
    var $_phone_number = $('#phone_number').val();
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
                window.location.replace("/booking");
            }
        },
        "handler": function(response) {
            var $_payment_method = $('.radio-input:checked').val();
            var $_pickup_city = $('#pickup_city').val();
            var $_drop_city = $('#drop_city').val();
            var $_pickup_state = $('#select2').val();
            var $_drop_state = $('#drop_state').val();
            var $_ride_type = $("input[name='ride_type']:checked").val();
            var $_trip_id = ($("input[name='ride_type']:checked").val() == 3) ? $('#trip_id').val() : $("input[name='trip_id']:checked").val();
            var $_seats_count = $('#per_seat_elem').val();
            var $_pickup_lat = $('#pickup_lat').val();
            var $_pickup_lan = $('#pickup_lan').val();
            var $_pickup_address = $('#pickup_address_elem').val();
            var $_pickup_time= $('#pickup_time_elem').val();
            var $_drop_lat = $('#drop_lat').val();
            var $_drop_lan = $('#drop_lan').val();
            var $_ride_price_id = $('#ride_price').find(':selected').attr('data-price_id');
            var $_drop_address = $('#drop_location_elem').val();
            let formdata = {
                payment :   $_payment_method, 
                total_amount : amount,
                sub_total_amount : sub_tot_amount,
                razorpay_payment_id : response.razorpay_payment_id,
                pickup_city : $_pickup_city, 
                drop_city :$_drop_city, 
                pickup_state : $_pickup_state, 
                drop_state : $_drop_state,
                ride_type : $_ride_type,
                trip_id : $_trip_id,
                seats_count: $_seats_count,
                pickup_lat : $_pickup_lat,
                pickup_lan : $_pickup_lan,
                pickup_address : $_pickup_address,
                pickup_time : $_pickup_time,
                drop_lat : $_drop_lat,
                drop_lan : $_drop_lan,
                drop_address : $_drop_address,
                ride_price_id : $_ride_price_id,
                phone_number : $_phone_number,
                email : email,
                name : name,
            }
            $.ajax({
                type: 'POST',
                url  : '/booking-payment',
                data: formdata,
                success: function(data) {
                    console.log(data);
                    if(data.status === 'success'){
                        Swal.fire({
                            title: "Success",
                            text: data.success,
                            icon: "success"
                        });
                        setTimeout(function() {
                            swal.close();
                            window.location.href = '/user/booking-history';
                        }, 3000);
                    }else{
                        Swal.fire({
                            title: "Sorry",
                            text: data.error,
                            icon: "error"
                        });
                        setTimeout(function() {
                            swal.close();
                            window.location.href = "/booking";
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
                            window.location.href = "/booking";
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
$(document).on('input','#per_seat_elem',function(){
    check_ride_price();
});
$(document).on('click','.driver_trips',function(){
    $.ajax({
        url : '/get-booking-driver-info',
        type :'POST',
        data: { 
            ride_type : $("input[name='ride_type']:checked").val(),
            trip_id : $("input[name='trip_id']:checked").val(),
        },
        success: function(data) {
            if($("input[name='ride_type']:checked").val() == 1){
                
            check_ride_price();
            }
            if(!$.isEmptyObject(data.trip_prices)){
                $('.ride_price_section').html(data.trip_prices);
                $('#ride_price').select2();
            }else{
                $('.ride_price_section').empty();
            }
            if($.isEmptyObject(data.driver) == false){
                var $site_url = $("meta[name='site_url']").attr("content");
                $('.driver_info').removeClass('hide');
                let driver_details = data.driver.driver_details;
                $('.driver_name').text(driver_details.name);
                if(!$.isEmptyObject(driver_details.profile_picture)){
                    $('.driver_image').html(`<img src="${$site_url}/${driver_details.profile_picture}" height="50" width="50" />`);
                }else{
                    $('.driver_image').text('NA');
                }
                // $('#trip_id').val(data.driver.id);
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
        },
        statusCode: {
            500: function() {
                Swal.fire({
                    title: "Sorry",
                    text: "SERVER ERROR",
                    icon: "error"
                });
            } 
        }
    });
});
$(document).on('change','#ride_price',function(){
    $('.price_info').removeClass('hide');
    var price = $(this).val();
    if(isNaN(price)) {
        var price = '0.00';
    }
    $('#total_amount').val(price);
    $('#sub_total_amount').val(price);
    $('.ride_total').text('₹ '+price);
    $('.ride_sub_total').text('₹ '+price);
});