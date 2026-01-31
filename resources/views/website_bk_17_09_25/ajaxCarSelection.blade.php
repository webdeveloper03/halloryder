@if(isset($drivers) && count($drivers) > 0)
    <div class="row">
        @foreach($drivers as $driver)
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-heading text-center" style="border-bottom:1px solid #f5f5f5;">
                        <h5>
                            @if(isset($driver->car_details->car_name) && !is_null($driver->car_details->car_name))
                                {{$driver->car_details->car_name}}
                            @else
                                NA
                            @endif
                            @if(isset($driver->car_details->car_model) && !is_null($driver->car_details->car_model))
                               - {{$driver->car_details->car_model}}
                            @else
                                NA
                            @endif
                        </h5>
                    </div>
                    @if(isset($driver->car_details->car_thumbnail) && !is_null($driver->car_details->car_thumbnail))
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <img src="{{URL::asset($driver->car_details->car_thumbnail)}}" style="border-radius:10%;" height="90" width="150">
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="field-holder">
                                    <label><input type="radio" name="trip_id" class="driver_trips" value="{{$driver->id}}" required data-msg-required="Please select the car">Select Car</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif