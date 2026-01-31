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
        $('.startup_loc').text( input.value );
        check_ride_price();
    });
    var autocomplete2 = new google.maps.places.Autocomplete(input2);
    autocomplete2.addListener('place_changed', function () {
        var place2 = autocomplete2.getPlace();
        $('#drop_lat').val(place2.geometry['location'].lat());
        $('#drop_lan').val(place2.geometry['location'].lng());
        $('.end_loc').text( input2.value );
        check_ride_price();
    });
}
$('input[type=radio][name=car_type]').change(function() {
     check_ride_price();
});
$('#pickup_time_elem').click(function() {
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
        if(element.attr('name') == 'car_type') {
            error.insertAfter( element.parent().find('span').after() );
        }
        else if (element.attr("name") == "ride_type") {
            error.appendTo($("#everything2"));
        } 
        else if (element.attr("name") == "book_terms") {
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
                ride_type : $("input[name='ride_type']:checked").val(), 
                car_type_id : $("input[name='car_type']:checked").val(), 
                drop_location : $('#drop_location_elem').val(), 
                pickup_time : $("#pickup_time_elem").val(),
                drop_lan : $("#drop_lan").val(),
                drop_lat : $('#drop_lat').val(),
                pickup_location : $('#pickup_address_elem').val(), 
                pickup_lan : $("#pickup_lan").val(),
                pickup_lat : $('#pickup_lat').val(),
            },
            success : function(data){
                if(data.is_driver_found){
                    $('.book-btn').attr('disabled',true);
                    $('.book-btn').html(`Loading... <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>`);
                    mackpyment();
                }else{
                    Swal.fire({
                        title: "Sorry",
                        text: "Driver not available!",
                        icon: "error"
                    });
                }
            }
        });
    }
});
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
                window.location.replace("/");
            }
        },
        "handler": function(response) {
            var $_payment_method = 1;
            var $_car_type = $("input[name='car_type']:checked").val();
            var $_seats_count = $('#per_seat_elem').val();
            var $_pickup_lat = $('#pickup_lat').val();
            var $_pickup_lan = $('#pickup_lan').val();
            var $_pickup_address = $('#pickup_address_elem').val();
            var $_pickup_time= $('#pickup_time_elem').val();
            var $_drop_lat = $('#drop_lat').val();
            var $_drop_lan = $('#drop_lan').val();
            var $_drop_address = $('#drop_location_elem').val();
            var $_distance_km = $('#distance_km').val();
            var $_distance_meter = $('#distance_meter').val();
            var $_distance_minutes = $('#distance_minutes').val();
            var $_distance_seconds= $('#distance_seconds').val();
            var $_price_id = $('#price_id').val();
            let formdata = {
                payment :   $_payment_method,  
                car_type :  $_car_type, 
                total_amount : amount,
                sub_total_amount : sub_tot_amount,
                razorpay_payment_id : response.razorpay_payment_id,
                seats_count: $_seats_count,
                pickup_lat : $_pickup_lat,
                pickup_lan : $_pickup_lan,
                pickup_address : $_pickup_address,
                pickup_time : $_pickup_time,
                drop_lat : $_drop_lat,
                drop_lan : $_drop_lan,
                drop_address : $_drop_address,
                distance_km : $_distance_km,
                distance_meter : $_distance_meter,
                distance_minutes : $_distance_minutes,
                distance_seconds : $_distance_seconds,
                price_id : $_price_id,
                phone_number : $_phone_number,
                email : email,
                name : name,
            }
            $.ajax({
                type: 'POST',
                url  : '/booking-payment',
                data: formdata,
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
                            window.location.href = "/";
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
                            window.location.href = "/";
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
function check_ride_price() {
    var $site_url = $("meta[name='site_url']").attr("content");
    $('.ride_total').text('₹ 0.00');
    $('.ride_sub_total').text('₹ 0.00');
    $('#total_amount').val('');
    $('#sub_total_amount').val('');
    $.ajax({
        url  : '/check-price-exists',
        type : 'POST',
        data : { 
            car_type_id : $("input[name='car_type']:checked").val(), 
            drop_location : $('#drop_location_elem').val(), 
            pickup_time : $("#pickup_time_elem").val(),
            drop_lan : $("#drop_lan").val(),
            drop_lat : $('#drop_lat').val(),
            pickup_location : $('#pickup_address_elem').val(), 
            pickup_lan : $("#pickup_lan").val(),
            pickup_lat : $('#pickup_lat').val(),
        },
        success : function(data){
            if($.isEmptyObject(data.error)){
                if(!$.isEmptyObject(data.price)){
                    var price = data.price;
                    if($.isEmptyObject(data.is_driver_found) && data.is_driver_found === true){
                        $('#total_amount').val(price);
                        $('#sub_total_amount').val(price);
                        $('#price_id').val(data.price_id);
                        $('#distance_km').val(data.distance_km);
                        $('#distance_meter').val(data.duration_meters);
                        $('#distance_minutes').val(data.duration_minutes);
                        $('#distance_seconds').val(data.duration_seconds);
                        $('.ride_total').text('₹ '+price);
                        $('.ride_sub_total').text('₹ '+price);
                        $('.price_info').removeClass('hide');
                        $('.book-btn').attr('disabled',false);
                    }else{
                        Swal.fire({
                            title: "Sorry",
                            text: "Drivers not available!",
                            icon: "error"
                        });
                        $('.book-btn').attr('disabled',true);
                        $('#total_amount').val(0);
                        $('#sub_total_amount').val(0);
                        $('.ride_total').text('₹ 0.00');
                        $('.ride_sub_total').text('₹ 0.00');
                        $('.price_info').addClass('hide');
                    }
                }else{
                    Swal.fire({
                        title: "Sorry",
                        text: "Drivers not available!",
                        icon: "error"
                    });
                    $('.book-btn').attr('disabled',true);
                    $('#total_amount').val(0);
                    $('#sub_total_amount').val(0);
                    $('.ride_total').text('₹ 0.00');
                    $('.ride_sub_total').text('₹ 0.00');
                    $('.price_info').addClass('hide');
                }
            }
        }
    });
}