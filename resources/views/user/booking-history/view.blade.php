@extends('layouts/website/app')
@section('css')
<style>
    .info, .error {
      margin-top: 20px;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #f9f9f9;
      text-align: left;
      word-wrap: break-word;
    }
    .error {
      background-color: #ffebe8;
      border-color: #ffb3a7;
      color: #d8000c;
    }
    .info p { margin: 8px 0; }
    #navigateBtn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 15px;
      background: #25d366;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    #capturedImage {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-top: 15px;
    }
</style>
@endsection
@section('content')
<?php 
$ride = null;
$driver = null;
$payment_details = null;
$car_details = null;
$car_type_details = null;
$pickup_state = null;
$pickup_city = null;
$drop_state = null;
$drop_city = null;
if(isset($booking->ride_details)){
    $ride = $booking->ride_details;
}
if(isset($booking->payment_details)){
    $payment_details = $booking->payment_details;
}
if(isset($booking->ride_details_data->driver_details) && !is_null($booking->ride_details_data->driver_details)){
    $driver = $booking->ride_details_data->driver_details;
}
if(isset($booking->ride_details_data->car_details) && !is_null($booking->ride_details_data->car_details)){
    $car_details = $booking->ride_details_data->car_details;
}
if(isset($booking->ride_details_data->car_type_details) && !is_null($booking->ride_details_data->car_type_details)){
    $car_type_details = $booking->ride_details_data->car_type_details;
}
// echo '<pre>';
// print_r($car_type_details);
// echo '</pre>';
?>
<section class="pt-30px pb-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        @include('layouts/user/includes/nav')
        <div class="float-end">
            <a href="{{@route('user.booking-history-page')}}" class="btn btn-info text-white">
                <i class="fa fa-arrow-left"></i>&nbsp;&nbsp;Back
            </a>
            @if(!in_array($ride->status,[4,5,3]))
                <a href="javascript:void(0);" class="btn btn-danger text-white" data-bs-toggle="modal" data-bs-target="#cancel_modal">
                    Cancel Ride
                </a>
            @endif
        </div>
        <div class="clearfix"></div>
        <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Booking Details</h3>
        <div class="shadow-sm" style="border-radius: 0px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
            <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td class="bg-transparent border border-dark rounded-top-start fw-bold">Booking ID</td>
                        <td class="bg-transparent border border-dark">
                            @if(isset($ride->ride_uid) && !is_null($ride->ride_uid))
                                {{$ride->ride_uid}}
                            @else
                                NA
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="bg-transparent border border-dark fw-bold">Booking Date</td>
                        <td class="bg-transparent border border-dark">
                            @if(isset($booking->date) && !is_null($booking->date))
                                {{$booking->date}}
                            @else
                                NA
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="bg-transparent border border-dark fw-bold">Pickup Location</td>
                        <td class="bg-transparent border border-dark">{{$booking->pickup_location}}</td>
                    </tr>
                    <tr>
                        <td class="bg-transparent border border-dark fw-bold">Drop Location</td>
                        <td class="bg-transparent border border-dark">{{$booking->drop_location}}</td>
                    </tr>
                    <tr>
                        <td class="bg-transparent border border-dark fw-bold">Booking Status</td>
                        <td class="bg-transparent border border-dark">
                            <?php 
                            if(isset($booking->ride_details_data->driver_id) && !is_null($booking->ride_details_data->driver_id)){
                                if(isset($ride->status) && !is_null($ride->status)){
                                    if($ride->status == 1){
                                            $status = '<label class="badge bg-warning">Booking Confirmed</label>';
                                        }elseif($ride->status == 2){
                                            $status = '<label class="badge bg-success">Booking Started</label>';
                                        }elseif($ride->status == 3){
                                            $status = '<label class="badge bg-success">Booking Completed</label>';
                                        }elseif($ride->status == 4){
                                            $status = '<label class="badge bg-danger">Booking Cancelled</label>';
                                        }elseif($ride->status == 5){
                                            $status = '<label class="badge bg-danger">Booking Cancelled By Driver</label>';
                                        }else{
                                            $status = '<label class="badge bg-danger">NA</label>';
                                        }
                                }else{
                                    $status = '<label class="badge bg-danger text-white">NA</label>';
                                }
                            }else{
                                $status =  '<label class="badge bg-danger text-white">Booking Not Assigned</label>';
                            }
                            echo $status;    
                            ?>
                        </td>
                    </tr>
                    @if(isset($ride->ride_start_otp) && !is_null($ride->ride_start_otp))
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Booking Start OTP</td>
                            <td class="bg-transparent border border-dark">{{$ride->ride_start_otp}}</td>
                        </tr>
                    @endif
                    @if(isset($ride->ride_end_otp) && !is_null($ride->ride_end_otp))
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Booking End OTP</td>
                            <td class="bg-transparent border border-dark">{{$ride->ride_end_otp}}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px mt-3">Payment Details</h3>
        <?php 
        $whr_pay['user_id'] = auth()->user()->id;
        $whr_pay['ride_id'] = $ride->id;
        // $whr_pay['transaction_type'] = 2;
        $extra_charge_payments = DB::table('ride_payments')->where($whr_pay)->get();
        ?>
        <div class="shadow-sm mt-3" style="border-radius: 0px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
            <div class="table-responsive">
                <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th class="bg-transparent border border-dark">S.No</th>
                            <th class="bg-transparent border border-dark">Amount</th>
                            <th class="bg-transparent border border-dark">Payment Status</th>
                            <th class="bg-transparent border border-dark">Payment Method</th>
                            <th class="bg-transparent border border-dark">Payment Reference Id</th>
                            <th class="bg-transparent border border-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @if(isset($extra_charge_payments) && $extra_charge_payments->count() > 0)
                                @foreach($extra_charge_payments as $charge_payment)
                                    <tr>
                                        <td class="bg-transparent border border-dark">{{$loop->iteration}}</td>
                                        <td class="bg-transparent border border-dark">
                                            @if(isset($charge_payment->total_amount) && !is_null($charge_payment->total_amount))
                                                ₹ {{$charge_payment->total_amount}}
                                            @else
                                                NA
                                            @endif
                                        </td>
                                        <td class="bg-transparent border border-dark">
                                            @if(isset($charge_payment->payment_status) && !is_null($charge_payment->payment_status))
                                                <?php 
                                                if($charge_payment->payment_status == 1){
                                                    $status = '<label class="label label-success">Payment Success</label>';
                                                }elseif($charge_payment->payment_status == 2){
                                                    $status = '<label class="label label-warning">Payment Pending</label>';
                                                }elseif($charge_payment->payment_status == 3){
                                                    $status = '<label class="label label-danger">Payment Canceled</label>';
                                                }elseif($charge_payment->payment_status == 4){
                                                    $status = '<label class="label label-danger">Payment Failed</label>';
                                                }else{
                                                    $status = '<label class="label label-success">NA</label>';
                                                }
                                                echo $status;
                                                ?>
                                            @else
                                                NA
                                            @endif
                                        </td>
                                        <td class="bg-transparent border border-dark">
                                            @if(isset($charge_payment->payment_method) && !is_null($charge_payment->payment_method))
                                                {{$charge_payment->payment_method}}
                                            @else
                                                NA
                                            @endif
                                        </td>
                                        <td class="bg-transparent border border-dark">
                                            @if(isset($charge_payment->reference_id) && !is_null($charge_payment->reference_id))
                                                {{$charge_payment->reference_id}}
                                            @else
                                                NA
                                            @endif
                                        </td>
                                        <td class="bg-transparent border border-dark">
                                            @if($charge_payment->payment_status == 2 && $charge_payment->payment_type == 2)
                                                <!--<a href="javascript:void(0);" class="btn btn-success pay_now" data-payment_id="{{$charge_payment->id}}" data-total_amount="{{$charge_payment->total_amount}}" data-sub_total_amount="{{$charge_payment->total_amount}}">Pay Now</a>-->
                                                <a href="{{@route('user.cash-free-payment-page',['ride_id'=>$ride->id,'payment_id'=>$charge_payment->id])}}" class="btn btn-success">Pay Now</a>
                                            @else
                                                <a href="{{@route('user.booking-invoice-page',['booking_id'=>$ride->id])}}" class="btn btn-success"><i class="fas fa-file-download"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="bg-transparent border border-dark" colspan="6" align="center">
                                        No Payments Found
                                    </td>
                                </tr>
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @if(isset($driver) && !is_null($driver))
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px mt-3">Driver Details</h3>
            <div class="shadow-sm" style="border-radius: 0px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
                <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                    <tbody>
                        @if(isset($driver->profile_picture) && !is_null($driver->profile_picture))
                            <tr>
                                <td class="bg-transparent border border-dark rounded-top-start fw-bold">Profile</td>
                                <td class="bg-transparent border border-dark">
                                     @if(isset($driver->profile_picture) && !is_null($driver->profile_picture))
                                        <img src="{{URL::asset($driver->profile_picture)}}" height="90" width="90" />
                                    @else
                                        NA
                                    @endif
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td class="bg-transparent border border-dark rounded-top-start fw-bold">Name</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($driver) && !is_null($driver))
                                    {{$driver->name}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Email</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($driver) && !is_null($driver))
                                    {{$driver->email}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Phone Number</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($driver) && !is_null($driver))
                                    {{$driver->phone_number}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Location Link</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($driver->live_location_link) && !is_null($driver->live_location_link))
                                    <a href="{{$driver->live_location_link}}" target="_blank" class="btn btn-success btn-sm">View Location</a>
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
        @if(isset($car_details) && !is_null($car_details))
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px mt-3">Vehicle Details</h3>
            <div class="shadow-sm" style="border-radius: 0px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
                <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td class="bg-transparent border border-dark rounded-top-start fw-bold">Vehicle Type</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($car_details->car_type_data->type_name) && !is_null($car_details->car_type_data->type_name))
                                    {{$car_details->car_type_data->type_name}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark rounded-top-start fw-bold">Vehicle Model</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($car_details->car_model) && !is_null($car_details->car_model))
                                    {{$car_details->car_model}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Vehicle Name</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($car_details->car_name) && !is_null($car_details->car_name))
                                    {{$car_details->car_name}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Vehicle Image</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($car_details->car_thumbnail) && !is_null($car_details->car_thumbnail))
                                    <img src="{{URL::asset($car_details->car_thumbnail)}}" class="img-rounded" height="90" width="90" />
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-transparent border border-dark fw-bold">Vehicle Register No</td>
                            <td class="bg-transparent border border-dark">
                                @if(isset($car_details->car_reg_number) && !is_null($car_details->car_reg_number))
                                    {{$car_details->car_reg_number}}
                                @else
                                    NA
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
        <?php 
        $whr_att['ride_id'] = $ride->id;
        $booking_attachments = DB::table('driver_booking_attachments')->where($whr_att)->get();
        ?>
        @if(isset($booking_attachments) && $booking_attachments->count() > 0)
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px mt-3">Booking Attachments</h3>
            <div class="booking_attachments">
                <div class="row">
                    @foreach($booking_attachments as $car_photo)
                    <div class="col mb-0 mt-0">
                        @php
                        $meta_data = json_decode($car_photo->meta_data,TRUE);
                        @endphp
                        @if(isset($meta_data) && is_array($meta_data) && count($meta_data))
                            @php
                                $capture_latitude = $meta_data['capture_latitude'] ?? NULL;
                                $capture_longitude = $meta_data['capture_longitude'] ?? NULL;
                                $map_link = "https://www.google.com/maps/search/?api=1&query=$capture_latitude,$capture_longitude";
                            @endphp
                            <div class="info">
                                <p><b>📅 Time&nbsp;:</b>&nbsp;{{Carbon\Carbon::parse($meta_data['capture_date_time'])->format('F d Y h:i A')}}</p>
                                <p><b>📍 Location&nbsp;:</b>&nbsp;{{$meta_data['capture_latitude']}}, {{$meta_data['capture_longitude']}}</p>
                                <a id="navigateBtn" href="{{$map_link}}" target="_blank" rel="noopener noreferrer">🌍 View on Google Maps</a>
                            </div>
                        @endif
                        <img id="capturedImage" src="{{asset($car_photo->attachment)}}" alt="Captured photo">
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
        @if(isset($ride->status) && !is_null($ride->status))
            <?php 
            $whr['ride_id'] = $ride->id;
            $whr['user_id'] = Auth::user()->id;
            $ride_review = DB::table('ride_reviews')->where($whr)->first();
            ?>
            @if($ride->status == 3)
                <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px mt-4">Booking Review</h3>
                @if(is_null($ride_review))
                    <section class="pt-2 pb-30px bg-theme-yellow">
                        <form id="review_frm" action="{{@route('user.booking-review-page')}}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <input type="hidden" id="ride_id" name="ride_id" value="{{$ride->id}}" />
                            @if(isset($driver->id) && !is_null($driver->id))
                                <input type="hidden" id="driver_id" name="driver_id" value="{{$driver->id}}" />
                            @endif
                            <input type="hidden" id="booking_id" name="booking_id" value="{{$booking->id}}" />
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1">Rating  <span class="text-danger">*</span></label>
                                <select class="form-control bg-transparent border border-dark" id="rating" name="rating" required data-msg-required="Please select the rating">
                                    <option value="">Select</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                                @error('rating')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1">Review  <span class="text-danger">*</span></label>
                                <textarea class="form-control bg-transparent border border-dark" id="review" name="review" required data-msg-required="Please enter the review" placeholder="Review">{{old('review')}}</textarea>
                                @error('review')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn w-100 text-white font-21px review_frm_btn" id="review_frm_btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                                Submit
                            </button>
                        </form>
                    </section>
                @else
                    <div class="p-3 shadow-sm rounded" style="border: 1px solid #000;">
                        <div class="d-flex align-items-start mb-2 mt-3">
                            <span class="me-2">⭐</span>
                            <p class="mb-2"><strong>Rating&nbsp;:&nbsp;</strong> 
                            <div style="display: flex">
                                @for($i=1;$i<=5;$i++)
                                    @if ($i <= $ride_review->rating)
                                        <i class="fa fa-star" style="color:#ffc600;margin:1px;"></i>
                                    @else
                                        <i class="far fa-star" style="margin:1px;"></i>
                                    @endif
                                @endfor
                            </div>
                            </p>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <span class="me-2">📝</span>
                            <p class="mb-0"><strong>Review&nbsp;:&nbsp;</strong> {{$ride_review->review}}</p>
                        </div>
                    </div>
                @endif
            @endif
        @endif
    </div>
</section>
<div class="modal" id="cancel_modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="cancel_frm" action="{{@route('user.cancel-booking-page')}}" method="POST">
                <input type="hidden" id="ride_id" name="ride_id" value="{{$ride->id}}" />
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Cancel Ride</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form_errors alert alert-danger alert-dismissible fade show d-none"><ul></ul></div>
                    <div class="form-group">
                        <label class="form-label mb-1" for="cancel_reason">Cancel Reason <span class="text-danger">*</span></label>
                        <textarea name="cancel_reason" id="cancel_reason" class="form-control bg-transparent border border-dark" required data-msg-required="Please enter the cancel reason" placeholder="Enter Cancel Reason"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="cancel_frm_btn">Submit</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $('#review_frm').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $(".review_frm_btn").attr("disabled", true);
            $(".review_frm_btn").text("Loading...");
            form.submit();
        }
    });
</script>
<script>
    $('#cancel_frm').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $("#cancel_frm_btn").attr("disabled", true);
            $("#cancel_frm_btn").text("Loading...");
            // form.submit();
            $.ajax({
                type : 'POST',
                url  : $('#cancel_frm').attr('action'),
                data : $('#cancel_frm').serialize(),
                success:function(data){
                    if($.isEmptyObject(data.error)){
                        $(".form_errors").find("ul").html('');
                        $(".form_errors").addClass('d-none');
                        $('#cancel_modal').modal('hide');
                        Swal.fire({
                            html: data.success,
                            icon: "success",
                        });
                        $('#cancel_frm')[0].reset();
                        dataTable.draw();
                    }else{
                        $("#cancel_frm_btn").attr("disabled", false);
                        $("#cancel_frm_btn").text("Submit");
                        $(".form_errors").find("ul").html('');
                        $(".form_errors").removeClass('d-none');
                        $.each( data.error, function( key, value ) {
                            $(".form_errors").find("ul").append('<li>'+value+'</li>');
                        });
                    }
                }
            });
        }
    });
</script>
// <script>
//     $(document).on('click','.pay_now',function(){
//         Swal.fire({
//             title: 'Please Wait!',
//             html: 'Processing...',
//             allowOutsideClick: false,
//             showCancelButton: false,
//             showConfirmButton: false,
//             onBeforeOpen: () => {
//                 Swal.showLoading()
//             },
//         });
//         var amount = $(this).attr('data-total_amount');
//         var sub_tot_amount = $(this).attr('data-sub_total_amount');
//         var payment_id = $(this).attr('data-payment_id');
//         var total_amount = amount * 100;
//         var name = "{{ Auth::user()->name }}";
//         var email = "{{ Auth::user()->email }}";
//         var logo = null;
//         var options = {
//             "key": "{{ env('RAZORPAY_KEY') }}",
//             "amount": total_amount,
//             "currency": "INR",
//             "name": name,
//             "description": "Payment {{ config('app.name', 'SelfyClub') }}",
//             "image": logo,
//             "order_id": "",
//             "modal": {
//                 "ondismiss": function(){
//                     window.location.replace("{{ url('/user/booking-history/view/'.$booking_id) }}");
//                 }
//             },
//             "handler": function(response) {
//                 $.ajax({
//                     url  : '{{@route("user.booking-payment-page")}}',
//                     type: 'POST',
//                     data: { 
//                         payment : 1, 
//                         payment_id : payment_id, 
//                         total_amount : amount,
//                         sub_total_amount : sub_tot_amount,
//                         razorpay_payment_id : response.razorpay_payment_id,
//                         ride_id: '{{$ride->id}}',
//                         booking_id: '{{$booking_id}}',
//                     },
//                     success: function(data) {
//                         // window.location.href = data.redirect_url;
//                         if(data.status === 'success')
//                         {
//                             Swal.fire({
//                                 title: "Success",
//                                 text: data.success,
//                                 icon: "success"
//                             });
//                             setTimeout(function() {
//                                 window.location.href = "{{ url('/user/booking-history/view/'.$booking_id) }}";
//                             }, 5000);
//                         }
//                         else
//                         {
//                             Swal.fire({
//                                 title: "Sorry",
//                                 text: data.error,
//                                 icon: "error"
//                             });
//                             setTimeout(function() {
//                                 window.location.href = "{{ url('/user/booking-history/view/'.$booking_id) }}";
//                             }, 5000);
//                         }
//                     },
//                     statusCode: {
//                         500: function() {
//                             alert('SERVER ERROR');
//                         }
//                     }
//                 });
//             },
//             "prefill": {
//                 "name": name,
//                 "email": email,
//             },
//             "theme": {
//                 "color": "#F37254"
//             }
//         };
//         var rzp1 = new Razorpay(options);
//         rzp1.open();
//     });
// </script>
@endsection