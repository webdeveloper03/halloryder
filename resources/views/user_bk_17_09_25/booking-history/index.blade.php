@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Booking History</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Booking History</li>
        </ul>
    </div>
</div>
<section class="tj-account-frm">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="tj-tabs">
                    @include('layouts/user/includes/nav')
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="confirm_booking">
                        <div class="panel">
                            <div class="panel-heading ">
                                <h3>Booking History</h3>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                    <th>#</th>
                                                    <th>Ride ID</th>
                                                    <th>Ride Date</th>
                                                    <th>Pickup Location</th>
                                                    <th>Drop Location</th>
                                                    <th>Ride Start OTP</th>
                                                    <th>Ride End OTP</th>
                                                    <th>Ride Status</th>
                                                    <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(isset($rides) && $rides->count() > 0)
                                                        @foreach($rides as  $index => $ride)
                                                            <?php 
                                                            $ride_details = null;
                                                            if(isset($ride->ride_details->ride_details)){
                                                                $ride_details = $ride->ride_details->ride_details;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td>{{$index + $rides->firstItem()}}</td>
                                                                <td>
                                                                    @if(isset($ride->ride_details->ride_uid) && !is_null($ride->ride_details->ride_uid))
                                                                        {{$ride->ride_details->ride_uid}}
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                </td>
                                                                <td>{{$ride->date}}</td>
                                                                <td>
                                                                    @if(isset($ride->pickup_location) && !is_null($ride->pickup_location))
                                                                        {{$ride->pickup_location}}
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if(isset($ride->drop_location) && !is_null($ride->drop_location))
                                                                        {{$ride->drop_location}}
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                </td>
                                                                @if(isset($ride->ride_details->ride_start_otp) && !is_null($ride->ride_details->ride_start_otp))
                                                                    <td>{{$ride->ride_details->ride_start_otp}}</td>
                                                                @else
                                                                    <td>NA</td>
                                                                @endif
                                                                @if(isset($ride->ride_details->ride_end_otp) && !is_null($ride->ride_details->ride_end_otp))
                                                                    <td>{{$ride->ride_details->ride_end_otp}}</td>
                                                                @else
                                                                    <td>NA</td>
                                                                @endif
                                                                <td>
                                                                    <?php 
                                                                    if(isset($ride_details->driver_id) && !is_null($ride_details->driver_id)){
                                                                        if(isset($ride->ride_details->status) && !is_null($ride->ride_details->status))
                                                                        {
                                                                            if($ride->ride_details->status == 1){
                                                                                $status = '<label class="label label-warning text-white">Ride Confirmed</label>';
                                                                            }elseif($ride->ride_details->status == 2){
                                                                                $status = '<label class="label label-success text-white">Ride Started</label>';
                                                                            }elseif($ride->ride_details->status == 3){
                                                                                $status = '<label class="label label-success text-white">Ride Completed</label>';
                                                                            }elseif($ride->ride_details->status == 4){
                                                                                $status = '<label class="label label-danger text-white">Ride Cancelled</label>';
                                                                            }elseif($ride->ride_details->status == 5){
                                                                                $status = '<label class="label label-danger text-white">Ride Cancelled By Driver</label>';
                                                                            }else{
                                                                                $status = '<label class="label label-danger text-white">NA</label>';
                                                                            }
                                                                        }
                                                                        else
                                                                        {
                                                                            $status =  '<label class="label label-danger text-white">Ride Not Assigned</label>';
                                                                        }
                                                                        
                                                                    }else{
                                                                        $status =  '<label class="label label-danger text-white">Ride Not Assigned</label>';
                                                                    }
                                                                    echo $status;
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <a href="{{@route('user.booking-view-page',['booking_id'=>$ride->id])}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                                                    @if(isset($ride->payment_details) && !is_null($ride->payment_details))
                                                                        | <a href="{{@route('user.booking-invoice-page',['booking_id'=>$ride->id])}}" class="btn btn-success btn-sm"><i class="fas fa-file-download"></i></a>
                                                                    @endif
                                                                    @if(isset($ride->ride_details->status) && !is_null($ride->ride_details->status))
                                                                        @if($ride->ride_details->status == 3)
                                                                            <?php 
                                                                            $whr['ride_id'] = $ride_details->id;
                                                                            $whr['user_id'] = Auth::user()->id;
                                                                            $ride_review = DB::table('ride_reviews')->where($whr)->exists();
                                                                            ?>
                                                                            @if(!$ride_review)
                                                                            | <a href="#" title="Add review for the ride" data-ride_id="{{$ride_details->id}}" data-booking_id="{{$ride->id}}" @if(isset($ride_details->driver_id) && !is_null($ride_details->driver_id)) data-driver_id="{{$ride_details->driver_id}}" @endif class="btn btn-primary btn-sm review_btn"><i class="fas fa-comments"></i></a>
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="9" class="text-center">
                                                                No Booking Found
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                            <div style="float: right">
                                                {!! $rides->appends(['query' => Request::get('query')])->links('user.pagination.custom')  !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
  
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add Review</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success print-success-msg" style="display: none"></div>
                    <div class="alert alert-danger print-error-msg" style="display: none"><ul></ul></div>
                    <form id="review_frm" action="#" enctype="multipart/form-data" method="POST">
                        @csrf
                        <input type="hidden" id="ride_id" name="ride_id" value="" />
                        <input type="hidden" id="driver_id" name="driver_id" value="" />
                        <input type="hidden" id="booking_id" name="booking_id" value="" />
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Rating</label>
                                    <select class="form-control" id="rating" name="rating" required data-msg-required="Please select the rating">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Review</label>
                                    <textarea class="form-control" id="review" name="review" required data-msg-required="Please enter the review" placeholder="Review"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 text-center">
                                <div class="form-group">
                                    <button class="btn btn-success review_frm_btn" type="submit" id="review_frm_btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('script')
<script>
    $(document).on('click','.review_btn',function(){
        $ride_id = $(this).attr('data-ride_id');
        $booking_id = $(this).attr('data-booking_id');
        $driver_id = $(this).attr('data-driver_id');
        $("#ride_id").val($ride_id);
        $("#booking_id").val($booking_id);
        $("#driver_id").val($driver_id);
        $('#myModal').modal('show');
    });
</script>
<script>
    $(".review_frm_btn").click(function(e){
        e.preventDefault();
        $('.review_frm_btn').attr('disabled',true);
        $('.review_frm_btn').html(
            'Loading ...'
        );
        $.ajax({
           type:'POST',
           url:"{{@route('user.booking-ajax-review-page')}}",
           data:$('#review_frm').serialize(),
           success:function(data){
                if($.isEmptyObject(data.error)){
                    $(".print-error-msg").find("ul").html('');
                    $(".print-error-msg").css('display','none');
                    $(".print-success-msg").text('');
                    $(".print-success-msg").css('display','block');
                    $('.print-success-msg').text(data.success);
                    setInterval(function() {
                        window.location.reload();
                    }, 3000);
                }else{
                    printErrorMsg(data.error);
                    $('.review_frm_btn').attr('disabled',false);
                    $('.review_frm_btn').text('Submit');
                }
           },
           statusCode: {
                500: function() {
                    alert('SERVER ERROR');
                    $('.review_frm_btn').attr('disabled',false);
                    $('.review_frm_btn').text('Submit');
                }
            }
        });
    });
    function printErrorMsg (msg) {
        $(".print-error-msg").find("ul").html('');
        $(".print-error-msg").css('display','block');
        $.each( msg, function( key, value ) {
            $(".print-error-msg").find("ul").append('<li>'+value+'</li>');
        });
    }
</script>
@endsection