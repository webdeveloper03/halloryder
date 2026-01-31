@if(isset($round_trip_prices) && count($round_trip_prices) > 0)
    <div class="row" style="margin-bottom: 10px;">
        <div class="col-md-12">
            <select class="select2" id="ride_price" required data-msg-required="Please select the ride price" name="ride_price">
                <option value="">Select Price</option>
                @if(isset($round_trip_prices) && count($round_trip_prices) > 0)
                    @foreach($round_trip_prices as $round_trip_price)    
                        <option value="{{$round_trip_price->sale_price}}" data-price_id="{{$round_trip_price->id}}">{{$round_trip_price->ride_hours}} Hrs - {{$round_trip_price->ride_kilometers}} kms - Rs  {{$round_trip_price->sale_price}}</option>
                    @endforeach
                @endif
            </select>
            <p class="text-warning" style="margin-top:10px;font-weight:bold;">Note: If the trip kilometer exceeds the selected price kilometer, then additional charges will be applicable.</p>
        </div>
    </div>
@endif