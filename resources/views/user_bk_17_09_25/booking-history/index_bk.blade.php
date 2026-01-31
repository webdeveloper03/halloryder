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
                                                    {{-- <th>Ride Time</th> --}}
                                                    <th>Ride Type</th>
                                                    <th>Car Type</th>
                                                    <th>Pickup State / City</th>
                                                    <th>Drop State / City</th>
                                                    <th>Ride Status</th>
                                                    <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(isset($rides) && $rides->count() > 0)
                                                        @foreach($rides as  $index => $ride)
                                                            <tr>
                                                                <td>{{$index + $rides->firstItem()}}</td>
                                                                <td>
                                                                    @if(isset($ride->ride_details->ride_details->ride_uid) && !is_null($ride->ride_details->ride_details->ride_uid))
                                                                    {{$ride->ride_details->ride_details->ride_uid}}
                                                                    @else
                                                                    NA
                                                                    @endif
                                                                </td>
                                                                <td>{{$ride->date}}</td>
                                                                {{-- <td>{{date('h:s A',strtotime($ride->ride_time))}}</td> --}}
                                                                <td>
                                                                    <?php 
                                                                    if($ride->ride_type == 1){
                                                                        $status = '<label class="label label-success text-white">One Way Ride</label>';
                                                                    }elseif($ride->ride_type == 2){
                                                                        $status = '<label class="label label-info text-white">Round Way Ride</label>';
                                                                    }elseif($ride->ride_type == 3){
                                                                        $status = '<label class="label label-primary text-white">Shared Booking Ride</label>';
                                                                    }else{
                                                                        $status = '<label class="label label-danger text-white">NA</label>';
                                                                    }
                                                                    echo $status;    
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    @if(isset($ride->ride_details->car_details) && !is_null($ride->ride_details->car_details))
                                                                        <?php 
                                                                        $car_details = json_decode($ride->ride_details->car_details,TRUE);
                                                                        ?>
                                                                        <label class="label label-success text-white">{{ $ride->ride_details->car_details->car_name }}</label> / <label class="label label-success text-white">{{ $ride->ride_details->car_type_details->type_name }}</label>
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if(isset($ride->pickup_state_data->state_name) && !is_null($ride->pickup_state_data->state_name))
                                                                        {{$ride->pickup_state_data->state_name}}
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                    @if(isset($ride->pickup_city_data->city_name) && !is_null($ride->pickup_city_data->city_name))
                                                                        / {{$ride->pickup_city_data->city_name}}
                                                                    @else
                                                                        / NA
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if(isset($ride->drop_state_data->state_name) && !is_null($ride->drop_state_data->state_name))
                                                                        {{$ride->drop_state_data->state_name}}
                                                                    @else
                                                                        NA
                                                                    @endif
                                                                    @if(isset($ride->drop_city_data->city_name) && !is_null($ride->drop_city_data->city_name))
                                                                        / {{$ride->drop_city_data->city_name}}
                                                                    @else
                                                                        / NA
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <?php 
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
                                                                        }else{
                                                                            $status = '<label class="label label-danger text-white">NA</label>';
                                                                        }
                                                                        echo $status;
                                                                    }
                                                                    else
                                                                    {
                                                                        echo '<label class="label label-danger text-white">NA</label>';
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <a href="{{@route('user.booking-view-page',['booking_id'=>$ride->id])}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                                                    @if(isset($ride->payment_details) && !is_null($ride->payment_details))
                                                                        | <a href="{{@route('user.booking-invoice-page',['booking_id'=>$ride->id])}}" class="btn btn-success btn-sm"><i class="fas fa-file-download"></i></a>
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
@endsection