@extends('layouts/website/app')
@section('content')
<section class="pt-30px bg-theme-yellow min-vh-100 h-100">
    <div class="container-fluid">
        @include('layouts/user/includes/nav')
        <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Booking History</h3>

        <div class="shadow-sm" style="border-radius: 0px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
            <div class="table-responsive">
                <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th class="bg-transparent border border-dark rounded-top-start">#</th>
                            <th class="bg-transparent border border-dark">Booking ID</th>
                            <th class="bg-transparent border border-dark">Booking Date</th>
                            <th class="bg-transparent border border-dark">Booking Status</th>
                            <th class="bg-transparent border border-dark">Action</th>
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
                                    <td class="bg-transparent border border-dark">{{$index + $rides->firstItem()}}</td>
                                    <td class="bg-transparent border border-dark">
                                        @if(isset($ride->ride_details->ride_uid) && !is_null($ride->ride_details->ride_uid))
                                            {{$ride->ride_details->ride_uid}}
                                        @else
                                            NA
                                        @endif
                                    </td>
                                    <td class="bg-transparent border border-dark">{{$ride->date}}</td>
                                    <td class="bg-transparent border border-dark">
                                        <?php 
                                        if(isset($ride_details->driver_id) && !is_null($ride_details->driver_id)){
                                            if(isset($ride->ride_details->status) && !is_null($ride->ride_details->status))
                                            {
                                                if($ride->ride_details->status == 1){
                                                    $status = '<label class="badge bg-warning">Booking Confirmed</label>';
                                                }elseif($ride->ride_details->status == 2){
                                                    $status = '<label class="badge bg-success">Booking Started</label>';
                                                }elseif($ride->ride_details->status == 3){
                                                    $status = '<label class="badge bg-success">Booking Completed</label>';
                                                }elseif($ride->ride_details->status == 4){
                                                    $status = '<label class="badge bg-danger">Booking Cancelled</label>';
                                                }elseif($ride->ride_details->status == 5){
                                                    $status = '<label class="badge bg-danger">Booking Cancelled By Driver</label>';
                                                }else{
                                                    $status = '<label class="badge bg-danger">NA</label>';
                                                }
                                            }
                                            else
                                            {
                                                $status =  '<label class="badge bg-danger">Booking Not Assigned</label>';
                                            }
                                            
                                        }else{
                                            $status =  '<label class="badge bg-danger">Booking Not Assigned</label>';
                                        }
                                        echo $status;
                                        ?>
                                    </td>
                                    <td class="bg-transparent border border-dark text-center">
                                        <div class="dropdown table-action mt-2">
                                            <a href="#" class="action-icon" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{@route('user.booking-view-page',['booking_id'=>$ride->id])}}" class="dropdown-item">View</a> 
                                                @if(isset($ride->ride_details->status) && !is_null($ride->ride_details->status))
                                                    @if($ride->ride_details->status == 3)
                                                        <a href="{{@route('user.booking-view-page',['booking_id'=>$ride->id])}}" title="Add review for the ride" data-ride_id="{{$ride_details->id}}" data-booking_id="{{$ride->id}}" @if(isset($ride_details->driver_id) && !is_null($ride_details->driver_id)) data-driver_id="{{$ride_details->driver_id}}" @endif class="dropdown-item review_btn">Review</a> 
                                                    @endif
                                                    @if(isset($ride->payment_details) && !is_null($ride->payment_details))
                                                        <a href="{{@route('user.booking-invoice-page',['booking_id'=>$ride->id])}}" class="dropdown-item">Invoice</a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center bg-transparent border border-dark">
                                    No Booking Found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection